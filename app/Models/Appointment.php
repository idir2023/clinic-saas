<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'clinic_id', 'patient_id', 'doctor_id', 'user_id',
        'appointment_date', 'appointment_time', 'status',
        'type', 'notes', 'cancellation_reason',
        'reminder_sent', 'checked_in_at', 'completed_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'appointment_time' => 'datetime',
            'reminder_sent' => 'boolean',
            'checked_in_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function reminders()
    {
        return $this->hasMany(AppointmentReminder::class);
    }

    public function scopeByDate($query, $date)
    {
        return $query->where('appointment_date', $date);
    }

    public function scopeByDoctor($query, $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeToday($query)
    {
        return $query->where('appointment_date', now()->today());
    }

    public function scopeUpcoming($query)
    {
        return $query->where('appointment_date', '>=', now()->today())
            ->whereIn('status', ['pending', 'confirmed']);
    }

    public function markAsCheckedIn()
    {
        $this->update(['checked_in_at' => now(), 'status' => 'confirmed']);
    }

    public function markAsCompleted()
    {
        $this->update(['completed_at' => now(), 'status' => 'completed']);
    }

    public function markAsCancelled($reason = null)
    {
        $this->update([
            'cancelled_at' => now(),
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
        ]);
    }

    public function getFormattedTimeAttribute()
    {
        return $this->appointment_time?->format('h:i A');
    }

    public function getFormattedDateAttribute()
    {
        return $this->appointment_date?->format('M d, Y');
    }
}