<?php
namespace App\Services;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function getDashboardStats(): array
    {
        return [
            'total_patients' => Patient::count(),
            'total_doctors' => Doctor::count(),
            'total_appointments' => Appointment::count(),
            'total_revenue' => Invoice::where('status', 'paid')->sum('total'),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'completed_today' => Appointment::whereDate('appointment_date', today())
                ->where('status', 'completed')->count(),
        ];
    }

    public function getMonthlyRevenue(int $months = 6): array
    {
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();

            $revenue = Invoice::where('status', 'paid')
                ->whereBetween('paid_at', [$monthStart, $monthEnd])
                ->sum('total');

            $data[] = [
                'month' => $date->format('M Y'),
                'revenue' => (float) $revenue,
            ];
        }
        return $data;
    }

    public function getAppointmentStats(): array
    {
        $total = Appointment::count() ?: 1;
        return [
            'pending' => Appointment::where('status', 'pending')->count(),
            'confirmed' => Appointment::where('status', 'confirmed')->count(),
            'completed' => Appointment::where('status', 'completed')->count(),
            'cancelled' => Appointment::where('status', 'cancelled')->count(),
            'pending_percent' => round((Appointment::where('status', 'pending')->count() / $total) * 100),
            'confirmed_percent' => round((Appointment::where('status', 'confirmed')->count() / $total) * 100),
            'completed_percent' => round((Appointment::where('status', 'completed')->count() / $total) * 100),
            'cancelled_percent' => round((Appointment::where('status', 'cancelled')->count() / $total) * 100),
        ];
    }

    public function getPeakHours(): array
    {
        $hours = Appointment::select(
            DB::raw("strftime('%H', appointment_time) as hour"),
            DB::raw('COUNT(*) as count')
        )
            ->whereIn('status', ['completed', 'confirmed'])
            ->groupBy(DB::raw("strftime('%H', appointment_time)"))
            ->orderBy('count', 'desc')
            ->limit(8)
            ->get()
            ->map(function ($item) {
                $hour = (int) $item->hour;
                return [
                    'hour' => $hour . ':00 - ' . ($hour + 1) . ':00',
                    'count' => (int) $item->count,
                ];
            });

        return $hours->toArray();
    }

    public function getTopDoctors(int $limit = 5): array
    {
        return Doctor::with('user')
            ->withCount(['appointments' => function ($q) {
                $q->whereIn('status', ['completed', 'confirmed']);
            }])
            ->orderBy('appointments_count', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($doctor) {
                return [
                    'id' => $doctor->id,
                    'name' => $doctor->user->name,
                    'specialty' => $doctor->specialty,
                    'appointments_count' => $doctor->appointments_count,
                    'completed_count' => $doctor->appointments()
                        ->where('status', 'completed')->count(),
                ];
            })
            ->toArray();
    }

    public function getWeeklyAppointments(): array
    {
        $data = [];
        $start = now()->startOfWeek();

        for ($i = 0; $i < 7; $i++) {
            $date = $start->copy()->addDays($i);
            $data[] = [
                'day' => $date->format('D'),
                'date' => $date->format('Y-m-d'),
                'count' => Appointment::whereDate('appointment_date', $date)->count(),
                'completed' => Appointment::whereDate('appointment_date', $date)
                    ->where('status', 'completed')->count(),
            ];
        }
        return $data;
    }

    public function getMonthlyAppointments(int $months = 6): array
    {
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();

            $data[] = [
                'month' => $date->format('M Y'),
                'count' => Appointment::whereBetween('appointment_date', [$monthStart, $monthEnd])->count(),
                'completed' => Appointment::whereBetween('appointment_date', [$monthStart, $monthEnd])
                    ->where('status', 'completed')->count(),
            ];
        }
        return $data;
    }

    public function getPatientStats(): array
    {
        return [
            'total' => Patient::count(),
            'new_this_month' => Patient::whereMonth('created_at', now()->month)->count(),
            'active' => Patient::where('is_active', true)->count(),
            'with_appointments' => Patient::has('appointments')->count(),
            'gender_distribution' => [
                'male' => Patient::where('gender', 'male')->count(),
                'female' => Patient::where('gender', 'female')->count(),
                'other' => Patient::where('gender', 'other')->count(),
            ],
        ];
    }

    public function getRevenueStats(): array
    {
        $totalInvoiced = Invoice::sum('total');
        $totalPaid = Invoice::where('status', 'paid')->sum('total');
        $totalUnpaid = Invoice::whereIn('status', ['unpaid', 'partial'])->sum(DB::raw('total - paid_amount'));

        return [
            'total_invoiced' => (float) $totalInvoiced,
            'total_paid' => (float) $totalPaid,
            'total_unpaid' => (float) $totalUnpaid,
            'collection_rate' => $totalInvoiced > 0 ? round(($totalPaid / $totalInvoiced) * 100) : 0,
            'monthly' => $this->getMonthlyRevenue(),
        ];
    }

    public function getDoctorStats($doctorId): array
    {
        $totalAppointments = Appointment::where('doctor_id', $doctorId)->count();
        $completed = Appointment::where('doctor_id', $doctorId)->where('status', 'completed')->count();
        $cancelled = Appointment::where('doctor_id', $doctorId)->where('status', 'cancelled')->count();

        return [
            'total' => $totalAppointments,
            'completed' => $completed,
            'cancelled' => $cancelled,
            'pending' => Appointment::where('doctor_id', $doctorId)->where('status', 'pending')->count(),
            'completion_rate' => $totalAppointments > 0 ? round(($completed / $totalAppointments) * 100) : 0,
            'unique_patients' => Appointment::where('doctor_id', $doctorId)
                ->distinct('patient_id')->count('patient_id'),
            'this_week' => Appointment::where('doctor_id', $doctorId)
                ->whereBetween('appointment_date', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'today' => Appointment::where('doctor_id', $doctorId)
                ->whereDate('appointment_date', today())->count(),
        ];
    }
}
