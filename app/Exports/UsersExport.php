<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return User::select('name', 'username', 'nisn', 'birth_date', 'created_at')
            ->with('role')
            ->get()
            ->map(function($user) {
                return [
                    'name' => $user->name,
                    'username' => $user->username,
                    'nisn' => $user->nisn,
                    'birth_date' => $user->birth_date,
                    'role' => $user->role ? $user->role->name : '-',
                    'created_at' => $user->created_at->format('Y-m-d H:i:s')
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Name',
            'Username',
            'NISN',
            'Birth Date',
            'Role',
            'Created At'
        ];
    }
}
