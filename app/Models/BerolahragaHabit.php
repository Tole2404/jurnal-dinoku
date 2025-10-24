<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BerolahragaHabit extends Model
{
    protected $fillable = [
        'student_id',
        'tanggal',
        'mulai',
        'berakhir',
        'olahraga',
        'keterangan',
        'catatan',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function getMulaiAttribute($value)
    {
        return $value ? date('H:i', strtotime($value)) : null;
    }

    public function getBerakhirAttribute($value)
    {
        return $value ? date('H:i', strtotime($value)) : null;
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
