<?php
namespace App\Services;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\WaitingList;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AvailabilityEngine
{
    public function isSlotAvailable(Doctor $doctor, Carbon $date, Carbon $time): bool
    {
        return $doctor->isAvailableOn($date, $time);
    }

    public function getAvailableSlots(Doctor $doctor, Carbon $date): array
    {
        return $doctor->getAvailableTimeSlots($date);
    }

    public function getAvailableDoctors($specialty = null, Carbon $date = null): Collection
    {
        $date = $date ?? now();
        $query = Doctor::where('is_active', true);

        if ($specialty) {
            $query->where('specialty', $specialty);
        }

        return $query->with(['schedules' => function ($q) use ($date) {
            $q->where('day_of_week', strtolower($date->format('l')))
              ->where('is_active', true);
        }])->get()->filter(function ($doctor) use ($date) {
            return $doctor->schedules->isNotEmpty() && !$this->isOnHoliday($doctor, $date);
        });
    }

    public function isOnHoliday(Doctor $doctor, Carbon $date): bool
    {
        return $doctor->holidays()
            ->where('holiday_date', $date->format('Y-m-d'))
            ->where('is_active', true)
            ->exists();
    }

    public function addToWaitingList($patientId, $doctorId, $preferredDate, $preferredTime = null, $notes = null): WaitingList
    {
        return WaitingList::firstOrCreate([
            'patient_id' => $patientId,
            'doctor_id' => $doctorId,
            'preferred_date' => $preferredDate,
            'status' => 'waiting',
        ], [
            'preferred_time' => $preferredTime,
            'notes' => $notes,
        ]);
    }

    public function notifyWaitingList(Doctor $doctor, Carbon $date): Collection
    {
        $waitingEntries = WaitingList::byDoctor($doctor->id)
            ->byDate($date->format('Y-m-d'))
            ->waiting()
            ->get();

        $notified = collect();

        foreach ($waitingEntries as $entry) {
            $slots = $this->getAvailableSlots($doctor, $date);
            $availableSlots = collect($slots)->where('available', true);

            if ($availableSlots->isNotEmpty()) {
                $notificationService = app(NotificationService::class);
                $notificationService->sendToUser(
                    $entry->patient->user,
                    'appointment_slot_available',
                    'Appointment Slot Available',
                    "A slot with Dr. {$doctor->user->name} on {$date->format('M d, Y')} has opened up. Book now!",
                    'fas fa-calendar-check',
                    '#10b981',
                    route('patient.appointments.create')
                );
                $notified->push($entry);
            }
        }

        return $notified;
    }

    public function preventDoubleBooking(Doctor $doctor, Carbon $date, Carbon $time): bool
    {
        $existing = Appointment::where('doctor_id', $doctor->id)
            ->where('appointment_date', $date->format('Y-m-d'))
            ->where('appointment_time', $time->format('H:i:s'))
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        return !$existing;
    }
}
