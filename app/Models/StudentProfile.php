<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id',
        'avatar',
        'birth_date',
        'address',
        'hobby',
        'dream',
        'favorite_sport',
        'favorite_food',
        'favorite_fruit',
        'favorite_subject',
        'favorite_colors',
        'uniqueness',
        'sleep_time',
        'wake_time',
        'prayer_time_fajr',
        'prayer_time_dhuhr',
        'prayer_time_asr',
        'prayer_time_maghrib',
        'prayer_time_isha',
    ];

    protected $casts = [
        'favorite_colors' => 'array',
        'birth_date' => 'date',
        'sleep_time' => 'datetime:H:i',
        'wake_time' => 'datetime:H:i',
        'prayer_time_fajr' => 'datetime:H:i',
        'prayer_time_dhuhr' => 'datetime:H:i',
        'prayer_time_asr' => 'datetime:H:i',
        'prayer_time_maghrib' => 'datetime:H:i',
        'prayer_time_isha' => 'datetime:H:i',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Time accessors
    public function getSleepTimeAttribute($value)
    {
        return $value ? date('H:i', strtotime($value)) : '';
    }

    public function getWakeTimeAttribute($value)
    {
        return $value ? date('H:i', strtotime($value)) : '';
    }

    public function getPrayerTimeFajrAttribute($value)
    {
        return $value ? date('H:i', strtotime($value)) : '';
    }

    public function getPrayerTimeDhuhrAttribute($value)
    {
        return $value ? date('H:i', strtotime($value)) : '';
    }

    public function getPrayerTimeAsrAttribute($value)
    {
        return $value ? date('H:i', strtotime($value)) : '';
    }

    public function getPrayerTimeMaghribAttribute($value)
    {
        return $value ? date('H:i', strtotime($value)) : '';
    }

    public function getPrayerTimeIshaAttribute($value)
    {
        return $value ? date('H:i', strtotime($value)) : '';
    }
}
