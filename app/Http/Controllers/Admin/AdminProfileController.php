<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class AdminProfileController extends Controller
{
    public function index()
    {
        return view('admin.profile.index');
    }

    public function update(Request $request)
    {
        $admin = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        $admin->name = $request->name;

        if ($request->filled('current_password')) {
            if (!Hash::check($request->current_password, $admin->password)) {
                Alert::error('Error', 'Current password is incorrect');
                return back();
            }

            $admin->password = Hash::make($request->new_password);
        }

        $admin->save();

        Alert::success('Success', 'Profile updated successfully');
        return back();
    }
}
