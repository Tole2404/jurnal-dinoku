<?php

namespace App\Http\Controllers\Jurnal\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SemesterReport;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;
use iio\libmergepdf\Merger;

class SemesterReportController extends Controller
{
    public function index()
    {
        $semesters = [
            'Semester 1' => 'Semester 1',
            'Semester 2' => 'Semester 2'
        ];

        $currentYear = Carbon::now()->year;
        $academicYears = [];
        for ($i = -1; $i <= 1; $i++) {
            $year = $currentYear + $i;
            $academicYear = $year . '/' . ($year + 1);
            $academicYears[$academicYear] = $academicYear;
        }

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
        $students = User::whereNotNull('kelas')
            ->select('id', 'name', 'kelas')
            ->orderBy('name')
            ->get();

        return view('jurnal.teacher.reports.semester', compact('students', 'classes', 'semesters', 'habits', 'academicYears'));
    }

    public function getData(Request $request)
    {
        $request->validate([
            'users_id' => 'required|exists:users,id',
            'semester' => 'required|string',
            'academic_year' => 'required|string'
        ]);

        $report = SemesterReport::where('users_id', $request->users_id)
            ->where('semester', $request->semester)
            ->where('academic_year', $request->academic_year)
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
                'users_id' => 'required|exists:users,id',
                'semester' => 'required|string',
                'academic_year' => 'required|string',
                'habits' => 'required|array',
                'habits.*' => 'required|in:belum,sudah',
            ]);

            // Cek apakah laporan untuk semester ini sudah ada
            $existingReport = SemesterReport::where('users_id', $request->users_id)
                ->where('semester', $request->semester)
                ->where('academic_year', $request->academic_year)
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

            SemesterReport::create([
                'users_id' => $validated['users_id'],
                'semester' => $validated['semester'],
                'academic_year' => $validated['academic_year'],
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

    public function downloadPdf(Request $request)
    {
        try {
            \Log::info('Starting PDF download process');
            \Log::info('Request data:', $request->all());

            $request->validate([
                'users_id' => 'required|exists:users,id',
                'academic_year' => 'required|string'
            ]);

            $student = User::findOrFail($request->users_id);
            $academicYear = $request->academic_year;

            \Log::info('Student found:', ['student_id' => $student->id, 'name' => $student->name]);
            \Log::info('Academic year:', ['academic_year' => $academicYear]);

            // Get reports for both semesters
            $reports = [];
            foreach (['Semester 1', 'Semester 2'] as $semester) {
                $query = SemesterReport::where('users_id', $student->id)
                    ->where('academic_year', $academicYear)
                    ->where('semester', $semester);
                
                \Log::info("Query for $semester:", [
                    'sql' => $query->toSql(),
                    'bindings' => $query->getBindings()
                ]);

                $report = $query->first();
                
                if ($report) {
                    $reports[$semester] = $report;
                    \Log::info("Found report for $semester", [
                        'report_id' => $report->id,
                        'academic_year' => $report->academic_year,
                        'semester' => $report->semester,
                        'habits' => $report->habits
                    ]);
                } else {
                    \Log::info("No report found for $semester");
                }
            }

            if (empty($reports)) {
                $message = 'Tidak ada data laporan untuk tahun ajaran ' . $academicYear;
                \Log::warning($message);
                return response()->json(['error' => $message], 404);
            }

            $habits = [
                'Bangun Pagi',
                'Beribadah',
                'Berolahraga',
                'Makan Sehat dan Bergizi',
                'Gemar Belajar',
                'Bermasyarakat',
                'Tidur Cepat'
            ];

            // Generate PDF for each semester
            $pdfs = [];
            foreach ($reports as $semester => $report) {
                \Log::info("Generating PDF for $semester");
                try {
                    $year = explode('/', $academicYear)[0]; // Mengambil tahun awal dari tahun ajaran
                    $viewData = [
                        'student' => $student,
                        'academic_year' => $academicYear,
                        'semester' => $semester,
                        'habits' => $habits,
                        'report' => $report,
                        'year' => $year
                    ];
                    \Log::info("View data for $semester:", $viewData);

                    $pdf = PDF::loadView('jurnal.teacher.reports.semester-pdf', $viewData);
                    $pdfs[] = $pdf;
                    \Log::info("PDF generated successfully for $semester");
                } catch (\Exception $e) {
                    \Log::error("Error generating PDF for $semester: " . $e->getMessage());
                    \Log::error("Stack trace: " . $e->getTraceAsString());
                    throw $e;
                }
            }

            // If there's only one semester, return it directly
            if (count($pdfs) === 1) {
                $semester = array_key_first($reports);
                $filename = "laporan_semester_{$semester}_{$student->name}_{$academicYear}.pdf";
                \Log::info("Streaming single semester PDF: $filename");
                return $pdfs[0]->stream($filename);
            }

            // If there are two semesters, merge them
            \Log::info('Merging PDFs');
            try {
                $merger = new Merger;
                foreach ($pdfs as $index => $pdf) {
                    \Log::info("Adding PDF $index to merger");
                    $merger->addRaw($pdf->output());
                }

                $mergedPdf = $merger->merge();
                $filename = "laporan_semester_{$student->name}_{$academicYear}.pdf";
                \Log::info("Streaming merged PDF: $filename");

                return response($mergedPdf)
                    ->header('Content-Type', 'application/pdf')
                    ->header('Content-Disposition', 'inline; filename="' . $filename . '"');
            } catch (\Exception $e) {
                \Log::error("Error merging PDFs: " . $e->getMessage());
                \Log::error("Stack trace: " . $e->getTraceAsString());
                throw $e;
            }

        } catch (\Exception $e) {
            \Log::error('Error in downloadPdf: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'error' => 'Terjadi kesalahan saat mengunduh laporan: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
}
