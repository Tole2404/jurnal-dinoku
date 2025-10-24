<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Get total users
        $totalUsers = User::count();
        
        // Get users by role
        $usersByRole = Role::withCount('users')->get();
        
        // Get latest registered users
        $latestUsers = User::latest()->take(5)->get();
        
        // Calculate percentages for roles
        $totalRoles = Role::count();
        $rolesData = [];
        foreach ($usersByRole as $role) {
            $percentage = $totalUsers > 0 ? ($role->users_count / $totalUsers) * 100 : 0;
            $rolesData[] = [
                'name' => $role->name,
                'count' => $role->users_count,
                'percentage' => round($percentage, 1)
            ];
        }

        return view('admin.admin_dashboard', compact(
            'totalUsers',
            'usersByRole',
            'latestUsers',
            'rolesData'
        ));
    }
}
