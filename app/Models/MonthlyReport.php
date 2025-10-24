<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class MonthlyReport extends Model
{
    protected $fillable = [
        'user_id',
        'bulan',
        'tahun',
        'habits'
    ];

    protected $casts = [
        'habits' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
