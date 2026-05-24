<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'user_id', 'clinic_id', 'specialty', 'license_number',
        'qualification', 'experience_years', 'fee', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'fee' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function schedules()
    {
        return $this->hasMany(DoctorSchedule::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function breaks()
    {
        return $this->hasMany(DoctorBreak::class);
    }

    public function holidays()
    {
        return $this->hasMany(DoctorHoliday::class);
    }

    public function waitingListEntries()
    {
        return $this->hasMany(WaitingList::class);
    }

    public function reminders()
    {
        return $this->hasMany(AppointmentReminder::class)->through('appointments');
    }

    public function getUpcomingAppointmentsCountAttribute()
    {
        return $this->appointments()->where('appointment_date', '>=', now()->today())->count();
    }

    public function isAvailableOn($date, $time)
    {
        $dayName = strtolower($date->format('l'));

        $schedule = $this->schedules()
            ->where('day_of_week', $dayName)
            ->where('is_active', true)
            ->first();

        if (!$schedule) {
            return false;
        }

        if ($time < $schedule->start_time || $time >= $schedule->end_time) {
            return false;
        }

        $onBreak = $this->breaks()
            ->where('day_of_week', $dayName)
            ->where('is_active', true)
            ->where('start_time', '<=', $time)
            ->where('end_time', '>', $time)
            ->exists();

        if ($onBreak) {
            return false;
        }

        $onHoliday = $this->holidays()
            ->where('holiday_date', $date->format('Y-m-d'))
            ->where('is_active', true)
            ->exists();

        if ($onHoliday) {
            return false;
        }

        $existingCount = $this->appointments()
            ->where('appointment_date', $date->format('Y-m-d'))
            ->where('appointment_time', $time->format('H:i:s'))
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        if ($existingCount >= ($schedule->max_patients_per_slot ?? 1)) {
            return false;
        }

        return true;
    }

    public function getAvailableTimeSlots($date)
    {
        $slots = [];
        $dayName = strtolower($date->format('l'));

        $schedule = $this->schedules()
            ->where('day_of_week', $dayName)
            ->where('is_active', true)
            ->first();

        if (!$schedule) {
            return $slots;
        }

        $duration = $schedule->slot_duration ?? 30;
        $start = \Carbon\Carbon::parse($schedule->start_time);
        $end = \Carbon\Carbon::parse($schedule->end_time);

        $breaks = $this->breaks()
            ->where('day_of_week', $dayName)
            ->where('is_active', true)
            ->get();

        $holidays = $this->holidays()
            ->where('holiday_date', $date->format('Y-m-d'))
            ->where('is_active', true)
            ->exists();

        if ($holidays) {
            return $slots;
        }

        $bookedSlots = $this->appointments()
            ->where('appointment_date', $date->format('Y-m-d'))
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('appointment_time')
            ->map(fn($t) => \Carbon\Carbon::parse($t)->format('H:i'))
            ->toArray();

        while ($start < $end) {
            $slotTime = $start->format('H:i');

            $isOnBreak = $breaks->contains(function ($break) use ($start) {
                $breakStart = \Carbon\Carbon::parse($break->start_time);
                $breakEnd = \Carbon\Carbon::parse($break->end_time);
                return $start >= $breakStart && $start < $breakEnd;
            });

            $isBooked = in_array($slotTime, $bookedSlots);

            $slots[] = [
                'time' => $slotTime,
                'display' => $start->format('h:i A'),
                'available' => !$isOnBreak && !$isBooked,
                'is_break' => $isOnBreak,
                'is_booked' => $isBooked,
            ];

            $start->addMinutes($duration);
        }

        return $slots;
    }
}