<?php

use Illuminate\Support\Facades\Route;

// Auth & Profile
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\ProfileController;

// Public
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\LabTestController;

// Doctor Portal
use App\Http\Controllers\Doctor\DashboardController;
use App\Http\Controllers\Doctor\ConsultationController;
use App\Http\Controllers\Doctor\PrescriptionController;

// Admin Portal
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\NurseController as AdminNurseController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\PharmacistController as AdminPharmacistController;
use App\Http\Controllers\Admin\PatientController as AdminPatientController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SpecialtyController as AdminSpecialtyController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Admin\LabBookingController as AdminLabBookingController;

use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\Doctor\ConsultationController as DoctorConsultationController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\LabTestController;

/*
|--------------------------------------------------------------------------
| Chatbot & AI Information Module Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Main AI Chatbot Interface Route
    Route::get('/chatbot', function () {
        return view('chatbot.index');
    })->name('chatbot.index');

    // AI Chatbot Message Processing API Endpoint
    Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');

    // AI Usage Guide & Medical Disclaimer Information Page
    Route::get('/ai-info', function () {
        return view('chatbot.ai-info');
    })->name('chatbot.info');
});


/*
|--------------------------------------------------------------------------
| Lab Tests Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/lab-tests', [LabTestController::class, 'index'])->name('lab.index');
    Route::post('/lab-tests/book', [LabTestController::class, 'store'])->name('lab.store');
    Route::get('/my-lab-bookings', [LabTestController::class, 'myBookings'])->name('lab.my_bookings');
    Route::patch('/lab-tests/{id}/cancel', [LabTestController::class, 'cancel'])->name('lab.cancel');
});

/*
|--------------------------------------------------------------------------
| Health & Wellness Information Pages
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/depression-anxiety-info', function () {
        return view('depression_anxiety.info');
    })->name('depression_anxiety.info');

    Route::get('/child-feeding-info', function () {
        return view('child_feeding.info');
    })->name('child_feeding.info');

    Route::get('/cold-cough-fever-info', function () {
        return view('cold_cough_fever.info');
    })->name('cold_cough_fever.info');

    Route::get('/joint-pain-info', function () {
        return view('joint_pain.info');
    })->name('joint_pain.info');

    Route::get('/skin-info', function () {
        return view('skin.info');
    })->name('skin.info');

    Route::get('/pregnancy-info', function () {
        return view('pregnancy.info');
    })->name('pregnancy.info');
});

/*
|--------------------------------------------------------------------------
| Public Welcome & Home Pages
|--------------------------------------------------------------------------
*/


// Nurse Portal
use App\Http\Controllers\Nurse\DashboardController as NurseDashboardController;
use App\Http\Controllers\Nurse\ProfileController as NurseProfileController;
use App\Http\Controllers\Nurse\AppointmentTriageController;
use App\Http\Controllers\Nurse\VitalSignController;
use App\Http\Controllers\Nurse\WalkInController;
use App\Http\Controllers\Nurse\LabBookingController as NurseLabBookingController;


/*
|--------------------------------------------------------------------------
| Public Welcome Page
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

/*
|--------------------------------------------------------------------------
| Main Home Page
|--------------------------------------------------------------------------
*/

Route::get('/home', function () {
    return view('home');
})->name('home');

// Pharmacy
use App\Http\Controllers\PharmacyController;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => view('welcome'))->name('welcome');
Route::get('/home', fn() => view('home'))->name('home');

/*
|--------------------------------------------------------------------------
| Health Concern Info Pages (Log වුණු අයට පමණි)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/concerns/pregnancy', fn () => view('pregnancy.info'))->name('concerns.pregnancy');
    Route::get('/concerns/skin', fn () => view('skin.info'))->name('concerns.skin');
    Route::get('/concerns/joint-pain', fn () => view('joint_pain.info'))->name('concerns.joint_pain');
    Route::get('/concerns/cold-cough-fever', fn () => view('cold_cough_fever.info'))->name('concerns.cold_cough_fever');
    Route::get('/concerns/child-feeding', fn () => view('child_feeding.info'))->name('concerns.child_feeding');
    Route::get('/concerns/depression-anxiety', fn () => view('depression_anxiety.info'))->name('concerns.depression_anxiety');
});
// Public doctor listing
Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/video-consult', fn() => view('services.video-consult'))->name('services.video-consult');
Route::get('/surgeries', fn() => view('services.surgeries'))->name('services.surgeries');
Route::get('/providers', fn() => view('pages.providers'))->name('pages.providers');
Route::get('/security-help', fn() => view('pages.security-help'))->name('pages.security-help');


/*
|--------------------------------------------------------------------------

|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Doctors

    Route::get('/doctors',              [AdminDoctorController::class, 'index'])->name('doctors.index');
    Route::get('/doctors/create',       [AdminDoctorController::class, 'create'])->name('doctors.create');
    Route::post('/doctors',             [AdminDoctorController::class, 'store'])->name('doctors.store');
    Route::get('/doctors/{doctor}/edit', [AdminDoctorController::class, 'edit'])->name('doctors.edit');
    Route::put('/doctors/{doctor}',      [AdminDoctorController::class, 'update'])->name('doctors.update');
    Route::delete('/doctors/{doctor}',   [AdminDoctorController::class, 'destroy'])->name('doctors.destroy');

    Route::get('/doctors',          [AdminDoctorController::class, 'index'])->name('doctors.index');
    Route::get('/doctors/create',   [AdminDoctorController::class, 'create'])->name('doctors.create');
    Route::post('/doctors',         [AdminDoctorController::class, 'store'])->name('doctors.store');
    Route::delete('/doctors/{doctor}', [AdminDoctorController::class, 'destroy'])->name('doctors.destroy');
});


/*

| Doctor Search - Public / Patient
|--------------------------------------------------------------------------
*/



    // Pharmacists
    Route::get('/pharmacists',                 [AdminPharmacistController::class, 'index'])->name('pharmacists.index');
    Route::get('/pharmacists/create',          [AdminPharmacistController::class, 'create'])->name('pharmacists.create');
    Route::post('/pharmacists',                [AdminPharmacistController::class, 'store'])->name('pharmacists.store');
    Route::get('/pharmacists/{pharmacist}/edit', [AdminPharmacistController::class, 'edit'])->name('pharmacists.edit');
    Route::put('/pharmacists/{pharmacist}',     [AdminPharmacistController::class, 'update'])->name('pharmacists.update');
    Route::delete('/pharmacists/{pharmacist}', [AdminPharmacistController::class, 'destroy'])->name('pharmacists.destroy');

    // Nurses
    Route::get('/nurses',              [AdminNurseController::class, 'index'])->name('nurses.index');
    Route::get('/nurses/create',       [AdminNurseController::class, 'create'])->name('nurses.create');
    Route::post('/nurses',             [AdminNurseController::class, 'store'])->name('nurses.store');
    Route::get('/nurses/{nurse}/edit', [AdminNurseController::class, 'edit'])->name('nurses.edit');
    Route::put('/nurses/{nurse}',      [AdminNurseController::class, 'update'])->name('nurses.update');
    Route::delete('/nurses/{nurse}',   [AdminNurseController::class, 'destroy'])->name('nurses.destroy');

    // Patients
    Route::get('/patients',                     [AdminPatientController::class, 'index'])->name('patients.index');
    Route::delete('/patients/{patient}',        [AdminPatientController::class, 'destroy'])->name('patients.destroy');


    // Appointments
    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
    Route::patch('/appointments/{appointment}/status', [AdminAppointmentController::class, 'updateStatus'])->name('appointments.updateStatus');

    // Reports
    Route::get('/reports',            [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-csv', [AdminReportController::class, 'exportCsv'])->name('reports.exportCsv');

    // Admin Profile
    Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/avatar', [AdminProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::delete('/profile/avatar', [AdminProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');

    // Clinic Settings
    Route::get('/settings',               [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/general',      [AdminSettingController::class, 'updateGeneral'])->name('settings.general');
    Route::post('/settings/rules',        [AdminSettingController::class, 'updateRules'])->name('settings.rules');
    Route::post('/settings/announcement', [AdminSettingController::class, 'updateAnnouncement'])->name('settings.announcement');

    // Medical Specialties
    Route::post('/specialties',                     [AdminSpecialtyController::class, 'store'])->name('specialties.store');
    Route::patch('/specialties/{specialty}/toggle', [AdminSpecialtyController::class, 'toggle'])->name('specialties.toggle');
    Route::put('/specialties/{specialty}',          [AdminSpecialtyController::class, 'update'])->name('specialties.update');
    Route::delete('/specialties/{specialty}',       [AdminSpecialtyController::class, 'destroy'])->name('specialties.destroy');

    // Consultation Rooms
    Route::post('/rooms',               [AdminRoomController::class, 'store'])->name('rooms.store');
    Route::patch('/rooms/{room}/toggle', [AdminRoomController::class, 'toggle'])->name('rooms.toggle');
    Route::delete('/rooms/{room}',       [AdminRoomController::class, 'destroy'])->name('rooms.destroy');

    // Lab Test Bookings Management
    Route::get('/lab-bookings',                        [AdminLabBookingController::class, 'index'])->name('lab-bookings.index');
    Route::patch('/lab-bookings/{labBooking}/status',  [AdminLabBookingController::class, 'updateStatus'])->name('lab-bookings.update-status');
    Route::delete('/lab-bookings/{labBooking}',        [AdminLabBookingController::class, 'destroy'])->name('lab-bookings.destroy');
});


/*
|--------------------------------------------------------------------------
| Doctor Portal
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:doctor'])->group(function () {


    // Administrator Reports & Analytics
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [AdminReportController::class, 'exportCsv'])->name('reports.export');

    // Administrator Pharmacist Management
    Route::get('/pharmacists', [AdminPharmacistController::class, 'index'])->name('pharmacists.index');
    Route::get('/pharmacists/create', [AdminPharmacistController::class, 'create'])->name('pharmacists.create');
    Route::post('/pharmacists', [AdminPharmacistController::class, 'store'])->name('pharmacists.store');
    Route::delete('/pharmacists/{pharmacist}', [AdminPharmacistController::class, 'destroy'])->name('pharmacists.destroy');

    // Doctor Dashboard
    Route::get(
        '/doctor/dashboard',
        [DashboardController::class, 'dashboard']
    )->name('doctor.dashboard');

    // View Consultation
    Route::get(
        '/doctor/consultations/{appointment}',
        [ConsultationController::class, 'show']
    )->name('doctor.consultation.show');

    // Save Consultation
    Route::post(
        '/doctor/consultations/{appointment}',
        [ConsultationController::class, 'store']
    )->name('doctor.consultation.store');

    // Create Prescription using Consultation ID
    Route::get(
        '/doctor/prescriptions/create/{consultation}',
        [PrescriptionController::class, 'create']
    )->name('doctor.prescription.create');

    // Save Prescription using Consultation ID
    Route::post(
        '/doctor/prescriptions/{consultation}',
        [PrescriptionController::class, 'store']
    )->name('doctor.prescription.store');

    Route::get(
        '/doctor/prescriptions/{prescription}/summary',
        [PrescriptionController::class, 'summary']
    )->name('doctor.prescription.summary');

    Route::delete(
        '/doctor/appointments/{appointment}/consultation',
        [PrescriptionController::class, 'destroy']
    )->name('doctor.consultation.destroy');

    Route::get(
        '/doctor/profile',
        [DashboardController::class, 'profile']
    )->name('doctor.profile');

    Route::get(
        '/doctor/profile',
        [DashboardController::class, 'profile']
    )->name('doctor.profile');

    Route::get(
        '/doctor/appointments/{appointment}/patients/{patient}/history',
        [ConsultationController::class, 'history']
    )->name('doctor.patient.history');

    Route::get(
        '/doctor/appointments/{appointment}/patients/{patient}/history',
        [ConsultationController::class, 'history']
    )->name('doctor.patient.history');

    Route::get('/doctor/profile/edit', [DashboardController::class, 'editProfile'])
        ->name('doctor.profile.edit');

    Route::put('/doctor/profile', [DashboardController::class, 'updateProfile'])
        ->name('doctor.profile.update');

});


    Route::get('/doctor/dashboard', [DashboardController::class, 'dashboard'])->name('doctor.dashboard');

    Route::get('/doctor/profile',       [DashboardController::class, 'profile'])->name('doctor.profile');
    Route::get('/doctor/profile/edit',  [DashboardController::class, 'editProfile'])->name('doctor.profile.edit');
    Route::put('/doctor/profile',       [DashboardController::class, 'updateProfile'])->name('doctor.profile.update');

    Route::get('/doctor/consultations/{appointment}',  [ConsultationController::class, 'show'])->name('doctor.consultation.show');
    Route::post('/doctor/consultations/{appointment}', [ConsultationController::class, 'store'])->name('doctor.consultation.store');

    Route::get('/doctor/prescriptions/create/{consultation}', [PrescriptionController::class, 'create'])->name('doctor.prescription.create');
    Route::post('/doctor/prescriptions/{consultation}',       [PrescriptionController::class, 'store'])->name('doctor.prescription.store');
    Route::get('/doctor/prescriptions/{prescription}/summary', [PrescriptionController::class, 'summary'])->name('doctor.prescription.summary');

    Route::delete('/doctor/appointments/{appointment}/consultation', [PrescriptionController::class, 'destroy'])->name('doctor.consultation.destroy');

    Route::get('/doctor/appointments/{appointment}/patients/{patient}/history', [ConsultationController::class, 'history'])->name('doctor.patient.history');
});


/*
|--------------------------------------------------------------------------
| Nurse Portal
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:nurse'])->group(function () {


    Route::get('/nurse/profile',   [NurseProfileController::class, 'index'])->name('nurse.profile');


// Doctor Send Medicine Note to Pharmacy
Route::middleware(['auth'])->group(function () {
    Route::get('/doctor/prescribe', [PharmacyController::class, 'createDoctorNote'])->name('doctor.prescribe.create');
    Route::post('/doctor/prescribe', [PharmacyController::class, 'storeDoctorNote'])->name('doctor.prescribe.store');
});

/*
|--------------------------------------------------------------------------
| Pharmacist & Pharmacy Admin Portal Routes (Updated New UI)


    Route::get('/nurse/dashboard', [NurseDashboardController::class, 'index'])->name('nurse.dashboard');

    Route::get('/nurse/appointments/{appointment}/vitals',         [VitalSignController::class, 'create'])->name('nurse.vitals.create');
    Route::post('/nurse/appointments/{appointment}/vitals',        [VitalSignController::class, 'store'])->name('nurse.vitals.store');
    Route::get('/nurse/appointments/{appointment}/vitals/summary', [VitalSignController::class, 'summary'])->name('nurse.vitals.summary');
    Route::delete('/nurse/appointments/{appointment}/vitals',      [VitalSignController::class, 'destroy'])->name('nurse.vitals.destroy');

    Route::get('/nurse/walk-ins/create', [WalkInController::class, 'create'])->name('nurse.walkins.create');
    Route::post('/nurse/walk-ins',       [WalkInController::class, 'store'])->name('nurse.walkins.store');

    // Nurse Triage & Patient Approval
    Route::post('/nurse/appointments/{appointment}/approve', [AppointmentTriageController::class, 'approve'])->name('nurse.appointments.approve');
    Route::patch('/nurse/appointments/{appointment}/vitals', [AppointmentTriageController::class, 'updateVitals'])->name('nurse.appointments.vitals');

    // Nurse Lab Bookings Management
    Route::get('/nurse/lab-bookings',                       [NurseLabBookingController::class, 'index'])->name('nurse.lab-bookings.index');
    Route::patch('/nurse/lab-bookings/{labBooking}/status', [NurseLabBookingController::class, 'updateStatus'])->name('nurse.lab-bookings.update-status');
});

/*
|--------------------------------------------------------------------------
| Pharmacist Portal

|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pharmacist'])->prefix('pharmacist')->name('pharmacist.')->group(function () {

    Route::get('/dashboard',    [PharmacyController::class, 'dashboard'])->name('dashboard');

    // Profile
    Route::get('/profile/edit', [PharmacyController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile',     [PharmacyController::class, 'updateProfile'])->name('profile.update');

    // Medicine Inventory
    Route::get('/medicines',              [PharmacyController::class, 'inventory'])->name('medicines.index');
    Route::post('/medicines',             [PharmacyController::class, 'storeMedicine'])->name('medicines.store');
    Route::put('/medicines/{id}',         [PharmacyController::class, 'updateMedicine'])->name('medicines.update');
    Route::delete('/medicines/{id}',      [PharmacyController::class, 'destroyMedicine'])->name('medicines.destroy');

    // Prescriptions / Notes
    Route::get('/prescriptions',                       [PharmacyController::class, 'receivedNotes'])->name('prescriptions.index');
    Route::patch('/prescriptions/{id}/dispense',       [PharmacyController::class, 'issueMedicineNote'])->name('prescriptions.dispense');
});

/*
|--------------------------------------------------------------------------
| Pharmacy Route Aliases  (views still use legacy  pharmacy.*  names)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pharmacist'])->prefix('pharmacy')->name('pharmacy.')->group(function () {

    Route::get('/dashboard',              [PharmacyController::class, 'dashboard'])->name('dashboard');

    // Profile
    Route::get('/profile/edit',           [PharmacyController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile',               [PharmacyController::class, 'updateProfile'])->name('profile.update');

    // Inventory
    Route::get('/medicines',              [PharmacyController::class, 'inventory'])->name('inventory.index');
    Route::post('/medicines',             [PharmacyController::class, 'storeMedicine'])->name('inventory.store');
    Route::put('/medicines/{id}',         [PharmacyController::class, 'updateMedicine'])->name('inventory.update');
    Route::delete('/medicines/{id}',      [PharmacyController::class, 'destroyMedicine'])->name('inventory.destroy');

    // Notes / Prescriptions
    Route::get('/prescriptions',                 [PharmacyController::class, 'receivedNotes'])->name('notes.index');
    Route::patch('/prescriptions/{id}/dispense', [PharmacyController::class, 'issueMedicineNote'])->name('notes.issue');
});

/*
|--------------------------------------------------------------------------

|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/appointments/book/{doctor}',         [AppointmentController::class, 'create'])->name('appointments.book');
    Route::post('/appointments/book/{doctor}',        [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/my-appointments',                    [AppointmentController::class, 'myAppointments'])->name('appointments.index');
    Route::patch('/appointments/{appointment}/cancel',[AppointmentController::class, 'cancel'])->name('appointments.cancel');


    Route::get('/lab-tests',              [LabTestController::class, 'index'])->name('lab-tests.index');
    Route::get('/lab-tests-catalog',      [LabTestController::class, 'index'])->name('lab.index');


/*
|--------------------------------------------------------------------------
| Nurse Dashboard
|--------------------------------------------------------------------------
*/

Route::get(
    '/nurse/dashboard',
    [NurseDashboardController::class, 'index']
)
    ->middleware(['auth', 'role:nurse'])
    ->name('nurse.dashboard');

Route::get(
    '/nurse/appointments/{appointment}/vitals',
    [VitalSignController::class, 'create']
)
    ->middleware(['auth', 'role:nurse'])
    ->name('nurse.vitals.create');

Route::post(
    '/nurse/appointments/{appointment}/vitals',
    [VitalSignController::class, 'store']
)
    ->middleware(['auth', 'role:nurse'])
    ->name('nurse.vitals.store');

Route::get(
    '/nurse/appointments/{appointment}/vitals/summary',
    [VitalSignController::class, 'summary']
)
    ->middleware(['auth', 'role:nurse'])
    ->name('nurse.vitals.summary');

Route::delete(
    '/nurse/appointments/{appointment}/vitals',
    [VitalSignController::class, 'destroy']
)
    ->middleware(['auth', 'role:nurse'])
    ->name('nurse.vitals.destroy');

Route::get(
    '/nurse/profile',
    [NurseDashboardController::class, 'profile']
)
    ->middleware(['auth', 'role:nurse'])
    ->name('nurse.profile');

Route::get('/nurse/profile', [App\Http\Controllers\Nurse\DashboardController::class, 'profile'])
    ->middleware(['auth', 'role:nurse'])
    ->name('nurse.profile');

Route::get(
    '/nurse/walk-ins/create',
    [WalkInController::class, 'create']
)
    ->middleware(['auth', 'role:nurse'])
    ->name('nurse.walkins.create');

Route::post(
    '/nurse/walk-ins',
    [WalkInController::class, 'store']
)
    ->middleware(['auth', 'role:nurse'])
    ->name('nurse.walkins.store');

Route::middleware([
    'auth',
    'role:nurse'
])->group(function () {

    Route::get(
        '/nurse/appointments/{appointment}/vitals',
        [VitalSignController::class, 'create']
    )->name('nurse.vitals.create');

    Route::post(
        '/nurse/appointments/{appointment}/vitals',
        [VitalSignController::class, 'store']
    )->name('nurse.vitals.store');

    Route::get(
        '/nurse/appointments/{appointment}/vitals/summary',
        [VitalSignController::class, 'summary']
    )->name('nurse.vitals.summary');

    Route::delete(
        '/nurse/appointments/{appointment}/vitals',
        [VitalSignController::class, 'destroy']
    )->name('nurse.vitals.destroy');


    Route::get('/lab-tests',              [LabTestController::class, 'index'])->name('lab.index');

    Route::post('/lab-tests/book',        [LabTestController::class, 'store'])->name('lab.store');
    Route::get('/my-lab-bookings',        [LabTestController::class, 'myBookings'])->name('lab.my_bookings');
    Route::patch('/lab-tests/{id}/cancel',[LabTestController::class, 'cancel'])->name('lab.cancel');
});

/*
|--------------------------------------------------------------------------
| Chatbot
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');
    Route::get('/chatbot', fn() => view('chatbot.index'))->name('chatbot.index');

});

/*
|--------------------------------------------------------------------------
| Health & Wellness Info Pages
|--------------------------------------------------------------------------
*/


Route::get('/dashboard', function () {
    return view('dashboard');
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Patient Appointment Booking & Management
| Profile

Route::middleware(['auth'])->group(function () {
    Route::get('/depression-anxiety-info', fn() => view('depression_anxiety.info'))->name('depression_anxiety.info');
    Route::get('/child-feeding-info',      fn() => view('child_feeding.info'))->name('child_feeding.info');
    Route::get('/cold-cough-fever-info',   fn() => view('cold_cough_fever.info'))->name('cold_cough_fever.info');
    Route::get('/joint-pain-info',         fn() => view('joint_pain.info'))->name('joint_pain.info');
    Route::get('/skin-info',               fn() => view('skin.info'))->name('skin.info');
    Route::get('/pregnancy-info',          fn() => view('pregnancy.info'))->name('pregnancy.info');
});

/*
|--------------------------------------------------------------------------
| Profile (Authenticated)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', fn() => view('dashboard'))->middleware('verified')->name('dashboard');
});

/*
|--------------------------------------------------------------------------

|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/auth/{provider}/redirect', [SocialLoginController::class, 'redirect'])->name('social.redirect');
    Route::get('/auth/{provider}/callback', [SocialLoginController::class, 'callback'])->name('social.callback');
});

/*
|--------------------------------------------------------------------------

| Chatbot & Patient Appointment Booking (Auth Required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');
    Route::get('/chatbot', function () {
        return view('chatbot.index');
    })->name('chatbot.index');

});

Route::middleware(['auth'])->group(function () {

    Route::get(
        '/appointments/book/{doctor}',
        [AppointmentController::class, 'create']
    )->name('appointments.book');

    Route::post(
        '/appointments/book/{doctor}',
        [AppointmentController::class, 'store']
    )->name('appointments.store');

    Route::get(
        '/my-appointments',
        [AppointmentController::class, 'myAppointments']
    )->name('appointments.index');

    Route::patch(
        '/appointments/{appointment}/cancel',
        [AppointmentController::class, 'cancel']
    )->name('appointments.cancel');

});

require __DIR__.'/auth.php';

| Auth Routes (login, register, password reset, logout)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

