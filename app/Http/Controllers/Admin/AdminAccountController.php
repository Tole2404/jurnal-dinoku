<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminAccountController extends Controller
{
    public function updateAccount(Request $request)
    {
        $user = Auth::guard('admin')->user();

        $request->validate([
            'admin_email' => ['required', 'email', 'unique:admins,email,' . $user->id],
            'current_password' => ['required_with:new_password', function ($attribute, $value, $fail) use ($user) {
                if (!Hash::check($value, $user->password)) {
                    $fail('The current password is incorrect.');
                }
            }],
            'new_password' => ['nullable', 'required_with:current_password', Password::defaults(), 'confirmed'],
        ]);

        $user->email = $request->admin_email;
        
        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Account settings updated successfully.');
    }
}
