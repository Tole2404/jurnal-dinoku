<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class HabitBerolahraga extends Model
{
    protected $table = 'habit_berolahraga';
    
    protected $fillable = [
        'user_id',
        'tanggal',
        'mulai',
        'berakhir',
        'olahraga',
        'keterangan',
        'status',
        'catatan'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'mulai' => 'datetime',
        'berakhir' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
