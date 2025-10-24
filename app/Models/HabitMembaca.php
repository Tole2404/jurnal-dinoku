<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class HabitMembaca extends Model
{
    protected $table = 'habit_membaca';
    
    protected $fillable = [
        'user_id',
        'tanggal',
        'buku',
        'informasi',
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
