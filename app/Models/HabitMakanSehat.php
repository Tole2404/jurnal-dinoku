<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class HabitMakanSehat extends Model
{
    protected $table = 'habit_makan_sehat';
    
    protected $fillable = [
        'user_id',
        'tanggal',
        'menu',
        'keterangan',
        'status',
        'catatan'
    ];

    protected $casts = [
        'tanggal' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
