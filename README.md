# 🏥 Hospital Management & Clinical Consultation System

A comprehensive clinic management platform built with **Laravel 12**, **Tailwind CSS**, and **MySQL**. The system connects hospital administration, triage nurses, consulting doctors, pharmacists, and patients into a real-time, audited clinical workflow.

For the in-depth architectural and operational manual, please review [SYSTEM_DOCUMENTATION.md](SYSTEM_DOCUMENTATION.md).

---

## 🌟 Key Highlights

- **5 Distinct User Portals**:
  - 🛡️ **Admin Portal**: Staff provisioning (Doctors, Nurses, Pharmacists), Clinic Settings, Specialties, Rooms, live appointment tracking, Lab Test Bookings management, and CSV reports.
  - 🩺 **Nurse Triage Portal**: Patient check-in, walk-in registration, vital signs capture (BP, Pulse, Temp, SpO2, BMI), consultation approval, and Lab specimen collection station.
  - 👨‍⚕️ **Doctor Portal**: Triage-guarded queue, live consultation manager, diagnosis logs, digital prescriptions, and historical records.
  - 💊 **Pharmacist Portal**: Drug catalog & inventory tracking, batch expiry management, and direct digital prescription dispensing.
  - 🧑‍🤝‍🧑 **Patient Portal**: Doctor search, automated token generation, lab test booking, interactive health guides, and AI assistant chatbot.

- **Strict Role-Based Access Control (RBAC)**: Custom role middleware enforcing granular boundary isolation between all 5 roles.
- **Automated Test Coverage**: 91 passing tests (325 assertions) validating triage workflows, onboarding, and security rules.

---

## 🛠️ Tech Stack

- **Backend**: PHP 8.2+, Laravel 12, Eloquent ORM
- **Frontend**: Laravel Blade, Tailwind CSS, Vite 6
- **Database**: MySQL 8.x
- **Auth**: Laravel Breeze & Laravel Socialite
- **Testing**: PHPUnit 11

---

## 🚀 Quick Setup

```bash
# 1. Install dependencies
composer install
npm install

# 2. Environment Setup
cp .env.example .env
php artisan key:generate

# 3. Configure your DB in .env then run migrations
php artisan migrate --seed

# 4. Build frontend assets
npm run build

# 5. Start the server
php artisan serve
```

Run test suite:
```bash
php artisan test
```

---

## 📧 Password Recovery & Local Mail Testing (FR-03)

The application implements branded password recovery (**FR-03**) for MediCare24 / Family Care Medical Center.

### Local Mail Setup (`MAIL_MAILER=log`)
By default in local development, emails are written directly to application logs instead of sending through an external SMTP server:
```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@familycare.lk"
MAIL_FROM_NAME="MediCare24 - Family Care Medical Center"
```

### Retrieving Reset Links Locally
1. Navigate to `/forgot-password` (or click **"Forgot password?"** on the login page).
2. Enter your account email address and click **"Send Reset Link"**.
3. Open `storage/logs/laravel.log` to inspect the generated email payload:
   ```bash
   # On Windows PowerShell:
   Get-Content storage/logs/laravel.log -Tail 50
   ```
4. Copy the password reset URL (e.g. `http://127.0.0.1:8000/reset-password/{token}?email=...`) into your browser.
5. Enter a new strong password (minimum 8 characters, uppercase and lowercase letters, and at least one number).
6. Submit the form to reset your credentials and redirect to `/login`.

### Real Email Delivery with Gmail SMTP
To deliver actual password reset emails to real user inboxes using Gmail SMTP:
1. **Enable 2-Step Verification**:
   Navigate to [Google Account Security](https://myaccount.google.com/security) and ensure 2-Step Verification is turned on.
2. **Generate a 16-character App Password**:
   Go to [Google App Passwords](https://myaccount.google.com/apppasswords), enter `MediCare24`, and generate a 16-character password (e.g. `abcd efgh ijkl mnop`).
3. **Configure your local `.env`**:
   ```env
   MAIL_MAILER=smtp
   MAIL_SCHEME=null
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=your-account@gmail.com
   MAIL_PASSWORD=abcdefghijklmnop
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS="your-account@gmail.com"
   MAIL_FROM_NAME="MediCare24 - Family Care Medical Center"
   ```
   *(Note: Remove spaces from the 16-character App Password)*
4. **Clear Configuration Cache & Test**:
   ```bash
   php artisan config:clear
   php artisan auth:test-reset your-account@gmail.com
   ```

### Troubleshooting & Diagnostics for FR-03
If password reset emails are not appearing in `storage/logs/laravel.log`:
1. **Verify Environment Settings**:
   Ensure `.env` contains:
   ```env
   QUEUE_CONNECTION=sync
   MAIL_MAILER=log
   ```
   If `QUEUE_CONNECTION=database` was active, notifications might be pending in the `jobs` table instead of dispatching immediately.
2. **Clear Configuration Cache**:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```
3. **Run Developer Diagnostic Command**:
   Use the built-in diagnostic tool to test email dispatch and generate a reset link directly in your terminal:
   ```bash
   php artisan auth:test-reset doctor@familycare.lk
   ```
   This command inspects mail/queue configurations, validates user existence, triggers `sendPasswordResetNotification()`, and displays the exact reset link in the console.

---

## 🧪 Lab Test Bookings Management Workflow

The system provides an audited, end-to-end clinical pathology workflow:

1. **Patient Booking (`/lab-tests` & `/my-lab-bookings`)**:
   - Patients explore clinical tests (Hematology, Biochemistry, Urinalysis, Renal), pick preferred dates, and generate an immediate reference code (e.g. `LAB-DEMO-001`).
   - Patients view real-time status badges (`Pending`, `Confirmed`, `Sample Collected`, `Completed`, `Cancelled`) and clinical staff notes once processed.
2. **Nurse Specimen Collection & Triage (`/nurse/lab-bookings`)**:
   - Triage nurses monitor the daily collection queue with status filter tabs (`All`, `Pending`, `Sample Collected`, `Completed`) and search.
   - Quick one-click status transitions to `Sample Collected` when specimens are drawn, and to `Completed` when laboratory analysis concludes.
   - Clinical remarks and collection notes can be attached to any booking.
3. **Admin Monitoring & Oversight (`/admin/lab-bookings`)**:
   - Administrative oversight with high-level KPI cards (Total, Pending, Sample Collected, Completed).
   - Search across patients and tests, date filtering, status overrides, and record archiving.

---

---

## 📄 Documentation

See [SYSTEM_DOCUMENTATION.md](SYSTEM_DOCUMENTATION.md) for full details on database schemas, workflows, route listings, and architecture diagrams.
