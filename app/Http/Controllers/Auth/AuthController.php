<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('jurnal.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Redirect berdasarkan role
            if (Auth::user()->hasRole('teacher')) {
                return redirect()->route('jurnal.teacher.dashboard');
            }
            return redirect()->route('jurnal.student.dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        // Ambil user ID sebelum logout untuk membersihkan cache spesifik user
        $userId = Auth::id();
        
        // Logout dari guard web
        Auth::logout();

        // Invalidate dan regenerate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Clear semua data session
        Session::flush();

        // Clear cache PHP OPcache
        if (function_exists('opcache_reset')) {
            opcache_reset();
        }

        // Clear application cache
        Cache::flush();

        // Clear cache spesifik user
        if ($userId) {
            Cache::tags(['user_' . $userId])->flush();
        }

        // Clear browser cache dengan header
        header_remove('Cache-Control');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Cache-Control: post-check=0, pre-check=0', false);
        header('Pragma: no-cache');

        // Redirect dengan pesan yang sesuai
        $message = Auth::user()->hasRole('teacher') ? 
            'Terima kasih atas kerja kerasnya hari ini! 👋' : 
            'Sampai jumpa lagi! 👋';

        return redirect()->route('auth.login')
            ->with('success', $message);
    }
}
