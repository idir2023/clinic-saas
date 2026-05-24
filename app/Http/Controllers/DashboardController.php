<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\User;
use App\Models\WaitingList;
use App\Services\AnalyticsService;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $analytics;
    protected $activityLog;

    public function __construct(AnalyticsService $analytics, ActivityLogService $activityLog)
    {
        $this->analytics = $analytics;
        $this->activityLog = $activityLog;
    }

    public function adminDashboard()
    {
        $monthly = Invoice::where('status', 'paid')
            ->whereYear('created_at', now()->year)
            ->get()
            ->groupBy(fn($i) => $i->created_at->month)
            ->map(fn($items) => $items->sum('total'));

        $revenueData = [];
        for ($m = 1; $m <= 12; $m++) {
            $revenueData[] = $monthly[$m] ?? 0;
        }

        $weeklyRevenue = Invoice::where('status', 'paid')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('total');

        $prevMonthRevenue = Invoice::where('status', 'paid')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('total');

        $thisMonthRevenue = Invoice::where('status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');

        $statusCounts = [
            'pending' => Appointment::where('status', 'pending')->count(),
            'confirmed' => Appointment::where('status', 'confirmed')->count(),
            'completed' => Appointment::where('status', 'completed')->count(),
            'cancelled' => Appointment::where('status', 'cancelled')->count(),
        ];

        $weeklyAppointments = Appointment::whereBetween('appointment_date', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $newPatientsThisMonth = Patient::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $prevMonthPatients = Patient::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();

        $patientChange = $prevMonthPatients > 0
            ? round((($newPatientsThisMonth - $prevMonthPatients) / $prevMonthPatients) * 100, 1)
            : 100;

        $prevMonthAppointments = Appointment::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();

        $appointmentChange = $prevMonthAppointments > 0
            ? round(((Appointment::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count() - $prevMonthAppointments) / $prevMonthAppointments) * 100, 1)
            : 100;

        $revenueChange = $prevMonthRevenue > 0
            ? round((($thisMonthRevenue - $prevMonthRevenue) / $prevMonthRevenue) * 100, 1)
            : 100;

        $todayBookingCount = Appointment::whereDate('appointment_date', today())->count();
        $activeDoctors = Doctor::where('is_active', true)->count();
        $waitingListCount = WaitingList::where('status', 'waiting')->count();
        $unpaidCount = Invoice::whereIn('status', ['unpaid', 'partial'])->count();
        $peakHours = $this->analytics->getPeakHours();
        $recentLogs = $this->activityLog->getRecent(10);

        $data = [
            'totalPatients' => Patient::count(),
            'totalDoctors' => Doctor::count(),
            'activeDoctors' => $activeDoctors,
            'totalAppointments' => Appointment::count(),
            'totalRevenue' => Invoice::where('status', 'paid')->sum('total'),
            'monthlyRevenue' => $thisMonthRevenue,
            'todayAppointments' => $todayBookingCount,
            'pendingAppointments' => $statusCounts['pending'],
            'recentAppointments' => Appointment::with(['patient', 'doctor.user'])
                ->latest()->take(6)->get(),
            'revenueData' => $revenueData,
            'doctors' => Doctor::with('user')->withCount('appointments')->latest()->take(5)->get(),
            'statusCounts' => $statusCounts,
            'weeklyRevenue' => $weeklyRevenue,
            'weeklyAppointments' => $weeklyAppointments,
            'newPatientsThisMonth' => $newPatientsThisMonth,
            'patientChange' => $patientChange,
            'appointmentChange' => $appointmentChange,
            'revenueChange' => $revenueChange,
            'unpaidInvoices' => Invoice::where('status', 'unpaid')->count(),
            'totalInvoices' => Invoice::count(),
            'recentUsers' => User::latest()->take(5)->get(),
            'waitingListCount' => $waitingListCount,
            'unpaidCount' => $unpaidCount,
            'peakHours' => $peakHours,
            'recentLogs' => $recentLogs,
            'todayDate' => now()->format('l, F j, Y'),
        ];
        return view('admin.dashboard', $data);
    }

    public function adminReports()
    {
        $data = [
            'totalPatients' => Patient::count(),
            'totalDoctors' => Doctor::count(),
            'totalAppointments' => Appointment::count(),
            'completedAppointments' => Appointment::where('status', 'completed')->count(),
            'cancelledAppointments' => Appointment::where('status', 'cancelled')->count(),
            'totalRevenue' => Invoice::where('status', 'paid')->sum('total'),
            'unpaidInvoices' => Invoice::where('status', 'unpaid')->count(),
            'revenueData' => $this->analytics->getMonthlyRevenue(),
            'appointmentStats' => $this->analytics->getAppointmentStats(),
            'topDoctors' => $this->analytics->getTopDoctors(),
            'peakHours' => $this->analytics->getPeakHours(),
            'patientStats' => $this->analytics->getPatientStats(),
        ];
        return view('admin.reports', $data);
    }

    public function doctorDashboard()
    {
        $doctor = Auth::user()->doctor;
        if (!$doctor) {
            return redirect()->back()->with('error', 'Doctor profile not found.');
        }

        $todayApps = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', today())
            ->with('patient')
            ->orderBy('appointment_time')
            ->get();

        $thisWeekApps = Appointment::where('doctor_id', $doctor->id)
            ->whereBetween('appointment_date', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        $totalAppointmentsAll = Appointment::where('doctor_id', $doctor->id)->count();

        $todayStatusCounts = [
            'pending' => $todayApps->where('status', 'pending')->count(),
            'confirmed' => $todayApps->where('status', 'confirmed')->count(),
            'completed' => $todayApps->where('status', 'completed')->count(),
        ];

        $doctorPatientIds = Appointment::where('doctor_id', $doctor->id)
            ->distinct('patient_id')
            ->pluck('patient_id');

        $recentPatients = Patient::whereIn('id', $doctorPatientIds)
            ->with(['appointments' => function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id)->latest();
            }])
            ->latest()->take(5)->get();

        $cancelledCount = Appointment::where('doctor_id', $doctor->id)
            ->where('status', 'cancelled')->count();

        $waitingCount = WaitingList::where('doctor_id', $doctor->id)
            ->where('status', 'waiting')->count();

        $docStats = $this->analytics->getDoctorStats($doctor->id);

        $data = [
            'doctor' => $doctor,
            'todayAppointments' => $todayApps,
            'todayCount' => $todayApps->count(),
            'todayStatusCounts' => $todayStatusCounts,
            'totalPatients' => Appointment::where('doctor_id', $doctor->id)
                ->distinct('patient_id')->count('patient_id'),
            'pendingAppointments' => Appointment::where('doctor_id', $doctor->id)
                ->where('status', 'pending')->count(),
            'confirmedAppointments' => Appointment::where('doctor_id', $doctor->id)
                ->where('status', 'confirmed')->count(),
            'completedAppointments' => Appointment::where('doctor_id', $doctor->id)
                ->where('status', 'completed')->count(),
            'cancelledCount' => $cancelledCount,
            'upcomingAppointments' => Appointment::where('doctor_id', $doctor->id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->whereDate('appointment_date', '>=', today())
                ->with('patient')->orderBy('appointment_date')->orderBy('appointment_time')->take(5)->get(),
            'thisWeekCount' => $thisWeekApps,
            'totalAppointmentsAll' => $totalAppointmentsAll,
            'recentPatients' => $recentPatients,
            'todayDateFormatted' => now()->format('l, F j, Y'),
            'greeting' => now()->hour < 12 ? 'Morning' : (now()->hour < 17 ? 'Afternoon' : 'Evening'),
            'waitingCount' => $waitingCount,
            'unreadNotifications' => auth()->user()->unreadNotificationsCount(),
            'docStats' => $docStats,
        ];
        return view('doctor.dashboard', $data);
    }

    public function patientDashboard()
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->first();

        $upcomingApps = $patient
            ? Appointment::where('patient_id', $patient->id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->whereDate('appointment_date', '>=', today())
                ->with('doctor.user')->orderBy('appointment_date')->orderBy('appointment_time')->get()
            : collect();

        $pastApps = $patient
            ? Appointment::where('patient_id', $patient->id)
                ->whereIn('status', ['completed', 'cancelled'])
                ->with('doctor.user')->latest('appointment_date')->take(5)->get()
            : collect();

        $invoices = $patient
            ? Invoice::where('patient_id', $patient->id)->latest()->take(5)->get()
            : collect();

        $appointmentsCount = $patient ? Appointment::where('patient_id', $patient->id)->count() : 0;
        $completedCount = $patient ? Appointment::where('patient_id', $patient->id)->where('status', 'completed')->count() : 0;
        $cancelledCount = $patient ? Appointment::where('patient_id', $patient->id)->where('status', 'cancelled')->count() : 0;

        $unpaidInvoices = $patient ? Invoice::where('patient_id', $patient->id)->where('status', 'unpaid')->count() : 0;
        $paidInvoices = $patient ? Invoice::where('patient_id', $patient->id)->where('status', 'paid')->count() : 0;

        $totalBill = $patient ? Invoice::where('patient_id', $patient->id)->sum('total') : 0;
        $totalPaid = $patient ? Invoice::where('patient_id', $patient->id)->where('status', 'paid')->sum('total') : 0;

        $nextAppointment = $upcomingApps->first();

        $waitingListCount = $patient
            ? WaitingList::where('patient_id', $patient->id)->where('status', 'waiting')->count()
            : 0;

        $data = [
            'user' => $user,
            'patient' => $patient,
            'upcomingAppointments' => $upcomingApps,
            'pastAppointments' => $pastApps,
            'invoices' => $invoices,
            'appointmentsCount' => $appointmentsCount,
            'completedCount' => $completedCount,
            'unpaidInvoices' => $unpaidInvoices,
            'paidInvoices' => $paidInvoices,
            'totalBill' => $totalBill,
            'totalPaid' => $totalPaid,
            'nextAppointment' => $nextAppointment,
            'prescriptionsCount' => $patient ? $patient->medicalRecords()->whereNotNull('prescription')->count() : 0,
            'medicalRecordsCount' => $patient ? $patient->medicalRecords()->count() : 0,
            'waitingListCount' => $waitingListCount,
            'unreadNotifications' => $user->unreadNotificationsCount(),
        ];
        return view('patient.dashboard', $data);
    }
}
