<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BermasyarakatHabit extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'tanggal',
        'kegiatan',
        'perasaan',
        'keterangan',
        'catatan',
        'status'
    ];

    protected $casts = [
        'tanggal' => 'date'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
