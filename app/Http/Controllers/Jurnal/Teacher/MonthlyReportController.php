<?php

namespace App\Http\Controllers\Jurnal\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\User;
use App\Models\MonthlyReport;
use Illuminate\Validation\ValidationException;
use PDF;
use Illuminate\Support\Str;

class MonthlyReportController extends Controller
{
    public function index()
    {
        $currentDate = now();
        $currentYear = $currentDate->year;
        $currentMonth = $currentDate->format('m');
        
        // Format untuk input type="month"
        $currentYearMonth = $currentDate->format('Y-m');

        $months = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];

        $habits = [
            'Bangun Pagi',
            'Beribadah',
            'Berolahrga',
            'Makan Sehat dan Bergizi',
            'Gemar Belajar',
            'Bermasyarakat',
            'Tidur Cepat'
        ];

        // Get unique classes from users table
        $classes = User::where('role_id', 1) // Hanya ambil data siswa
            ->whereNotNull('kelas')
            ->select('kelas')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        // Get students from users table
        $students = User::where('role_id', 1) // Hanya ambil data siswa
            ->whereNotNull('kelas')
            ->select('id', 'name', 'kelas')
            ->orderBy('name')
            ->get();

        return view('jurnal.teacher.reports.monthly', compact('months', 'habits', 'students', 'classes', 'currentYearMonth'));
    }

    public function getData(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'period' => 'required|string'
        ]);

        // Parse period (YYYY-MM) menjadi bulan dan tahun
        $date = Carbon::createFromFormat('Y-m', $request->period);
        $bulan = $this->getMonthName($date->format('m'));
        $tahun = $date->year;

        $report = MonthlyReport::where('user_id', $request->student_id)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        if (!$report) {
            return response()->json([
                'success' => true,
                'data' => [
                    'habits' => []
                ]
            ]);
        }

        $habits = is_array($report->habits) ? $report->habits : [];

        return response()->json([
            'success' => true,
            'data' => [
                'habits' => $habits
            ]
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'student_id' => 'required|exists:users,id',
                'period' => 'required|string',
                'habits' => 'required|array',
                'habits.*' => 'required|in:belum,sudah',
            ]);

            // Parse period (YYYY-MM) menjadi bulan dan tahun
            $date = Carbon::createFromFormat('Y-m', $request->period);
            $bulan = $this->getMonthName($date->format('m'));
            $tahun = $date->year;

            // Cek apakah laporan untuk bulan ini sudah ada
            $existingReport = MonthlyReport::where('user_id', $request->student_id)
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->first();

            if ($existingReport) {
                $existingReport->update([
                    'habits' => $validated['habits']
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Laporan berhasil diperbarui'
                ]);
            }

            MonthlyReport::create([
                'user_id' => $validated['student_id'],
                'bulan' => $bulan,
                'tahun' => $tahun,
                'habits' => $validated['habits']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil disimpan'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan laporan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function download(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'year' => 'required|integer|min:2020|max:' . date('Y')
        ]);

        $student = User::findOrFail($request->student_id);
        $year = $request->year;
        
        // Get all monthly reports for the year
        $reports = MonthlyReport::where('user_id', $student->id)
            ->where('tahun', $year)
            ->orderBy('bulan', 'asc')
            ->get();
            
        $habits = [
            'Bangun Pagi',
            'Beribadah',
            'Berolahrga',
            'Makan Sehat dan Bergizi',
            'Gemar Belajar',
            'Bermasyarakat',
            'Tidur Cepat'
        ];
        
        $months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        $data = [
            'student' => $student,
            'year' => $year,
            'reports' => $reports,
            'habits' => $habits,
            'months' => $months
        ];

        $filename = 'laporan_tahunan_' . Str::slug($student->name) . '_' . $year . '.pdf';
        $pdf = PDF::loadView('jurnal.teacher.reports.yearly-pdf', $data);
        
        return $pdf->download($filename);
    }

    private function getMonthName($monthNumber)
    {
        $months = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];

        return $months[$monthNumber] ?? '';
    }
}
