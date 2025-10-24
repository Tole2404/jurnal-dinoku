<?php

namespace App\Http\Controllers\Jurnal\Teacher;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\HabitBerolahraga;
use App\Models\HabitMakanSehat;
use App\Models\HabitMembaca;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StudentJournalController extends Controller
{
    public function index()
    {
        $classes = User::where('role_id', 1)->distinct('kelas')->pluck('kelas');
        return view('jurnal.teacher.student-data.index', compact('classes'));
    }

    public function getStudents(Request $request)
    {
        $kelas = $request->kelas;
        $students = User::where('role_id', 1)
            ->where('kelas', $kelas)
            ->orderBy('name')
            ->get();

        return response()->json($students);
    }

    public function getStudentData(Request $request)
    {
        $student_id = $request->student_id;
        $bulan = $request->bulan;
        $currentDate = now();

        // Data dari input guru
        $teacherData = [
            'berolahraga' => HabitBerolahraga::where('user_id', $student_id)
                ->whereRaw('DATE_FORMAT(tanggal, "%Y-%m") = ?', [$bulan])
                ->orderBy('tanggal')
                ->get(),
            'makan_sehat' => HabitMakanSehat::where('user_id', $student_id)
                ->whereRaw('DATE_FORMAT(tanggal, "%Y-%m") = ?', [$bulan])
                ->orderBy('tanggal')
                ->get(),
            'membaca' => HabitMembaca::where('user_id', $student_id)
                ->whereRaw('DATE_FORMAT(tanggal, "%Y-%m") = ?', [$bulan])
                ->orderBy('tanggal')
                ->get()
        ];

        // Data dari input siswa
        $studentData = [
            'berolahraga' => \App\Models\Student\HabitBerolahraga::where('user_id', $student_id)
                ->whereRaw('DATE_FORMAT(tanggal, "%Y-%m") = ?', [$bulan])
                ->orderBy('tanggal')
                ->get(),
            'makan_sehat' => \App\Models\Student\HabitMakanSehat::where('user_id', $student_id)
                ->whereRaw('DATE_FORMAT(tanggal, "%Y-%m") = ?', [$bulan])
                ->orderBy('tanggal')
                ->get(),
            'membaca' => \App\Models\Student\HabitMembaca::where('user_id', $student_id)
                ->whereRaw('DATE_FORMAT(tanggal, "%Y-%m") = ?', [$bulan])
                ->orderBy('tanggal')
                ->get()
        ];

        return response()->json([
            'teacher_data' => $teacherData,
            'student_data' => $studentData
        ]);
    }
}
