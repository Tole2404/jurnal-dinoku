<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        // Get user registration stats by month
        $userRegistrations = User::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->take(6)
            ->get()
            ->reverse();

        // Get users by role
        $usersByRole = Role::withCount('users')
            ->orderBy('users_count', 'desc')
            ->get();

        // Get recent activity
        $recentUsers = User::with('role')
            ->latest()
            ->take(10)
            ->get();

        // Calculate growth rate
        $currentMonthUsers = User::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        
        $lastMonthUsers = User::whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->count();

        $growthRate = $lastMonthUsers > 0 
            ? (($currentMonthUsers - $lastMonthUsers) / $lastMonthUsers) * 100 
            : 0;

        return view('admin.reports.index', compact(
            'userRegistrations',
            'usersByRole',
            'recentUsers',
            'currentMonthUsers',
            'lastMonthUsers',
            'growthRate'
        ));
    }

    public function export(Request $request)
    {
        $request->validate([
            'type' => 'required|in:users,roles',
            'format' => 'required|in:csv,excel',
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
        ]);

        // Here you would implement the export logic
        // For now, we'll just redirect back with a success message
        return redirect()->back()->with('success', 'Report exported successfully!');
    }
}
