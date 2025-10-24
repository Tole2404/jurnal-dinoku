<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use App\Models\User;
use App\Models\Role;

class UserAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('jurnal.auth.login');
    }

    public function login(Request $request)
    {
        $loginType = Setting::get('login_type', 'both');
        
        // Validate request based on login type
        $rules = ['password' => ['required']];
        
        if ($loginType === 'nisn') {
            $rules['login_id'] = ['required', 'exists:users,nisn'];
            $field = 'nisn';
        } elseif ($loginType === 'username') {
            $rules['login_id'] = ['required', 'exists:users,username'];
            $field = 'username';
        } else {
            $rules['login_id'] = ['required'];
            // If both methods are allowed, determine which field to use
            $field = $request->input('login_method', 'nisn');
        }

        $validated = $request->validate($rules);

        // For 'both' type, check if login_id exists in either field
        if ($loginType === 'both') {
            $user = User::where('nisn', $validated['login_id'])
                       ->orWhere('username', $validated['login_id'])
                       ->first();
            
            if (!$user) {
                return back()->withErrors([
                    'login_id' => 'NISN atau Username tidak ditemukan.',
                ])->onlyInput('login_id');
            }

            $field = $user->nisn === $validated['login_id'] ? 'nisn' : 'username';
        }

        // Attempt login with the determined field
        if (Auth::attempt([$field => $validated['login_id'], 'password' => $validated['password']])) {
            $request->session()->regenerate();
            return $this->redirectBasedOnRole(Auth::user());
        }

        return back()->withErrors([
            'login_id' => 'NISN/Username atau password salah.',
        ])->onlyInput('login_id');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('auth.login')->with('success', 'Sampai jumpa lagi!');
    }

    protected function redirectBasedOnRole($user)
    {
        $role = \App\Models\Role::find($user->role_id);
        
        if (!$role) {
            Auth::logout();
            return redirect()->route('login')
                           ->with('error', 'No role assigned to your account.');
        }

        if ($role->slug === 'teacher') {
            return redirect()->route('jurnal.teacher.dashboard');
        }
        
        return redirect()->route('jurnal.student.dashboard');
    }
}
