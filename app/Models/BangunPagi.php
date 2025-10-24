<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BangunPagi extends Model
{
    protected $table = 'bangun_pagi';
    
    protected $fillable = [
        'student_id',
        'tanggal',
        'waktu',
        'keterangan',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu' => 'string',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
