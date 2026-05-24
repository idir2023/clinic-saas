<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorSchedule extends Model
{
    protected $fillable = ['doctor_id', 'clinic_id', 'day_of_week', 'start_time', 'end_time', 'is_active', 'slot_duration', 'max_patients_per_slot'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'slot_duration' => 'integer',
            'max_patients_per_slot' => 'integer',
            'start_time' => 'datetime',
            'end_time' => 'datetime',
        ];
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }
}