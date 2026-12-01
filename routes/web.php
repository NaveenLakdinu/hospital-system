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

// Nurse Portal
use App\Http\Controllers\Nurse\DashboardController as NurseDashboardController;
use App\Http\Controllers\Nurse\ProfileController as NurseProfileController;
use App\Http\Controllers\Nurse\VitalSignController;
use App\Http\Controllers\Nurse\WalkInController;

// Pharmacy
use App\Http\Controllers\PharmacyController;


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


        /*
        |--------------------------------------------------------------------------
        | Prescriptions
        |--------------------------------------------------------------------------
        */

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
        )->name('lab.index');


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


        Route::get(
            '/child-feeding-info',
            fn() => view('child_feeding.info')
        )->name('child_feeding.info');


        Route::get(
            '/cold-cough-fever-info',
            fn() => view('cold_cough_fever.info')
        )->name('cold_cough_fever.info');


        Route::get(
            '/joint-pain-info',
            fn() => view('joint_pain.info')
        )->name('joint_pain.info');


        Route::get(
            '/skin-info',
            fn() => view('skin.info')
        )->name('skin.info');


        Route::get(
            '/pregnancy-info',
            fn() => view('pregnancy.info')
        )->name('pregnancy.info');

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