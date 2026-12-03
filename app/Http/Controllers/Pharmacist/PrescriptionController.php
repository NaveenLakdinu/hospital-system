<?php

namespace App\Http\Controllers\Pharmacist;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Prescription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PrescriptionController extends Controller
{
    public function index(Request $request): View
    {
        $dispensed = $request->query('status') === 'dispensed';
        $prescriptions = Prescription::with(['patient', 'doctor.user'])
            ->withCount('items')
            ->when($dispensed, fn ($query) => $query->whereNotNull('dispensed_at'), fn ($query) => $query->whereNull('dispensed_at'))
            ->latest($dispensed ? 'dispensed_at' : 'created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('pharmacist.medicines.prescriptions.index', compact('prescriptions', 'dispensed'));
    }

    public function show(Prescription $prescription): View
    {
        $prescription->load(['patient', 'doctor.user', 'items', 'dispenser']);

        return view('pharmacist.medicines.prescriptions.show', compact('prescription'));
    }

    public function dispense(Request $request, Prescription $prescription): RedirectResponse
    {
        $validated = $request->validate([
            'quantities' => ['sometimes', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:1', 'max:2147483647'],
        ]);

        DB::transaction(function () use ($request, $prescription, $validated) {
            $locked = Prescription::lockForUpdate()->findOrFail($prescription->id);

            if ($locked->isDispensed()) {
                throw ValidationException::withMessages(['prescription' => 'This prescription has already been dispensed.']);
            }

            $locked->load(['patient', 'items']);
            if (! $locked->patient || $locked->items->isEmpty()) {
                throw ValidationException::withMessages(['prescription' => 'This prescription requires a valid patient and at least one medicine.']);
            }

            $itemsByName = $locked->items->groupBy(fn ($item) => mb_strtolower(trim($item->medicine_name)));
            $names = $itemsByName->keys()->map(fn ($name) => (string) $name);
            $inventory = Medicine::whereIn(DB::raw('LOWER(TRIM(name))'), $names)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->groupBy(fn (Medicine $medicine) => mb_strtolower(trim($medicine->name)));

            foreach ($itemsByName as $name => $items) {
                $matched = $inventory->get($name);
                $label = $items->first()->medicine_name;

                if ($matched?->count() !== 1) {
                    throw ValidationException::withMessages([
                        'inventory' => "“{$label}” must match exactly one inventory medicine before dispensing.",
                    ]);
                }

                $total = 0;
                foreach ($items as $item) {
                    $quantity = $item->quantity ?? ($validated['quantities'][$item->id] ?? null);

                    if ($quantity === null || $quantity < 1) {
                        throw ValidationException::withMessages([
                            "quantities.{$item->id}" => "Confirm how many units of “{$label}” to dispense.",
                        ]);
                    }

                    $total += (int) $quantity;
                    if ($item->quantity === null) {
                        $item->update(['quantity' => $quantity]);
                    }
                }

                $medicine = $matched->sole();
                if ($medicine->display_stock < $total) {
                    throw ValidationException::withMessages([
                        'inventory' => "Insufficient stock for “{$label}”. Requested {$total}, available {$medicine->display_stock}.",
                    ]);
                }

                $medicine->setInventoryStock($medicine->display_stock - $total);
            }

            $locked->update([
                'dispensed_at' => now(),
                'dispensed_by' => $request->user()->id,
            ]);
        }, 3);

        return redirect()->route('pharmacist.clinical-prescriptions.show', $prescription)
            ->with('success', 'Prescription dispensed and inventory updated.');
    }
}
