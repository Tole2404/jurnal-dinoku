<?php

namespace App\Http\Controllers\Jurnal\Teacher;

use App\Http\Controllers\Controller;
use App\Models\HabitBerolahraga;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HabitBerolahragaController extends Controller
{
    public function index()
    {
        $classes = User::where('role_id', 1)->distinct('kelas')->pluck('kelas');
        $students = User::where('role_id', 1)->orderBy('kelas')->orderBy('username')->get();
        $currentDate = now();
        $catatan = '';
        $existingData = [];

        return view('jurnal.teacher.habits.berolahraga', compact('classes', 'students', 'currentDate', 'catatan', 'existingData'));
    }

    public function getData(Request $request)
    {
        $bulan = $request->bulan;
        $student_id = $request->student_id;
        
        // Ambil data yang sudah ada
        $data = HabitBerolahraga::where('user_id', $student_id)
            ->whereRaw('DATE_FORMAT(tanggal, "%Y-%m") = ?', [$bulan])
            ->get();
        
        // Format data berdasarkan tanggal
        $existingData = [];
        $currentDate = now();
        
        foreach ($data as $item) {
            $day = (int)$item->tanggal->format('d');
            $itemDate = Carbon::parse($item->tanggal);
            
            // Jika sudah ada data dan status sebelumnya 'selesai', pertahankan status
            if (($item->olahraga || $item->keterangan) && $item->status === 'selesai') {
                $status = 'selesai';
            } else {
                // Tentukan status berdasarkan tanggal
                if ($itemDate->startOfDay()->lt($currentDate->startOfDay())) {
                    $status = 'terlewat';
                } elseif ($itemDate->startOfDay()->eq($currentDate->startOfDay())) {
                    if ($item->olahraga || $item->keterangan) {
                        $status = 'selesai';
                    } else {
                        $status = 'sekarang';
                    }
                } else {
                    $status = 'akan_datang';
                }
                
                // Update status di database
                $item->status = $status;
                $item->save();
            }
            
            $existingData[$day] = [
                'mulai' => $item->mulai ? $item->mulai->format('H:i') : '',
                'berakhir' => $item->berakhir ? $item->berakhir->format('H:i') : '',
                'olahraga' => $item->olahraga,
                'keterangan' => $item->keterangan,
                'status' => $status
            ];
        }

        // Ambil catatan terakhir
        $lastRecord = HabitBerolahraga::where('user_id', $student_id)
            ->whereRaw('DATE_FORMAT(tanggal, "%Y-%m") = ?', [$bulan])
            ->latest()
            ->first();

        $catatan = $lastRecord ? $lastRecord->catatan : '';

        return response()->json([
            'existingData' => $existingData,
            'catatan' => $catatan,
            'serverTime' => now()->format('Y-m-d H:i:s')
        ]);
    }

    public function store(Request $request)
    {
        Log::info('Received request data:', $request->all());
        
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'bulan' => 'required|date_format:Y-m',
            'mulai' => 'array',
            'berakhir' => 'array',
            'olahraga' => 'array',
            'keterangan' => 'array',
            'catatan' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            $bulan = Carbon::parse($request->bulan);
            $daysInMonth = $bulan->daysInMonth;
            $currentDate = now();

            // Ambil data yang sudah ada sebelum dihapus
            $existingData = HabitBerolahraga::where('user_id', $request->student_id)
                ->whereYear('tanggal', $bulan->year)
                ->whereMonth('tanggal', $bulan->month)
                ->get()
                ->keyBy(function ($item) {
                    return (int) $item->tanggal->format('d');
                });

            // Delete existing data for the month
            HabitBerolahraga::where('user_id', $request->student_id)
                ->whereYear('tanggal', $bulan->year)
                ->whereMonth('tanggal', $bulan->month)
                ->delete();

            $hasData = false;
            // Insert new data
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $tanggal = Carbon::parse($request->bulan . '-' . str_pad($day, 2, '0', STR_PAD_LEFT));
                
                if (isset($request->olahraga[$day]) || isset($request->keterangan[$day])) {
                    $hasData = true;
                    $mulai = $request->mulai[$day] ? Carbon::parse($tanggal->format('Y-m-d') . ' ' . $request->mulai[$day]) : null;
                    $berakhir = $request->berakhir[$day] ? Carbon::parse($tanggal->format('Y-m-d') . ' ' . $request->berakhir[$day]) : null;
                    
                    // Cek apakah sebelumnya sudah selesai
                    $previousStatus = isset($existingData[$day]) ? $existingData[$day]->status : null;
                    
                    // Tentukan status
                    if ($previousStatus === 'selesai') {
                        $status = 'selesai'; // Pertahankan status selesai
                    } elseif ($tanggal->startOfDay()->lt($currentDate->startOfDay())) {
                        $status = 'terlewat';
                    } elseif ($tanggal->startOfDay()->eq($currentDate->startOfDay())) {
                        if ($request->olahraga[$day] && $request->keterangan[$day]) {
                            $status = 'selesai';
                        } else {
                            $status = 'sekarang';
                        }
                    } else {
                        $status = 'akan_datang';
                    }

                    HabitBerolahraga::create([
                        'user_id' => $request->student_id,
                        'tanggal' => $tanggal,
                        'mulai' => $mulai,
                        'berakhir' => $berakhir,
                        'olahraga' => $request->olahraga[$day] ?? null,
                        'keterangan' => $request->keterangan[$day] ?? null,
                        'status' => $status,
                        'catatan' => $request->catatan
                    ]);
                }
            }

            if (!$hasData) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada data yang diisi.'
                ], 400);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil disimpan!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
