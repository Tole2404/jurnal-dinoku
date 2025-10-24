<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Role;
use App\Models\Student;
use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UsersImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $role = Role::where('name', $row['peran'])->first();
        $birthDate = Carbon::parse($row['tanggal_lahir'])->format('Ymd');
        
        $user = User::create([
            'name' => $row['nama'],
            'username' => $row['username'],
            'nisn' => $row['nisn'],
            'birth_date' => $row['tanggal_lahir'],
            'password' => Hash::make('password123'), // Default password: password123
            'role_id' => $role ? $role->id : null,
        ]);

        // If role exists, create related profile
        if ($role) {
            // If role is Student, create student data
            if ($role->name === 'Student') {
                Student::create([
                    'user_id' => $user->id,
                    'nama' => $row['nama'],
                    'kelas' => '1A',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
            // If role is Teacher, create teacher data
            elseif ($role->name === 'Teacher') {
                Teacher::create([
                    'user_id' => $user->id,
                    'nama' => $row['nama'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }

        return $user;
    }
}
