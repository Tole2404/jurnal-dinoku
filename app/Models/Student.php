<?php

namespace App\Models;

use App\Models\BangunPagi;
use App\Models\BeribadahHabit;
use App\Models\BermasyarakatHabit;
use App\Models\BerolahragaHabit;
use App\Models\MakanSehatHabit;
use App\Models\TidurCepatHabit;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bangunPagi()
    {
        return $this->hasMany(BangunPagi::class);
    }

    public function beribadah()
    {
        return $this->hasMany(BeribadahHabit::class);
    }

    public function berolahraga()
    {
        return $this->hasMany(BerolahragaHabit::class);
    }

    public function bermasyarakat()
    {
        return $this->hasMany(BermasyarakatHabit::class);
    }

    public function makanSehat()
    {
        return $this->hasMany(MakanSehatHabit::class);
    }

    public function tidurCepat()
    {
        return $this->hasMany(TidurCepatHabit::class);
    }
}
