<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ChangePasswordController extends Controller
{
    public function showChangePasswordForm()
    {
        return view('jurnal.auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        
        // Debug log untuk user
        Log::info('User Data:', [
            'user_id' => $user->id,
            'username' => $user->username,
            'auth_check' => Auth::check(),
            'stored_password_hash' => $user->password
        ]);

        // Debug log untuk request
        Log::info('Request Data:', [
            'current_password' => $request->current_password,
            'new_password' => $request->new_password,
            'new_password_confirmation' => $request->new_password_confirmation
        ]);

        // Cek hash password
        $passwordMatch = Hash::check($request->current_password, $user->password);
        Log::info('Password Check:', [
            'matches' => $passwordMatch,
            'hash_check_result' => Hash::check($request->current_password, $user->password)
        ]);

        if (!$passwordMatch) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password saat ini tidak sesuai',
                    'debug' => [
                        'user_id' => $user->id,
                        'username' => $user->username,
                        'auth_check' => Auth::check()
                    ]
                ], 422);
            }
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai']);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        Log::info('Password Updated:', [
            'user_id' => $user->id,
            'new_password_hash' => $user->password
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diubah!',
                'redirectUrl' => $this->getDashboardUrl($user)
            ]);
        }

        return redirect()->back()->with('success', 'Password berhasil diubah!');
    }

    private function getDashboardUrl($user)
    {
        if ($user->role === 'admin') {
            return route('admin.dashboard');
        } elseif ($user->role === 'teacher') {
            return route('jurnal.teacher.dashboard');
        } else {
            return route('jurnal.student.dashboard');
        }
    }
}
