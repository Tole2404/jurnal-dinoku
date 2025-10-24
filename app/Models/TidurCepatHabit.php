<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TidurCepatHabit extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'tanggal',
        'mulai',
        'berakhir',
        'keterangan',
        'status',
        'catatan'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'mulai' => 'datetime',
        'berakhir' => 'datetime'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
