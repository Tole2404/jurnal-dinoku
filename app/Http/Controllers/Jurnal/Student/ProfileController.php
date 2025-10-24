<?php

namespace App\Http\Controllers\Jurnal\Student;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        // Load the profile relationship
        $user->load('studentProfile');
        
        return view('jurnal.profile.show', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string|max:500',
            'hobby' => 'nullable|string|max:255',
            'dream' => 'nullable|string|max:255',
            'favorite_sport' => 'nullable|string|max:255',
            'favorite_food' => 'nullable|string|max:255',
            'favorite_fruit' => 'nullable|string|max:255',
            'favorite_subject' => 'nullable|string|max:255',
            'favorite_colors' => 'nullable|array',
            'uniqueness' => 'nullable|string|max:1000',
            'sleep_time' => 'nullable|date_format:H:i',
            'wake_time' => 'nullable|date_format:H:i',
            'prayer_time_fajr' => 'nullable|date_format:H:i',
            'prayer_time_dhuhr' => 'nullable|date_format:H:i',
            'prayer_time_asr' => 'nullable|date_format:H:i',
            'prayer_time_maghrib' => 'nullable|date_format:H:i',
            'prayer_time_isha' => 'nullable|date_format:H:i',
        ]);

        // Update user name
        $user->update(['name' => $data['name']]);
        unset($data['name']);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            if ($user->studentProfile && $user->studentProfile->avatar) {
                Storage::disk('public')->delete($user->studentProfile->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        // Format time fields if they exist
        $timeFields = [
            'sleep_time', 'wake_time', 
            'prayer_time_fajr', 'prayer_time_dhuhr', 
            'prayer_time_asr', 'prayer_time_maghrib', 
            'prayer_time_isha'
        ];

        foreach ($timeFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = date('H:i:s', strtotime($data[$field]));
            }
        }

        // Update or create student profile
        $user->studentProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return redirect()->route('jurnal.student.profile.show')->with('success', true);
    }
}