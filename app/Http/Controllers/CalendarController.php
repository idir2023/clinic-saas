<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function getAppointments(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date',
        ]);

        $query = Appointment::with(['patient', 'doctor.user'])
            ->whereBetween('appointment_date', [$request->start, $request->end]);

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        if ($request->filled('status')) {
            $query->whereIn('status', (array) $request->status);
        }

        if (auth()->user()->hasRole('Doctor')) {
            $doctor = auth()->user()->doctor;
            if ($doctor) {
                $query->where('doctor_id', $doctor->id);
            }
        }

        if (auth()->user()->hasRole('Patient')) {
            $patient = \App\Models\Patient::where('user_id', auth()->id())->first();
            if ($patient) {
                $query->where('patient_id', $patient->id);
            }
        }

        $statusColors = [
            'pending' => '#f59e0b',
            'confirmed' => '#6366f1',
            'completed' => '#10b981',
            'cancelled' => '#ef4444',
        ];

        $events = $query->get()->map(function ($apt) use ($statusColors) {
            $startDateTime = Carbon::parse($apt->appointment_date->format('Y-m-d') . ' ' . $apt->appointment_time->format('H:i:s'));

            return [
                'id' => $apt->id,
                'title' => $apt->patient->first_name . ' ' . $apt->patient->last_name . ' - ' . ($apt->doctor->user->name ?? 'N/A'),
                'start' => $startDateTime->format('Y-m-d\TH:i:s'),
                'end' => $startDateTime->copy()->addMinutes(30)->format('Y-m-d\TH:i:s'),
                'backgroundColor' => $statusColors[$apt->status] ?? '#6366f1',
                'borderColor' => $statusColors[$apt->status] ?? '#6366f1',
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'status' => $apt->status,
                    'patient_name' => $apt->patient->first_name . ' ' . $apt->patient->last_name,
                    'doctor_name' => $apt->doctor->user->name ?? 'N/A',
                    'type' => $apt->type,
                    'notes' => $apt->notes,
                    'appointment_id' => $apt->id,
                ],
            ];
        });

        return response()->json($events);
    }

    public function updateAppointment(Request $request, Appointment $appointment)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date',
        ]);

        $newDate = Carbon::parse($request->start)->format('Y-m-d');
        $newTime = Carbon::parse($request->start)->format('H:i:s');

        $conflict = Appointment::where('doctor_id', $appointment->doctor_id)
            ->where('appointment_date', $newDate)
            ->where('appointment_time', $newTime)
            ->where('id', '!=', $appointment->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($conflict) {
            return response()->json([
                'success' => false,
                'message' => 'This time slot is already booked.',
            ], 409);
        }

        $appointment->update([
            'appointment_date' => $newDate,
            'appointment_time' => $newTime,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Appointment rescheduled successfully.',
        ]);
    }

    public function getDoctors()
    {
        $doctors = Doctor::with('user')
            ->where('is_active', true)
            ->get()
            ->map(function ($d) {
                return [
                    'id' => $d->id,
                    'name' => $d->user->name,
                    'specialty' => $d->specialty,
                ];
            });

        return response()->json($doctors);
    }
}
