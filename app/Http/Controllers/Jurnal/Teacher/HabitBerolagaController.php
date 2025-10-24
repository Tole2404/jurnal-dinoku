<?php

namespace App\Http\Controllers\Jurnal\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Habit;
use App\Models\User;
use Carbon\Carbon;

class HabitBerolagaController extends Controller
{
    /**
     * Display the berolahraga habit page
     */
    public function index()
    {
        $currentDate = now();
        $existingData = [];
        $catatan = '';

        // Get unique classes from users table
        $classes = User::whereNotNull('kelas')
            ->select('kelas')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        // Get students from users table
        $students = User::whereNotNull('kelas')
            ->select('id', 'name', 'kelas')
            ->orderBy('name')
            ->get();

        return view('jurnal.teacher.habits.berolahraga', compact(
            'existingData',
            'catatan',
            'classes',
            'students'
        ));
    }

    /**
     * Store habit data
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas' => 'required',
            'student_id' => 'required|exists:users,id',
            'bulan' => 'required|date_format:Y-m',
            'mulai.*' => 'nullable|date_format:H:i',
            'berakhir.*' => 'nullable|date_format:H:i',
            'olahraga.*' => 'nullable|string|max:255',
            'keterangan.*' => 'nullable|string|max:1000',
            'catatan' => 'nullable|string|max:1000',
        ]);

        try {
            // Proses penyimpanan data
            // TODO: Implement data storage logic

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil disimpan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get habit data for specific month
     */
    public function getData(Request $request)
    {
        $request->validate([
            'bulan' => 'required|date_format:Y-m'
        ]);

        try {
            // TODO: Implement data retrieval logic
            $existingData = [];
            $catatan = '';

            return response()->json([
                'success' => true,
                'existingData' => $existingData,
                'catatan' => $catatan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }
}
