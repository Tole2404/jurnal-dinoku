<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SemesterReport extends Model
{
    protected $fillable = [
        'users_id',
        'academic_year',
        'semester',
        'habits'
    ];

    protected $casts = [
        'habits' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }
}
