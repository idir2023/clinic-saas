<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $fillable = [
        'clinic_id', 'patient_id', 'doctor_id', 'appointment_id',
        'diagnosis', 'treatment', 'prescription', 'notes',
        'symptoms', 'vitals', 'record_date',
    ];

    protected function casts(): array
    {
        return ['record_date' => 'date'];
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

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}