# 🏥 Hospital Management System — System Architecture & Documentation

> **Status:** Fully Functional & Tested  
> **Core Framework:** Laravel 12 (PHP 8.2+)  
> **Frontend:** Blade Templates, Tailwind CSS, Vite  
> **Test Suite:** 91 passing tests (325 assertions)  

---

## 📌 Executive Summary

The **Hospital Management System** is an end-to-end clinical operations and patient care platform. It unifies clinic administration, nursing triage, doctor consultations, pharmacy dispensing, and patient self-service into an integrated workflow.

The platform enforces role-based access control (RBAC) across **5 primary user roles**, ensuring data isolation, clinical safety, and an auditable patient journey from booking to medicine dispensing.

```
       [ Patient ]
           │
           │ Books Appointment / Walk-in
           ▼
       [ Nurse ] ── (Records Vitals & Triage Approval)
           │
           ▼
       [ Doctor ] ── (Runs Consultation & Issues Prescription)
           │
           ▼
      [ Pharmacy ] ── (Dispenses Medication & Deducts Inventory)
           ▲
           │ Managed & Monitored
       [ Admin ]
```

---

## 👥 Role-Based Portals & Key Features

### 1. 🛡️ Admin Portal (`/admin/*`)
The central control center for clinic administrators to manage staff, clinical resources, and track performance.

* **Staff Onboarding & Management:**
  * **Doctors:** Create, edit profiles, assign specialties, update bio, and reset passwords.
  * **Nurses:** Onboard nurses, assign department credentials, and manage accounts.
  * **Pharmacists:** Provision pharmacy staff credentials and profiles.
  * **Patients Directory:** View registered patient directory, view details, and manage records.
* **Clinic Infrastructure:**
  * **Medical Specialties:** Manage clinical specialties (e.g., Cardiology, Pediatrics, General Medicine) with active/inactive toggles.
  * **Consultation Rooms:** Manage clinic rooms, capacity, and active availability.
  * **Clinic Settings & Rules:**
    * Operating hours, clinic name, emergency hotlines, and clinic announcements banner.
    * Master system toggles (Enable/disable online appointment booking, enable/disable public patient registration).
* **Monitoring & Reports:**
  * Live monitoring of all appointments with real-time nurse triage and doctor consultation status.
  * Appointment status transitions (Pending, Waiting, In-Consultation, Completed, Cancelled).
  * Report generation with CSV data export.
* **Admin Profile:**
  * Profile customization, secure password update, and profile photo avatar management.

---

### 2. 🩺 Nurse Triage Portal (`/nurse/*`)
Acts as the first line of patient care upon clinic arrival.

* **Triage Dashboard:**
  * Real-time list of today's appointments.
  * Patient search by name and queue token number.
* **Vital Signs Recording (`VitalSign`):**
  * Blood Pressure (Systolic / Diastolic)
  * Heart Rate (BPM)
  * Body Temperature (°C / °F)
  * Respiratory Rate
  * Oxygen Saturation (SpO2 %)
  * Height, Weight, and automated BMI calculation
  * Nurse triage notes and clinical observations
* **Queue Triage Approval:**
  * Locks newly booked appointments until nurse check-in.
  * Approves the patient, changing appointment status from `pending` to `waiting` for the doctor.
* **Walk-In Registration:**
  * Directly register walk-in patients on-site without prior online bookings.
  * Issues instant queue tokens and routes directly into the triage queue.

---

### 3. 👨‍⚕️ Doctor Portal (`/doctor/*`)
Enables clinicians to manage daily consultations and review medical records.

* **Consultation Queue & Status Guarding:**
  * Daily scheduled appointments grouped by consultation status.
  * **Triage Safeguard:** Appointments pending nurse check-in are clearly flagged, ensuring vitals are recorded before consultation commences.
  * Displays triage vitals summary directly on the consultation dashboard.
* **Clinical Consultation Session:**
  * Timed consultation sessions (`consultation_started_at`).
  * Structured entry for patient symptoms, clinical examination findings, and diagnosis notes.
* **Digital Prescription Generation:**
  * Prescribe medication items with specific dosage, frequency, duration, and food instructions.
  * Integrates with doctor medicine notes (`DoctorMedicineNote`).
  * Generates consultation and prescription summary reports.
* **Patient History Lookup:**
  * One-click access to the patient's past consultations, diagnoses, and previous prescription history.

---

### 4. 💊 Pharmacist Portal (`/pharmacist/*`)
Handles medication cataloging and prescription fulfillment.

* **Medicine Inventory Management:**
  * Track medications by Brand Name, Generic Name, Category, and Dosage form.
  * Batch tracking, Stock Quantities, Reorder levels, and Expiration dates.
  * Unit pricing and inventory adjustment logs.
* **Prescription Dispensing Pipeline:**
  * Incoming digital prescriptions sent directly from doctor consultations.
  * Verification of dosage and patient details.
  * Dispensing action: marks prescriptions as fulfilled and automatically deducts stock from inventory.
* **Pharmacy Profile:**
  * Pharmacist profile settings and department contact details.

---

### 5. 🧑‍🤝‍🧑 Patient Portal & Public Experience
Accessible to authenticated patients and public clinic visitors.

* **Doctor Directory & Booking:**
  * Search and filter doctors by medical specialty and availability.
  * Interactive booking wizard selecting date, time slot, and reason for visit.
  * Automated queue token allocation.
* **My Appointments:**
  * Real-time tracking of appointment status (Pending Check-in ➔ Waiting ➔ In Consultation ➔ Completed).
  * Self-service appointment cancellation before check-in.
* **Laboratory Services (`LabTestBooking`):**
  * Browse available laboratory tests.
  * Book lab appointments with preferred date/time.
  * View active and completed lab test bookings.
* **Interactive Health & Wellness Guides:**
  * Educational guides covering:
    * Pregnancy & Prenatal Care
    * Dermatology & Skin Health
    * Joint Pain & Orthopedics
    * Cold, Cough & Fever Management
    * Child Feeding & Pediatric Nutrition
    * Depression, Stress & Anxiety Support
* **AI Medical Assistant / Chatbot:**
  * Intelligent interactive chatbot (`/chatbot`) to assist patients with FAQs, department routing, and clinic information.

---

## 🔄 End-to-End Workflow

```mermaid
sequenceDiagram
    autonumber
    actor Patient
    actor Nurse
    actor Doctor
    actor Pharmacist

    Patient->>Doctor: Books Appointment (or Nurse enters Walk-in)
    Note over Patient,Doctor: Appointment status: "Pending Nurse Check-in"
    Nurse->>Patient: Check-in, measure & record Vital Signs
    Nurse->>Doctor: Approves Triage (Status -> "Waiting")
    Doctor->>Patient: Calls token, initiates Consultation
    Doctor->>Doctor: Records clinical diagnosis & issues Prescription
    Doctor-->>Pharmacist: Routes Prescription to Dispensary (Status -> "Completed")
    Pharmacist->>Patient: Verifies stock, dispenses medicine & updates inventory
```

---

## 🗄️ Database Architecture & Key Models

| Model | Table | Description |
|---|---|---|
| `User` | `users` | Unified user table with `role` enum (`admin`, `doctor`, `nurse`, `pharmacist`, `patient`), OAuth provider fields, and avatar storage. |
| `Doctor` | `doctors` | Doctor profile linking to `User`, specialty, bio, qualification, room allocation, and profile photo. |
| `DoctorSchedule` | `doctor_schedules` | Day-of-week consultation schedule, start/end times, and slot limits. |
| `Appointment` | `appointments` | Central visit entity linking patient, doctor, date, time slot, token number, triage status, and walk-in flag. |
| `VitalSign` | `vital_signs` | Triage record containing blood pressure, pulse, temperature, SpO2, height, weight, BMI, and nurse notes. |
| `Consultation` | `consultations` | Doctor consultation record containing diagnosis, clinical observations, and consultation timestamp. |
| `Prescription` | `prescriptions` | Prescription header linked to consultation, doctor, and patient. |
| `PrescriptionItem` | `prescription_items` | Individual line items (medicine, dosage, frequency, duration, usage directions). |
| `Medicine` | `medicines` | Pharmacy inventory catalog tracking drug names, batch, stock level, price, and expiry date. |
| `DoctorMedicineNote` | `doctor_medicine_notes` | Special instructions and notes passed between clinician and pharmacy. |
| `LabTestBooking` | `lab_test_bookings` | Patient laboratory service reservations. |
| `ClinicSetting` | `clinic_settings` | Global clinic configurations, operating parameters, and feature toggles. |
| `Specialty` | `specialties` | Medical disciplines and department catalog. |
| `ClinicRoom` | `clinic_rooms` | Consultation rooms and examination suites. |

---

## 💻 Tech Stack & Dependencies

* **Backend Engine:** Laravel 12.x / PHP 8.2+
* **Database:** MySQL 8.x (with SQLite support for unit testing)
* **Frontend:** Laravel Blade, Tailwind CSS, Vite 6.x, PostCSS
* **Authentication:** Laravel Breeze, Laravel Socialite (OAuth2 for Google/Social logins)
* **FR-03 Password Recovery:** Branded HTML notifications (`CustomResetPasswordNotification`), 60-min token lifetime, rate throttling, strong password enforcement, and log mailer testing
* **Testing:** PHPUnit 11 with 120 automated feature and unit tests (472 assertions)
* **Navigation & Public Portals:** Full 7-destination MediCare24 navigation (Find Doctors, Video Consult, Lab Tests, Surgeries, AI Chat Bot, For Providers, Security & Help) with responsive Alpine.js drawers and active route tracking

---

## 🔐 FR-03: Password Recovery & Security Architecture

The system implements clinical-grade credential recovery conforming to medical software security standards:

```mermaid
flowchart TD
    A["User submits email\n(/forgot-password)"] --> B{"Rate check\n(throttle:6,1)"}
    B -- Exceeded --> C["429 Too Many Requests"]
    B -- Allowed --> D["Normalize Email\n(trim & lowercase)"]
    D --> E["Generate Token\n(expires in 60m)"]
    E --> F["Send CustomResetPasswordNotification\n(Logged in laravel.log locally)"]
    F --> G["User opens Reset Link\n(/reset-password/{token})"]
    G --> H{"Validate New Password\n(min 8, mixedCase, numbers)"}
    H -- Invalid --> I["Return with validation errors"]
    H -- Valid --> J["Update Hash & Invalidate Token"]
    J --> K["Log security audit event & Redirect to /login"]
```

### Key Technical Specifications:
* **Custom Notification (`App\Notifications\CustomResetPasswordNotification`):**
  * Extends standard Laravel reset notification while overriding `toMail()` to render the branded MediCare24 responsive HTML email template.
  * Embeds absolute reset action URL, 60-minute expiration warning, and security advisory.
* **Email Input Normalization:** All reset requests automatically trim whitespace and convert input to lowercase before querying or logging.
* **Clinical Password Strength Enforcement:**
  * Minimum 8 characters
  * Mixed case (both uppercase `[A-Z]` and lowercase `[a-z]`)
  * Numeric digits (`[0-9]`)
  * Interactive client-side Alpine.js strength meter and confirmation match indicator.
* **Rate Limiting & Abuse Prevention:**
  * `throttle:6,1` middleware prevents brute-force email spamming.
  * Token expiration configured to 60 minutes in `config/auth.php`.
* **Local Development & Mail Delivery Options:**
  * **Log Driver (`MAIL_MAILER=log`):** Outgoing password reset emails are recorded synchronously in `storage/logs/laravel.log` for offline developer testing.
  * **Gmail SMTP (`MAIL_MAILER=smtp`):** Real delivery via `smtp.gmail.com:587` with TLS encryption and a 16-character Google App Password.

### Real Email Delivery with Gmail SMTP Setup
1. **Google Account:** Ensure 2-Step Verification is active on the sender Google Account.
2. **App Password:** Generate a 16-character password via `myaccount.google.com/apppasswords`.
3. **Environment Settings in `.env`:**
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=sender@gmail.com
   MAIL_PASSWORD=your16charpassword
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS="sender@gmail.com"
   MAIL_FROM_NAME="MediCare24 - Family Care Medical Center"
   ```
4. **Diagnostic Verification:**
   ```bash
   php artisan auth:test-reset {target-email}
   ```

### FR-03 Troubleshooting & Diagnostics
When diagnosing password reset delivery issues:
1. **Queue Connection (`QUEUE_CONNECTION=sync`):** `CustomResetPasswordNotification` does not implement `ShouldQueue`, ensuring immediate dispatch without needing `php artisan queue:work`.
2. **Mail Driver (`MAIL_MAILER=log`):** In local development, ensure `MAIL_MAILER=log` is set so email contents and reset links write to `storage/logs/laravel.log`.
3. **Clear Cached Configuration:**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```
4. **Artisan Diagnostic Command:**
   Run the dedicated diagnostic command to test token generation and email dispatch for any user:
   ```bash
   php artisan auth:test-reset {email}
   ```
   Example:
   ```bash
   php artisan auth:test-reset doctor@familycare.lk
   ```
   This displays a diagnostic table verifying `APP_URL`, `MAIL_MAILER`, and `QUEUE_CONNECTION`, dispatches the notification, and displays the direct absolute reset URL.

---

## 🧪 Clinical Pathology & Lab Test Bookings Workflow

The laboratory booking subsystem unifies diagnostic workflows across patients, triage nurses, and administrators:

```mermaid
flowchart TD
    A["Patient selects lab test\n(/lab-tests)"] --> B["System creates LabTestBooking\n(Reference: LAB-XXXXXX, Status: Pending/Confirmed)"]
    B --> C["Nurse reviews queue\n(/nurse/lab-bookings)"]
    C --> D["Patient arrives at clinic\nNurse collects specimen"]
    D --> E["Nurse marks 'Sample Collected'\n(Staff notes attached)"]
    E --> F["Pathology analyzer processes specimen"]
    F --> G["Nurse / Staff marks 'Completed'\n(completed_at = now())"]
    G --> H["Patient views results & notes\n(/my-lab-bookings)"]
    C -. Oversight .-> I["Admin Central Monitor\n(/admin/lab-bookings)"]
```

### Key Capabilities:
* **Patient Experience:** Immediate reference generation, multi-category test selection, booking cancellation (prior to sample collection), and real-time status and clinical remarks tracking.
* **Nurse Operations:** Filter tabs (`All`, `Pending`, `Sample Collected`, `Completed`), fast one-click status buttons, and inline specimen collection notes.
* **Admin Management:** KPI summary cards, patient/test search, date and status filters, status overrides, and safe record deletion.

---

## 🧪 Testing & Quality Assurance

The codebase includes an automated test suite covering access control, role authorization, onboarding, triage workflows, and system settings:

```bash
php artisan test
```

### Verified Test Suites:
* `Tests\Feature\NurseTriageFlowTest` — Nurse vitals recording, triage approval, and doctor queue unlocking.
* `Tests\Feature\Auth\RoleAccessControlTest` — Strict route isolation between admin, doctor, nurse, pharmacist, and patient.
* `Tests\Feature\Admin\DoctorOnboardingTest` — Doctor creation, profile assignment, and login redirection.
* `Tests\Feature\Admin\NurseOnboardingTest` — Nurse onboarding and profile management.
* `Tests\Feature\Admin\PharmacistOnboardingTest` — Pharmacist onboarding and inventory management privileges.
* `Tests\Feature\Admin\ClinicSettingsTest` — System toggles, specialty management, and room configurations.
* `Tests\Feature\Admin\PatientManagementTest` — Patient directory browsing and record deletion.
* `Tests\Feature\Admin\LabBookingManagementTest` — Admin search, filtering, status transitions, completed_at timestamps, and deletion.
* `Tests\Feature\Nurse\NurseLabBookingTest` — Nurse lab queue operations, specimen collection transitions, and role authorization.
* `Tests\Feature\Admin\AdminProfileTest` — Admin credential updates, avatar upload, and security validations.
* `Tests\Feature\HealthConcernRoutesTest` — Access to patient health education resources.
* `Tests\Feature\Auth\*` — Authentication, registration, password confirmation, reset, and update.
* `Tests\Feature\Console\TestPasswordResetCommandTest` — Artisan `auth:test-reset` diagnostics for existing and non-existent users.
* `Tests\Unit\CustomResetPasswordNotificationTest` — Branded email generation, absolute URL creation, and HTML/plain-text template rendering.

---

## 🚀 Getting Started

### 1. Prerequisites
* PHP >= 8.2 with PDO, OpenSSL, Mbstring, and cURL extensions
* Composer
* Node.js (v18+) & NPM
* MySQL Database

### 2. Environment Configuration
Copy `.env.example` to `.env` and configure your database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Installation Commands
```bash
# Install PHP packages
composer install

# Install Frontend dependencies
npm install

# Generate application key
php artisan key:generate

# Run database migrations and seeders
php artisan migrate --seed

# Build frontend assets
npm run build
```

### 4. Running the Development Server
```bash
# Run server and Vite concurrently:
npm run dev

# Or run Artisan server independently:
php artisan serve
```
Application will be accessible at: `http://127.0.0.1:8000`
