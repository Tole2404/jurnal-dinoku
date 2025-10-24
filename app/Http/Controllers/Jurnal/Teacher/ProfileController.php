<?php

namespace App\Http\Controllers\Jurnal\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    /**
     * Display the teacher's profile.
     */
    public function show()
    {
        Log::info('Teacher Profile Show Method Called', [
            'user' => auth()->user()->id,
            'route' => request()->route()->getName()
        ]);

        $user = auth()->user();
        // Load the profile relationship
        $user->load('teacherProfile');
        
        return view('jurnal.teacher.profile.show', compact('user'));
    }

    /**
     * Show the form for editing the teacher's profile.
     */
    public function edit(): View
    {
        return view('jurnal.teacher.profile.edit', [
            'user' => Auth::user()
        ]);
    }

    /**
     * Update the teacher's profile.
     */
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
            if ($user->teacherProfile && $user->teacherProfile->avatar) {
                Storage::disk('public')->delete($user->teacherProfile->avatar);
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

        // Update or create teacher profile
        $user->teacherProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return redirect()->route('jurnal.teacher.profile.show')->with('success', true);
    }
}
