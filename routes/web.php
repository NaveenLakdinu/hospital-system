<?php

use Illuminate\Support\Facades\Route;

// Auth & Profile
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\ProfileController;

// Public / Patient
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\LabTestController;

// Doctor Portal
use App\Http\Controllers\Doctor\AvailabilityController;
use App\Http\Controllers\Doctor\LabRequestController;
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

// Nurse Portal
use App\Http\Controllers\Nurse\DashboardController as NurseDashboardController;
use App\Http\Controllers\Nurse\ProfileController as NurseProfileController;
use App\Http\Controllers\Nurse\VitalSignController;
use App\Http\Controllers\Nurse\WalkInController;

use App\Http\Controllers\Nurse\AppointmentTriageController;
use App\Http\Controllers\Nurse\LabBookingController as NurseLabBookingController;

// Pharmacy
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\Pharmacist\PrescriptionController as PharmacistPrescriptionController;


/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('welcome'))->name('welcome');

Route::get('/home', fn() => view('home'))->name('home');

Route::get('/doctors', [DoctorController::class, 'index'])
    ->name('doctors.index');

Route::get('/video-consult', fn() => view('services.video-consult'))
    ->name('services.video-consult');

Route::get('/surgeries', fn() => view('services.surgeries'))
    ->name('services.surgeries');

Route::get('/providers', fn() => view('pages.providers'))
    ->name('pages.providers');

Route::get('/security-help', fn() => view('pages.security-help'))
    ->name('pages.security-help');


/*
|--------------------------------------------------------------------------
| Admin Portal
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [AdminDashboardController::class, 'index']
        )->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Doctors
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/doctors',
            [AdminDoctorController::class, 'index']
        )->name('doctors.index');


        Route::get(
            '/doctors/create',
            [AdminDoctorController::class, 'create']
        )->name('doctors.create');


        Route::post(
            '/doctors',
            [AdminDoctorController::class, 'store']
        )->name('doctors.store');


        Route::get('/doctors/{doctor}/edit', [AdminDoctorController::class, 'edit'])->name('doctors.edit');
        Route::put('/doctors/{doctor}',      [AdminDoctorController::class, 'update'])->name('doctors.update');

        Route::delete(
            '/doctors/{doctor}',
            [AdminDoctorController::class, 'destroy']
        )->name('doctors.destroy');


        /*
        |--------------------------------------------------------------------------
        | Pharmacists
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pharmacists',
            [AdminPharmacistController::class, 'index']
        )->name('pharmacists.index');


        Route::get(
            '/pharmacists/create',
            [AdminPharmacistController::class, 'create']
        )->name('pharmacists.create');


        Route::post(
            '/pharmacists',
            [AdminPharmacistController::class, 'store']
        )->name('pharmacists.store');


        Route::get('/pharmacists/{pharmacist}/edit', [AdminPharmacistController::class, 'edit'])->name('pharmacists.edit');
        Route::put('/pharmacists/{pharmacist}',     [AdminPharmacistController::class, 'update'])->name('pharmacists.update');

        Route::delete(
            '/pharmacists/{pharmacist}',
            [AdminPharmacistController::class, 'destroy']
        )->name('pharmacists.destroy');


        /*
        |--------------------------------------------------------------------------
        | Nurses
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/nurses',
            [AdminNurseController::class, 'index']
        )->name('nurses.index');


        Route::get(
            '/nurses/create',
            [AdminNurseController::class, 'create']
        )->name('nurses.create');


        Route::post(
            '/nurses',
            [AdminNurseController::class, 'store']
        )->name('nurses.store');


        Route::get(
            '/nurses/{nurse}/edit',
            [AdminNurseController::class, 'edit']
        )->name('nurses.edit');


        Route::put(
            '/nurses/{nurse}',
            [AdminNurseController::class, 'update']
        )->name('nurses.update');


        Route::delete(
            '/nurses/{nurse}',
            [AdminNurseController::class, 'destroy']
        )->name('nurses.destroy');


        /*
        |--------------------------------------------------------------------------
        | Patients
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/patients',
            [AdminPatientController::class, 'index']
        )->name('patients.index');


        Route::delete(
            '/patients/{patient}',
            [AdminPatientController::class, 'destroy']
        )->name('patients.destroy');


        /*
        |--------------------------------------------------------------------------
        | Appointments
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/appointments',
            [AdminAppointmentController::class, 'index']
        )->name('appointments.index');


        Route::patch(
            '/appointments/{appointment}/status',
            [AdminAppointmentController::class, 'updateStatus']
        )->name('appointments.updateStatus');


        /*
        |--------------------------------------------------------------------------
        | Reports
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/reports',
            [AdminReportController::class, 'index']
        )->name('reports.index');


        Route::get(
            '/reports/export-csv',
            [AdminReportController::class, 'exportCsv']
        )->name('reports.exportCsv');

        Route::get('/reports/export', [AdminReportController::class, 'exportCsv'])->name('reports.export');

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
        Route::post('/specialties',                     [AdminSpecialtyController::class, 'store'])->name('specialties.store');
        Route::patch('/specialties/{specialty}/toggle', [AdminSpecialtyController::class, 'toggle'])->name('specialties.toggle');
        Route::put('/specialties/{specialty}',          [AdminSpecialtyController::class, 'update'])->name('specialties.update');
        Route::delete('/specialties/{specialty}',       [AdminSpecialtyController::class, 'destroy'])->name('specialties.destroy');
        Route::post('/rooms',               [AdminRoomController::class, 'store'])->name('rooms.store');
        Route::patch('/rooms/{room}/toggle', [AdminRoomController::class, 'toggle'])->name('rooms.toggle');
        Route::delete('/rooms/{room}',       [AdminRoomController::class, 'destroy'])->name('rooms.destroy');

        // Laboratory
        Route::get('/lab-bookings',                        [AdminLabBookingController::class, 'index'])->name('lab-bookings.index');
        Route::patch('/lab-bookings/{labBooking}/status',  [AdminLabBookingController::class, 'updateStatus'])->name('lab-bookings.update-status');
        Route::delete('/lab-bookings/{labBooking}',        [AdminLabBookingController::class, 'destroy'])->name('lab-bookings.destroy');

    });


/*
|--------------------------------------------------------------------------
| Doctor Portal
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:doctor'])
    ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/doctor/dashboard',
            [DashboardController::class, 'dashboard']
        )->name('doctor.dashboard');

        Route::get('/doctor/availability', [AvailabilityController::class, 'edit'])
            ->name('doctor.availability.edit');

        Route::put('/doctor/availability', [AvailabilityController::class, 'update'])
            ->name('doctor.availability.update');


        /*
        |--------------------------------------------------------------------------
        | Doctor Profile
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/doctor/profile',
            [DashboardController::class, 'profile']
        )->name('doctor.profile');


        Route::get(
            '/doctor/profile/edit',
            [DashboardController::class, 'editProfile']
        )->name('doctor.profile.edit');


        Route::put(
            '/doctor/profile',
            [DashboardController::class, 'updateProfile']
        )->name('doctor.profile.update');


        /*
        |--------------------------------------------------------------------------
        | Consultations
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/doctor/consultations/{appointment}',
            [ConsultationController::class, 'show']
        )->name('doctor.consultation.show');


        Route::post(
            '/doctor/consultations/{appointment}',
            [ConsultationController::class, 'store']
        )->name('doctor.consultation.store');


        Route::post('/doctor/consultations/{consultation}/lab-requests', [LabRequestController::class, 'store'])
            ->name('doctor.lab-requests.store');

        /*
        |--------------------------------------------------------------------------
        | Prescriptions
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/doctor/prescriptions/create/{consultation}',
            [PrescriptionController::class, 'create']
        )->name('doctor.prescription.create');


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


        /*
        |--------------------------------------------------------------------------
        | Patient History
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/doctor/appointments/{appointment}/patients/{patient}/history',
            [ConsultationController::class, 'history']
        )->name('doctor.patient.history');


        /*
        |--------------------------------------------------------------------------
        | Send Medicine Note to Pharmacy
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/doctor/prescribe',
            [PharmacyController::class, 'createDoctorNote']
        )->name('doctor.prescribe.create');


        Route::post(
            '/doctor/prescribe',
            [PharmacyController::class, 'storeDoctorNote']
        )->name('doctor.prescribe.store');

    });


/*
|--------------------------------------------------------------------------
| Nurse Portal
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:nurse'])
    ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/nurse/dashboard',
            [NurseDashboardController::class, 'index']
        )->name('nurse.dashboard');


        /*
        |--------------------------------------------------------------------------
        | Profile
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/nurse/profile',
            [NurseProfileController::class, 'index']
        )->name('nurse.profile');

        Route::patch('/nurse/profile', [NurseProfileController::class, 'update'])
            ->name('nurse.profile.update');


        /*
        |--------------------------------------------------------------------------
        | Vital Signs
        |--------------------------------------------------------------------------
        */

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


        /*
        |--------------------------------------------------------------------------
        | Walk-In Patients
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/nurse/walk-ins/create',
            [WalkInController::class, 'create']
        )->name('nurse.walkins.create');


        Route::post(
            '/nurse/walk-ins',
            [WalkInController::class, 'store']
        )->name('nurse.walkins.store');

        Route::post('/nurse/appointments/{appointment}/approve', [AppointmentTriageController::class, 'approve'])->name('nurse.appointments.approve');
        Route::patch('/nurse/appointments/{appointment}/vitals', [AppointmentTriageController::class, 'updateVitals'])->name('nurse.appointments.vitals');
        Route::get('/nurse/lab-bookings',                       [NurseLabBookingController::class, 'index'])->name('nurse.lab-bookings.index');
        Route::patch('/nurse/lab-bookings/{labBooking}/status', [NurseLabBookingController::class, 'updateStatus'])->name('nurse.lab-bookings.update-status');

    });


/*
|--------------------------------------------------------------------------
| Pharmacist Portal
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pharmacist'])
    ->prefix('pharmacist')
    ->name('pharmacist.')
    ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [PharmacyController::class, 'dashboard']
        )->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Pharmacy Profile
        |--------------------------------------------------------------------------
        */

        Route::get('/profile/edit', [PharmacyController::class, 'editProfile'])->name('profile.edit');

        Route::match(
            ['post', 'put'],
            '/profile',
            [PharmacyController::class, 'updateProfile']
        )->name('profile.update');


        /*
        |--------------------------------------------------------------------------
        | Medicine Inventory
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/medicines',
            [PharmacyController::class, 'inventory']
        )->name('medicines.index');


        Route::post(
            '/medicines',
            [PharmacyController::class, 'storeMedicine']
        )->name('medicines.store');


        Route::put('/medicines/{medicine}', [PharmacyController::class, 'updateMedicine'])->name('medicines.update');
        Route::delete('/medicines/{medicine}', [PharmacyController::class, 'destroyMedicine'])->name('medicines.destroy');
        Route::get('/doctor-records', [PharmacyController::class, 'doctorRecords'])->name('doctor-records');
        Route::get('/reports', [PharmacyController::class, 'reports'])->name('reports');

        /*
        |--------------------------------------------------------------------------
        | Prescriptions
        |--------------------------------------------------------------------------
        */

        Route::get('/clinical-prescriptions', [PharmacistPrescriptionController::class, 'index'])
            ->name('clinical-prescriptions.index');
        Route::get('/clinical-prescriptions/{prescription}', [PharmacistPrescriptionController::class, 'show'])
            ->name('clinical-prescriptions.show');
        Route::patch('/clinical-prescriptions/{prescription}/dispense', [PharmacistPrescriptionController::class, 'dispense'])
            ->name('clinical-prescriptions.dispense');

        Route::get(
            '/prescriptions',
            [PharmacyController::class, 'receivedNotes']
        )->name('prescriptions.index');


        Route::patch(
            '/prescriptions/{id}/dispense',
            [PharmacyController::class, 'issueMedicineNote']
        )->name('prescriptions.dispense');

    });


/*
|--------------------------------------------------------------------------
| Patient Appointments & Lab Tests
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | Appointments
        |--------------------------------------------------------------------------
        */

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


        /*
        |--------------------------------------------------------------------------
        | Lab Tests
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/lab-tests',
            [LabTestController::class, 'index']
        )->name('lab-tests.index');


        Route::post(
            '/lab-tests/book',
            [LabTestController::class, 'store']
        )->name('lab.store');


        Route::get(
            '/my-lab-bookings',
            [LabTestController::class, 'myBookings']
        )->name('lab.my_bookings');


        Route::patch(
            '/lab-tests/{id}/cancel',
            [LabTestController::class, 'cancel']
        )->name('lab.cancel');

    });


/*
|--------------------------------------------------------------------------
| Chatbot & AI Information
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->group(function () {


        Route::get(
            '/chatbot',
            fn() => view('chatbot.index')
        )->name('chatbot.index');


        Route::post(
            '/chatbot/ask',
            [ChatbotController::class, 'ask']
        )->name('chatbot.ask');


        Route::get(
            '/ai-info',
            fn() => view('chatbot.ai-info')
        )->name('chatbot.info');

    });


/*
|--------------------------------------------------------------------------
| Health & Wellness Info Pages
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->group(function () {


        Route::get(
            '/depression-anxiety-info',
            fn() => view('depression_anxiety.info')
        )->name('depression_anxiety.info');

        Route::view('/concerns/depression-anxiety', 'depression_anxiety.info')->name('concerns.depression_anxiety');


        Route::get(
            '/child-feeding-info',
            fn() => view('child_feeding.info')
        )->name('child_feeding.info');

        Route::view('/concerns/child-feeding', 'child_feeding.info')->name('concerns.child_feeding');


        Route::get(
            '/cold-cough-fever-info',
            fn() => view('cold_cough_fever.info')
        )->name('cold_cough_fever.info');

        Route::view('/concerns/cold-cough-fever', 'cold_cough_fever.info')->name('concerns.cold_cough_fever');


        Route::get(
            '/joint-pain-info',
            fn() => view('joint_pain.info')
        )->name('joint_pain.info');

        Route::view('/concerns/joint-pain', 'joint_pain.info')->name('concerns.joint_pain');


        Route::get(
            '/skin-info',
            fn() => view('skin.info')
        )->name('skin.info');

        Route::view('/concerns/skin', 'skin.info')->name('concerns.skin');


        Route::get(
            '/pregnancy-info',
            fn() => view('pregnancy.info')
        )->name('pregnancy.info');

        Route::view('/concerns/pregnancy', 'pregnancy.info')->name('concerns.pregnancy');

    });


/*
|--------------------------------------------------------------------------
| Profile & Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->group(function () {


        Route::get(
            '/profile',
            [ProfileController::class, 'edit']
        )->name('profile.edit');


        Route::patch(
            '/profile',
            [ProfileController::class, 'update']
        )->name('profile.update');


        Route::delete(
            '/profile',
            [ProfileController::class, 'destroy']
        )->name('profile.destroy');


        Route::get(
            '/dashboard',
            fn() => view('dashboard')
        )
            ->middleware('verified')
            ->name('dashboard');

    });


/*
|--------------------------------------------------------------------------
| Social Login
|--------------------------------------------------------------------------
*/

Route::middleware('guest')
    ->group(function () {


        Route::get(
            '/auth/{provider}/redirect',
            [SocialLoginController::class, 'redirect']
        )->name('social.redirect');


        Route::get(
            '/auth/{provider}/callback',
            [SocialLoginController::class, 'callback']
        )->name('social.callback');

    });


/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';