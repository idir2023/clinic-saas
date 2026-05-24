# ClinicMS - Multi-Clinic Management SaaS Platform

A production-ready multi-clinic SaaS platform built with Laravel, Bootstrap 5, and Tailwind CSS. Manage clinics, patients, doctors, appointments, medical records, and billing from a single dashboard.

## Features

### Core Modules
- **Authentication** - Login, Register, Password Reset, Email Verification, Role-based redirects
- **Clinic Management** - Multi-tenant architecture, working hours, departments, user assignment
- **Patient Management** - CRUD operations, medical history, allergies, file uploads, AJAX search
- **Doctor Management** - Profiles, specialties, schedules, available slots API
- **Appointment System** - Calendar view, AJAX booking, reschedule/cancel, status tracking
- **Medical Records** - Diagnosis, treatment notes, prescriptions, visit history
- **Billing System** - Invoices, payments tracking, PDF generation, paid/unpaid status
- **Dashboards** - Admin, Clinic, Doctor, Patient views with Chart.js analytics

### Role-Based Access Control (RBAC)
| Role | Permissions |
|------|------------|
| Super Admin | Full system access, manage all clinics |
| Clinic Admin | Manage clinic patients, doctors, appointments, billing |
| Doctor | View patients, manage appointments, medical records |
| Receptionist | Manage patients, appointments |
| Nurse | View patients, manage medical records |
| Patient | View own appointments, medical records, invoices |

### Technical Stack
- **Backend:** Laravel 12, MySQL/SQLite, Sanctum (API tokens), Spatie Permissions
- **Frontend:** Bootstrap 5 + Tailwind CSS 4, jQuery, Chart.js, SweetAlert2, DataTables
- **Features:** REST API + Blade hybrid, AJAX CRUD, Real-time status updates, PDF invoices

## Installation Guide

### Prerequisites
- PHP 8.2+
- Composer 2.x
- Node.js 18+ & npm
- MySQL 8.0+ (or SQLite for development)
- Git

### Step 1: Clone & Install Dependencies
```bash
git clone <repository-url> clinic-saas
cd clinic-saas
composer install
npm install
```

### Step 2: Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and configure your database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinic_saas
DB_USERNAME=root
DB_PASSWORD=your_password

# For SQLite (development):
# DB_CONNECTION=sqlite
```

### Step 3: Mail Configuration (Optional)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@email.com
MAIL_PASSWORD=your-app-password
MAIL_FROM_ADDRESS=your@email.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Step 4: Database Setup
```bash
# Create the database (MySQL)
mysql -u root -p -e "CREATE DATABASE clinic_saas"

# Run migrations and seeders
php artisan migrate --seed
```

### Step 5: Storage Link
```bash
php artisan storage:link
```

### Step 6: Build Frontend Assets
```bash
npm run build
```

### Step 7: Serve the Application
```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Default Credentials

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@clinicms.com | password |

After logging in as Super Admin:
1. Create a clinic from the admin dashboard
2. Create doctor accounts (they get automatically assigned to users)
3. Register/Add patients
4. Start booking appointments

## Project Architecture

### Directory Structure
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── ClinicController.php
│   │   ├── PatientController.php
│   │   ├── DoctorController.php
│   │   ├── AppointmentController.php
│   │   └── InvoiceController.php
│   ├── Middleware/
│   │   ├── CheckRole.php
│   │   └── SetCurrentClinic.php
│   └── Requests/
│       ├── StorePatientRequest.php
│       ├── StoreAppointmentRequest.php
│       └── StoreMedicalRecordRequest.php
├── Models/
│   ├── User.php
│   ├── Clinic.php
│   ├── Patient.php
│   ├── Doctor.php
│   ├── Appointment.php
│   ├── MedicalRecord.php
│   ├── Invoice.php
│   ├── InvoiceItem.php
│   ├── Payment.php
│   ├── Department.php
│   ├── WorkingHour.php
│   ├── DoctorSchedule.php
│   └── ClinicSetting.php
├── Providers/
│   └── AppServiceProvider.php
database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 2026_05_23_212000_create_clinics_table.php
│   ├── 2026_05_23_212002_create_patients_table.php
│   ├── 2026_05_23_212003_create_doctors_table.php
│   ├── 2026_05_23_212004_create_appointments_table.php
│   ├── 2026_05_23_212005_create_invoices_table.php
│   └── 2026_05_23_212006_create_clinic_settings_table.php
└── seeders/
    ├── DatabaseSeeder.php
    └── RolePermissionSeeder.php
resources/views/
├── layouts/
│   ├── app.blade.php
│   ├── sidebar.blade.php
│   └── sidebar-admin.blade.php
├── auth/
├── dashboards/
├── clinics/
├── patients/
├── doctors/
├── appointments/
└── billing/
routes/
└── web.php
```

### Database Schema
- **users** - System users with role-based access
- **clinics** - Multi-tenant clinics
- **clinic_user** - User-clinic assignments (pivot)
- **patients** - Patient records (clinic-scoped)
- **doctors** - Doctor profiles (linked to users)
- **appointments** - Appointment bookings
- **medical_records** - Patient visit records
- **invoices** - Billing records
- **invoice_items** - Line items for invoices
- **payments** - Payment transactions
- **departments** - Clinic departments
- **working_hours** - Clinic operating hours
- **doctor_schedules** - Doctor availability schedules
- **clinic_settings** - Key-value settings per clinic

## API Endpoints

### Authentication
- `POST /login` - User login
- `POST /register` - User registration
- `POST /logout` - User logout

### Patients (AJAX)
- `GET /patients` - List patients (DataTable)
- `POST /patients` - Create patient
- `GET /patients/search` - Search patients
- `GET /patients/{id}` - Show patient
- `PUT /patients/{id}` - Update patient
- `DELETE /patients/{id}` - Delete patient

### Appointments
- `GET /appointments` - List appointments
- `POST /appointments` - Create appointment
- `PATCH /appointments/{id}/status` - Update status

### Billing
- `GET /billing` - List invoices
- `POST /billing` - Create invoice
- `POST /billing/{id}/payment` - Record payment
- `GET /billing/{id}/pdf` - Download PDF invoice

## Security Features
- CSRF Protection on all forms
- Role-based middleware for access control
- Input validation on all requests
- File upload validation
- Rate limiting on API routes
- Secure session management
- Password hashing with bcrypt

## Testing
```bash
# Run PHP tests
php artisan test

# Run Laravel Pint for code style
./vendor/bin/pint
```

## License
Proprietary - All rights reserved.
