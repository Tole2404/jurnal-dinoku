<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeribadahHabit extends Model
{
    protected $fillable = [
        'student_id',
        'tanggal',
        'subuh',
        'dzuhur',
        'ashar',
        'magrib',
        'isya',
        'keterangan',
        'catatan',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'subuh' => 'boolean',
        'dzuhur' => 'boolean',
        'ashar' => 'boolean',
        'magrib' => 'boolean',
        'isya' => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
