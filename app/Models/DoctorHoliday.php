<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorHoliday extends Model
{
    protected $fillable = [
        'doctor_id', 'holiday_date', 'reason', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'holiday_date' => 'date',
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

    public function scopeByDate($query, $date)
    {
        return $query->where('holiday_date', $date);
    }
}
