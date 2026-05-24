<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorBreak extends Model
{
    protected $fillable = [
        'doctor_id', 'day_of_week', 'start_time',
        'end_time', 'reason', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByDay($query, $day)
    {
        return $query->where('day_of_week', $day);
    }
}
