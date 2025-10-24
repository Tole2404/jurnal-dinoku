<?php

namespace App\Http\Controllers\Jurnal\Teacher;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\BangunPagi;
use App\Models\BeribadahHabit;
use App\Models\BermasyarakatHabit;
use App\Models\BerolahragaHabit;
use App\Models\MakanSehatHabit;
use App\Models\HabitBerolahraga;
use App\Models\HabitMakanSehat;
use App\Models\HabitMembaca;
use App\Models\TidurCepatHabit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PDF;
use Illuminate\Support\Str;
use Carbon\CarbonPeriod;

class StudentDataController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::whereHas('user', function($query) {
            $query->where('role_id', 1) // 1 adalah role_id untuk student
                  ->whereNotNull('kelas');
        })->with(['user' => function($query) {
            $query->where('role_id', 1)
                  ->whereNotNull('kelas');
        }]);
        
        // Filter berdasarkan kelas jika ada
        if ($request->has('kelas') && $request->kelas != '') {
            $query->whereHas('user', function($query) use ($request) {
                $query->where('kelas', $request->kelas);
            });
        }
        
        $students = $query->get();
        
        // Ambil daftar kelas unik dari users dengan role student
        $classes = User::where('role_id', 1) // 1 adalah role_id untuk student
                      ->whereNotNull('kelas')
                      ->distinct('kelas')
                      ->pluck('kelas')
                      ->sort();
        
        return view('jurnal.teacher.student-data.index', compact('students', 'classes'));
    }

    public function show(Request $request, $studentId)
    {
        $student = Student::with([
            'user',
            'bangunPagi' => function($query) use ($request) {
                $query->whereYear('tanggal', now()->year)
                      ->whereMonth('tanggal', now()->month);
            },
            'beribadah' => function($query) use ($request) {
                $query->whereYear('tanggal', now()->year)
                      ->whereMonth('tanggal', now()->month);
            },
            'bermasyarakat' => function($query) use ($request) {
                $query->whereYear('tanggal', now()->year)
                      ->whereMonth('tanggal', now()->month);
            },
            'tidurCepat' => function($query) use ($request) {
                $query->whereYear('tanggal', now()->year)
                      ->whereMonth('tanggal', now()->month);
            }
        ])->findOrFail($studentId);

        $tanggal = $request->filled('bulan') ? Carbon::createFromFormat('Y-m', $request->bulan) : now();
        $daysInMonth = collect();
        for ($i = 1; $i <= $tanggal->daysInMonth; $i++) {
            $daysInMonth->push(Carbon::createFromDate($tanggal->year, $tanggal->month, $i));
        }

        // Debug info
        \Log::info('Student Info', [
            'student_id' => $student->id,
            'user_id' => $student->user->id,
            'month' => $tanggal->format('Y-m')
        ]);

        // Kebiasaan di rumah (student_id)
        $bangunPagi = BangunPagi::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function($item) {
                return $item->tanggal->format('Y-m-d');
            });

        $beribadah = BeribadahHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function($item) {
                return $item->tanggal->format('Y-m-d');
            });

        $berolahragaRumah = BerolahragaHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function($item) {
                return $item->tanggal->format('Y-m-d');
            });

        $bermasyarakat = BermasyarakatHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function($item) {
                return $item->tanggal->format('Y-m-d');
            });

        $makanSehatRumah = MakanSehatHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function($item) {
                return $item->tanggal->format('Y-m-d');
            });

        $tidurCepat = TidurCepatHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function($item) {
                return $item->tanggal->format('Y-m-d');
            });

        // Kebiasaan di sekolah (user_id)
        $berolahragaSekolah = HabitBerolahraga::where('user_id', $student->user->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function($item) {
                return $item->tanggal->format('Y-m-d');
            });

        $makanSehatSekolah = HabitMakanSehat::where('user_id', $student->user->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function($item) {
                return $item->tanggal->format('Y-m-d');
            });

        $membaca = HabitMembaca::where('user_id', $student->user->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function($item) {
                return $item->tanggal->format('Y-m-d');
            });

        // Debug info
        \Log::info('Data counts', [
            'bangun_pagi' => $bangunPagi->count(),
            'beribadah' => $beribadah->count(),
            'berolahraga_rumah' => $berolahragaRumah->count(),
            'berolahraga_sekolah' => $berolahragaSekolah->count(),
            'bermasyarakat' => $bermasyarakat->count(),
            'makan_sehat_rumah' => $makanSehatRumah->count(),
            'makan_sehat_sekolah' => $makanSehatSekolah->count(),
            'membaca' => $membaca->count(),
            'tidur_cepat' => $tidurCepat->count()
        ]);

        return view('jurnal.teacher.student-data.show', [
            'student' => $student,
            'daysInMonth' => $daysInMonth,
            'bangunPagi' => $bangunPagi,
            'beribadah' => $beribadah,
            'berolahragaRumah' => $berolahragaRumah,
            'berolahragaSekolah' => $berolahragaSekolah,
            'bermasyarakat' => $bermasyarakat,
            'makanSehatRumah' => $makanSehatRumah,
            'makanSehatSekolah' => $makanSehatSekolah,
            'membaca' => $membaca,
            'tidurCepat' => $tidurCepat,
            'bulan' => $request->filled('bulan') ? $request->bulan : $tanggal->format('Y-m')
        ]);
    }

    public function exportPdf(Student $student, Request $request)
    {
        $bulan = $request->get('bulan', now()->format('Y-m'));
        $startDate = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $bulan)->endOfMonth();
        $daysInMonth = CarbonPeriod::create($startDate, $endDate);

        // Debug info
        \Log::info('Export PDF for student', [
            'student_id' => $student->id,
            'user_id' => $student->user->id,
            'bulan' => $bulan,
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d')
        ]);

        // Kebiasaan di rumah (student_id)
        $bangunPagi = BangunPagi::where('student_id', $student->id)
            ->whereYear('tanggal', $startDate->year)
            ->whereMonth('tanggal', $startDate->month)
            ->get();

        $beribadah = BeribadahHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $startDate->year)
            ->whereMonth('tanggal', $startDate->month)
            ->get();

        $berolahragaRumah = BerolahragaHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $startDate->year)
            ->whereMonth('tanggal', $startDate->month)
            ->get();

        $bermasyarakat = BermasyarakatHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $startDate->year)
            ->whereMonth('tanggal', $startDate->month)
            ->get();

        $makanSehatRumah = MakanSehatHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $startDate->year)
            ->whereMonth('tanggal', $startDate->month)
            ->get();

        $tidurCepat = TidurCepatHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $startDate->year)
            ->whereMonth('tanggal', $startDate->month)
            ->get();

        // Kebiasaan di sekolah (user_id)
        $berolahragaSekolah = HabitBerolahraga::where('user_id', $student->user->id)
            ->whereYear('tanggal', $startDate->year)
            ->whereMonth('tanggal', $startDate->month)
            ->get();

        $makanSehatSekolah = HabitMakanSehat::where('user_id', $student->user->id)
            ->whereYear('tanggal', $startDate->year)
            ->whereMonth('tanggal', $startDate->month)
            ->get();

        $membaca = HabitMembaca::where('user_id', $student->user->id)
            ->whereYear('tanggal', $startDate->year)
            ->whereMonth('tanggal', $startDate->month)
            ->get();

        // Debug info
        \Log::info('Data counts', [
            'bangun_pagi' => $bangunPagi->count(),
            'beribadah' => $beribadah->count(),
            'berolahraga_rumah' => $berolahragaRumah->count(),
            'berolahraga_sekolah' => $berolahragaSekolah->count(),
            'bermasyarakat' => $bermasyarakat->count(),
            'makan_sehat_rumah' => $makanSehatRumah->count(),
            'makan_sehat_sekolah' => $makanSehatSekolah->count(),
            'membaca' => $membaca->count(),
            'tidur_cepat' => $tidurCepat->count()
        ]);

        // Convert collections to arrays keyed by date
        $bangunPagi = $bangunPagi->keyBy('tanggal');
        $beribadah = $beribadah->keyBy('tanggal');
        $berolahragaRumah = $berolahragaRumah->keyBy('tanggal');
        $berolahragaSekolah = $berolahragaSekolah->keyBy('tanggal');
        $bermasyarakat = $bermasyarakat->keyBy('tanggal');
        $makanSehatRumah = $makanSehatRumah->keyBy('tanggal');
        $makanSehatSekolah = $makanSehatSekolah->keyBy('tanggal');
        $membaca = $membaca->keyBy('tanggal');
        $tidurCepat = $tidurCepat->keyBy('tanggal');

        $data = [
            'student' => $student,
            'daysInMonth' => $daysInMonth,
            'bangunPagi' => $bangunPagi,
            'beribadah' => $beribadah,
            'berolahragaRumah' => $berolahragaRumah,
            'berolahragaSekolah' => $berolahragaSekolah,
            'bermasyarakat' => $bermasyarakat,
            'makanSehatRumah' => $makanSehatRumah,
            'makanSehatSekolah' => $makanSehatSekolah,
            'membaca' => $membaca,
            'tidurCepat' => $tidurCepat,
            'bulan' => $bulan
        ];

        // Debug info
        \Log::info('Data sample', [
            'bangun_pagi_dates' => $bangunPagi->keys()->toArray(),
            'beribadah_dates' => $beribadah->keys()->toArray(),
            'days_in_month' => iterator_to_array($daysInMonth)
        ]);

        $filename = 'jurnal_' . Str::slug($student->user->name) . '_' . $bulan . '.pdf';
        $pdf = PDF::loadView('jurnal.teacher.student-data.pdf-single', $data);

        return $pdf->download($filename);
    }

    public function exportAllPdf(Request $request)
    {
        $students = Student::with([
            'user',
            'bangunPagi' => function($query) {
                $query->whereYear('tanggal', now()->year)
                      ->whereMonth('tanggal', now()->month);
            },
            'beribadah' => function($query) {
                $query->whereYear('tanggal', now()->year)
                      ->whereMonth('tanggal', now()->month);
            },
            'bermasyarakat' => function($query) {
                $query->whereYear('tanggal', now()->year)
                      ->whereMonth('tanggal', now()->month);
            },
            'tidurCepat' => function($query) {
                $query->whereYear('tanggal', now()->year)
                      ->whereMonth('tanggal', now()->month);
            }
        ])->get();

        $pdf = PDF::loadView('jurnal.teacher.student-data.pdf-all', compact('students'));
        return $pdf->download('data-semua-siswa.pdf');
    }
}
