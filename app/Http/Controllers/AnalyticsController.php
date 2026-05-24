<?php
namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    protected $analytics;

    public function __construct(AnalyticsService $analytics)
    {
        $this->analytics = $analytics;
    }

    public function dashboard()
    {
        $stats = $this->analytics->getDashboardStats();
        $appointmentStats = $this->analytics->getAppointmentStats();
        $topDoctors = $this->analytics->getTopDoctors();
        $revenueStats = $this->analytics->getRevenueStats();
        $patientStats = $this->analytics->getPatientStats();
        $weeklyAppointments = $this->analytics->getWeeklyAppointments();
        $monthlyAppointments = $this->analytics->getMonthlyAppointments();
        $peakHours = $this->analytics->getPeakHours();

        return view('admin.analytics', compact(
            'stats', 'appointmentStats', 'topDoctors', 'revenueStats',
            'patientStats', 'weeklyAppointments', 'monthlyAppointments', 'peakHours'
        ));
    }

    public function getDashboardStats()
    {
        return response()->json($this->analytics->getDashboardStats());
    }

    public function getRevenueData()
    {
        return response()->json([
            'monthly' => $this->analytics->getMonthlyRevenue(),
        ]);
    }

    public function getAppointmentStats()
    {
        return response()->json($this->analytics->getAppointmentStats());
    }

    public function getTopDoctors()
    {
        return response()->json($this->analytics->getTopDoctors());
    }

    public function getPeakHours()
    {
        return response()->json($this->analytics->getPeakHours());
    }

    public function getWeeklyData()
    {
        return response()->json($this->analytics->getWeeklyAppointments());
    }
}
