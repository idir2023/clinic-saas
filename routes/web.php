<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WaitingListController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\ActivityLogController;

// Public routes (no middleware)
Route::get('/', function () {
    $doctors = \App\Models\Doctor::with('user')->where('is_active', true)->get();
    $stats = [
        'doctors' => \App\Models\Doctor::count(),
        'patients' => \App\Models\Patient::count(),
        'appointments' => \App\Models\Appointment::count(),
    ];
    return view('welcome', compact('doctors', 'stats'));
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Shared routes (any authenticated user)
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])->name('unread-count');
        Route::get('/recent', [NotificationController::class, 'getRecent'])->name('recent');
        Route::post('/{notification}/read', [NotificationController::class, 'markAsRead'])->name('mark-read');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::get('/{notification}', [NotificationController::class, 'show'])->name('show');
        Route::delete('/{notification}', [NotificationController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::get('/unread-count', [MessageController::class, 'getUnreadCount'])->name('unread-count');
        Route::get('/contacts', [MessageController::class, 'getContacts'])->name('contacts');
        Route::get('/{otherUser}', [MessageController::class, 'conversation'])->name('conversation');
        Route::get('/{otherUser}/data', [MessageController::class, 'getConversation'])->name('conversation-data');
        Route::post('/send', [MessageController::class, 'send'])->name('send');
    });

    Route::prefix('calendar')->name('calendar.')->group(function () {
        Route::get('/appointments', [CalendarController::class, 'getAppointments'])->name('appointments');
        Route::patch('/appointments/{appointment}', [CalendarController::class, 'updateAppointment'])->name('appointments.update');
        Route::get('/doctors', [CalendarController::class, 'getDoctors'])->name('doctors');
    });

    Route::prefix('search')->name('search.')->group(function () {
        Route::get('/', [SearchController::class, 'searchPage'])->name('index');
        Route::get('/query', [SearchController::class, 'globalSearch'])->name('query');
        Route::get('/quick', [SearchController::class, 'quickSearch'])->name('quick');
    });

    // ========== ADMIN ROUTES ==========
    Route::middleware(['role:Admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
        Route::get('/reports', [DashboardController::class, 'adminReports'])->name('reports');
        Route::match(['GET', 'PUT'], '/settings', function () {
            if (request()->isMethod('PUT')) {
                return redirect()->route('admin.settings')->with('success', 'Settings updated successfully.');
            }
            return view('admin.settings');
        })->name('settings');

        // Analytics
        Route::get('/analytics', [AnalyticsController::class, 'dashboard'])->name('analytics');
        Route::get('/analytics/dashboard-stats', [AnalyticsController::class, 'getDashboardStats'])->name('analytics.dashboard-stats');
        Route::get('/analytics/revenue', [AnalyticsController::class, 'getRevenueData'])->name('analytics.revenue');
        Route::get('/analytics/appointments', [AnalyticsController::class, 'getAppointmentStats'])->name('analytics.appointments');
        Route::get('/analytics/top-doctors', [AnalyticsController::class, 'getTopDoctors'])->name('analytics.top-doctors');
        Route::get('/analytics/peak-hours', [AnalyticsController::class, 'getPeakHours'])->name('analytics.peak-hours');
        Route::get('/analytics/weekly', [AnalyticsController::class, 'getWeeklyData'])->name('analytics.weekly');

        // Activity Logs
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs');

        // Waiting List
        Route::get('/waiting-list', [WaitingListController::class, 'index'])->name('waiting-list');
        Route::post('/waiting-list/{waitingList}/notify', [WaitingListController::class, 'notify'])->name('waiting-list.notify');
        Route::delete('/waiting-list/{waitingList}', [WaitingListController::class, 'destroy'])->name('waiting-list.destroy');

        // Doctors management
        Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
        Route::get('/doctors/create', [DoctorController::class, 'create'])->name('doctors.create');
        Route::post('/doctors', [DoctorController::class, 'store'])->name('doctors.store');
        Route::get('/doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');
        Route::get('/doctors/{doctor}/edit', [DoctorController::class, 'edit'])->name('doctors.edit');
        Route::put('/doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update');
        Route::delete('/doctors/{doctor}', [DoctorController::class, 'destroy'])->name('doctors.destroy');
        Route::patch('/doctors/{doctor}/toggle-status', [DoctorController::class, 'toggleStatus'])->name('doctors.toggle-status');

        // Patients management
        Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
        Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
        Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
        Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
        Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');
        Route::get('/patients/{patient}/timeline', [PatientController::class, 'timeline'])->name('patients.timeline');
        Route::get('/patients/{patient}/pdf', [PDFController::class, 'medicalReport'])->name('patients.pdf');

        // Appointments
        Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
        Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
        Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status');
        Route::get('/appointments/{appointment}/pdf', [PDFController::class, 'appointmentSummary'])->name('appointments.pdf');

        // Billing
        Route::get('/billing', [InvoiceController::class, 'index'])->name('billing.index');
        Route::get('/billing/create', [InvoiceController::class, 'create'])->name('billing.create');
        Route::post('/billing', [InvoiceController::class, 'store'])->name('billing.store');
        Route::get('/billing/{invoice}', [InvoiceController::class, 'show'])->name('billing.show');
        Route::delete('/billing/{invoice}', [InvoiceController::class, 'destroy'])->name('billing.destroy');
        Route::post('/billing/{invoice}/payment', [InvoiceController::class, 'recordPayment'])->name('billing.payment');
        Route::get('/billing/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('billing.pdf');
    });

    // ========== DOCTOR ROUTES ==========
    Route::middleware(['role:Doctor'])->prefix('doctor')->name('doctor.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'doctorDashboard'])->name('dashboard');

        // Appointments
        Route::get('/appointments', [AppointmentController::class, 'doctorIndex'])->name('appointments');
        Route::get('/appointments/{appointment}', [AppointmentController::class, 'doctorShow'])->name('appointments.show');
        Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'doctorUpdateStatus'])->name('appointments.status');
        Route::post('/appointments/{appointment}/check-in', [AppointmentController::class, 'doctorCheckIn'])->name('appointments.checkin');
        Route::get('/appointments/{appointment}/pdf', [PDFController::class, 'appointmentSummary'])->name('appointments.pdf');

        // Medical Records
        Route::post('/patients/{patient}/medical-records', [PatientController::class, 'storeMedicalRecord'])->name('medical-records.store');
        Route::get('/patients/{patient}/timeline', [PatientController::class, 'doctorTimeline'])->name('patients.timeline');

        // Patients
        Route::get('/patients', [PatientController::class, 'doctorPatients'])->name('patients');
        Route::get('/patients/{patient}', [PatientController::class, 'doctorShow'])->name('patients.show');

        // Schedule
        Route::get('/schedule', [DoctorController::class, 'schedule'])->name('schedule');
        Route::put('/schedule', [DoctorController::class, 'updateSchedule'])->name('schedule.update');
        Route::get('/schedule-data', [DoctorController::class, 'getScheduleData'])->name('schedule.data');

        // Profile
        Route::get('/profile', [DoctorController::class, 'profile'])->name('profile');
        Route::put('/profile', [DoctorController::class, 'updateProfile'])->name('profile.update');

        // Waiting List (doctor's own)
        Route::get('/waiting-list', [WaitingListController::class, 'index'])->name('waiting-list');
        Route::post('/waiting-list/{waitingList}/notify', [WaitingListController::class, 'markNotified'])->name('waiting-list.notify');
    });

    // ========== PATIENT ROUTES ==========
    Route::middleware(['role:Patient'])->prefix('patient')->name('patient.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'patientDashboard'])->name('dashboard');

        // Appointments
        Route::get('/appointments', [AppointmentController::class, 'patientIndex'])->name('appointments');
        Route::get('/appointments/create', [AppointmentController::class, 'patientCreate'])->name('appointments.create');
        Route::post('/appointments', [AppointmentController::class, 'patientStore'])->name('appointments.store');
        Route::get('/appointments/{appointment}', [AppointmentController::class, 'patientShow'])->name('appointments.show');
        Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'patientCancel'])->name('appointments.cancel');
        Route::get('/doctors-by-specialty', [AppointmentController::class, 'getDoctorsBySpecialty'])->name('doctors.by-specialty');
        Route::get('/time-slots', [AppointmentController::class, 'getTimeSlots'])->name('time-slots');
        Route::get('/appointments/{appointment}/pdf', [PDFController::class, 'appointmentSummary'])->name('appointments.pdf');

        // Medical Records
        Route::get('/medical-records', [PatientController::class, 'patientRecords'])->name('medical-records');

        // Prescriptions
        Route::get('/prescriptions', [PatientController::class, 'patientPrescriptions'])->name('prescriptions');
        Route::get('/prescriptions/{record}/pdf', [PDFController::class, 'prescription'])->name('prescriptions.pdf');

        // Billing
        Route::get('/billing', [InvoiceController::class, 'patientInvoices'])->name('billing');
        Route::get('/billing/{invoice}', [InvoiceController::class, 'patientShow'])->name('billing.show');
        Route::get('/billing/{invoice}/pdf', [PDFController::class, 'patientInvoice'])->name('billing.pdf');

        // Medical Timeline
        Route::get('/timeline', [PatientController::class, 'patientTimeline'])->name('timeline');
        Route::get('/timeline/pdf', [PDFController::class, 'medicalReport'])->name('timeline.pdf');

        // Profile
        Route::get('/profile', [PatientController::class, 'patientProfile'])->name('profile');
        Route::put('/profile', [PatientController::class, 'updateProfile'])->name('profile.update');

        // Waiting List
        Route::post('/waiting-list', [WaitingListController::class, 'store'])->name('waiting-list.store');
    });
});
