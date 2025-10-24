<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $studentRole = Role::where('name', 'Student')->first();
        
        // Get existing user Siti Nurhaliza
        $sitiUser = User::where('name', 'Siti Nurhaliza')->first();
        
        // Create student record for Siti
        if ($sitiUser && !$sitiUser->student) {
            Student::create([
                'user_id' => $sitiUser->id,
                'nama' => $sitiUser->name,
                'kelas' => '1A'
            ]);
        }

        // Create another student user if needed
        if (!User::where('username', 'student')->exists()) {
            $user = User::create([
                'name' => 'Student User',
                'username' => 'student',
                'password' => bcrypt('password123'),
                'role_id' => $studentRole->id,
                'nisn' => '12345678',
                'birth_date' => '2000-01-01',
            ]);

            Student::create([
                'user_id' => $user->id,
                'nama' => $user->name,
                'kelas' => '1A'
            ]);
        }
    }
}
