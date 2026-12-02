<?php

namespace App\Http\Controllers;

use App\Models\PharmacyProfile;
use App\Models\Appointment;
use App\Models\Medicine;
use App\Models\DoctorMedicineNote;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PharmacyController extends Controller
{
    private function getProfile()
    {
        return PharmacyProfile::oldest('id')->first() ?? PharmacyProfile::create(
            [
                'pharmacy_name' => 'MediCare Pharmacy',
                'contact_number' => '0771234567',
                'address' => 'No. 123, Health Avenue, Colombo 07',
                'email' => 'pharmacy@medicare.lk',
            ]
        );
    }

    // 1. Main Pharmacy Admin Panel Dashboard
    public function dashboard()
    {
        $profile = $this->getProfile();
        $receivedNotes = DoctorMedicineNote::orderBy('received_at', 'desc')->get();
        $medicines = Medicine::orderBy('id', 'asc')->get();

        return view('pharmacy.dashboard', compact('profile', 'receivedNotes', 'medicines'));
    }

    // 2. Edit Profile Page (Sidebar එකේ Edit Profile click කළ විට)
    public function editProfile()
    {
        $profile = $this->getProfile();
        return view('pharmacy.edit-profile', compact('profile'));
    }

    // 3. Update Profile Action
    public function updateProfile(Request $request)
    {
        $request->validate([
            'pharmacy_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:25',
            'address' => 'required|string|max:500',
            'email' => 'required|email|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $profile = $this->getProfile();

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = $file->hashName();
            $file->move(public_path('uploads/pharmacy'), $filename);
            $profile->avatar = 'uploads/pharmacy/' . $filename;
        }

        $profile->update([
            'pharmacy_name' => $request->pharmacy_name,
            'contact_number' => $request->contact_number,
            'address' => $request->address,
            'email' => $request->email,
        ]);

        return redirect()->back()->with('success', 'Pharmacy profile updated successfully!');
    }

    // 4. Medicine Inventory Page
    public function inventory()
    {
        $medicines = Medicine::orderBy('id', 'asc')->get();
        return view('pharmacy.inventory', compact('medicines'));
    }

    // 5. Add New Medicine
    public function storeMedicine(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'dosage_form' => 'required|string|max:100',
            'stock_qty' => 'required|integer|min:0|max:2147483647',
            'price' => 'required|numeric|min:0|max:999999.99',
        ]);

        Medicine::create([
            'name' => $request->name,
            'category' => $request->dosage_form,
            'dosage_form' => $request->dosage_form,
            'stock_qty' => $request->stock_qty,
            'stock_quantity' => $request->stock_qty,
            'price' => $request->price,
            'unit_price' => $request->price,
        ]);

        return redirect()->back()->with('success', 'New medicine added to inventory!');
    }

    // 6. Update Medicine (Edit Button)
    public function updateMedicine(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'dosage_form' => 'required|string|max:100',
            'stock_qty' => 'required|integer|min:0|max:2147483647',
            'price' => 'required|numeric|min:0|max:999999.99',
        ]);

        $medicine = Medicine::findOrFail($id);
        $medicine->update([
            'name' => $request->name,
            'category' => $request->dosage_form,
            'dosage_form' => $request->dosage_form,
            'stock_qty' => $request->stock_qty,
            'stock_quantity' => $request->stock_qty,
            'price' => $request->price,
            'unit_price' => $request->price,
        ]);

        return redirect()->back()->with('success', 'Medicine updated successfully!');
    }

    // 7. Delete Medicine (Delete Button)
    public function destroyMedicine($id)
    {
        $medicine = Medicine::findOrFail($id);

        try {
            $medicine->delete();
        } catch (QueryException $exception) {
            $errorCode = $exception->errorInfo[1] ?? null;
            $isSqliteForeignKey = $errorCode === 19 && str_contains($exception->errorInfo[2] ?? '', 'FOREIGN KEY');

            if ($errorCode !== 1451 && ! $isSqliteForeignKey) {
                throw $exception;
            }

            return back()->with('error', 'Cannot delete this medicine because it is linked to existing records.');
        }

        return back()->with('success', 'Medicine deleted successfully!');
    }

    // 8. Received Notes Page (Sidebar එකේ Received Notes click කළ විට)
    public function receivedNotes()
    {
        $receivedNotes = DoctorMedicineNote::orderBy('received_at', 'desc')->get();
        return view('pharmacy.received-notes', compact('receivedNotes'));
    }

    // 9. Issue Medicine (Doctor එවූ බෙහෙත් Issue කිරීම)
    public function issueMedicineNote($id)
    {
        $error = DB::transaction(function () use ($id) {
            $note = DoctorMedicineNote::lockForUpdate()->findOrFail($id);
            if ($note->status === 'Issued') {
                return 'This medicine note has already been issued.';
            }

            $medicineQuery = Medicine::lockForUpdate();
            if ($note->medicine_id !== null) {
                $medicine = $medicineQuery->find($note->medicine_id);
            } else {
                $medicineName = trim(explode('(', $note->medicine_details, 2)[0]);
                $matches = $medicineQuery->whereRaw('LOWER(name) = ?', [mb_strtolower($medicineName)])
                    ->limit(2)
                    ->get();
                $medicine = $matches->count() === 1 ? $matches->first() : null;
            }

            if (! $medicine) {
                return 'This note could not be matched to a single inventory medicine.';
            }

            if ($note->quantity < 1 || $medicine->display_stock < $note->quantity) {
                return 'The requested quantity cannot be dispensed from current stock.';
            }

            $medicine->update(['stock_qty' => $medicine->display_stock - $note->quantity]);
            $note->update(['status' => 'Issued']);

            return null;
        }, 3);

        return $error
            ? back()->with('error', $error)
            : back()->with('success', 'Medicine issued to patient & stock updated!');
    }

    public function createDoctorNote(Request $request)
    {
        $doctor = $request->user()->doctor;
        abort_unless($doctor, 403);

        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->with('patient')
            ->latest('appointment_date')
            ->get();
        $medicines = Medicine::orderBy('name')->get();

        return view('doctor.prescriptions.pharmacy-note', compact('appointments', 'medicines'));
    }

    public function storeDoctorNote(Request $request)
    {
        $doctor = $request->user()->doctor;
        abort_unless($doctor, 403);

        $validated = $request->validate([
            'appointment_id' => ['required', 'integer'],
            'medicine_id' => ['required', 'integer', 'exists:medicines,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'instructions' => ['nullable', 'string', 'max:2000'],
        ]);

        $appointment = Appointment::where('doctor_id', $doctor->id)
            ->with('patient')->findOrFail($validated['appointment_id']);

        DB::transaction(function () use ($request, $appointment, $validated) {
            $medicine = Medicine::lockForUpdate()->find($validated['medicine_id']);
            if (! $medicine) {
                throw ValidationException::withMessages(['medicine_id' => 'This medicine is no longer available.']);
            }

            DoctorMedicineNote::create([
                'doctor_name' => $request->user()->name,
                'patient_name' => $appointment->patient->name,
                'medicine_details' => $medicine->name,
                'medicine_id' => $medicine->id,
                'quantity' => $validated['quantity'],
                'instructions' => $validated['instructions'] ?? null,
                'received_at' => now(),
                'status' => 'Received',
            ]);
        });

        return redirect()->route('doctor.prescribe.create')->with('success', 'Medicine note sent to the pharmacy.');
    }

    // 10. Doctor Records
    public function doctorRecords()
    {
        $doctors = DoctorMedicineNote::select('doctor_name')
            ->selectRaw('COUNT(*) as total_prescriptions')
            ->selectRaw('SUM(quantity) as total_units')
            ->groupBy('doctor_name')
            ->get();

        return view('pharmacy.doctor-records', compact('doctors'));
    }

    // 11. Reports
    public function reports()
    {
        $totalMedicines = Medicine::count();
        $lowStockCount = Medicine::whereRaw('COALESCE(NULLIF(stock_qty, 0), stock_quantity, 0) <= ?', [80])->count();
        $totalIssued = DoctorMedicineNote::where('status', 'Issued')->count();
        $pendingNotes = DoctorMedicineNote::where('status', 'Received')->count();

        return view('layouts.reports', compact('totalMedicines', 'lowStockCount', 'totalIssued', 'pendingNotes'));
    }

    
}