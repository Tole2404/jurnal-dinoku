<?php

namespace App\Http\Controllers\Jurnal\Student;

use App\Http\Controllers\Controller;
use App\Models\BangunPagi;
use App\Models\BeribadahHabit;
use App\Models\BerolahragaHabit;
use App\Models\BermasyarakatHabit;
use App\Models\MakanSehatHabit;
use App\Models\TidurCepatHabit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HabitController extends Controller
{
    public function bangunPagi(Request $request)
    {
        $student = auth()->user()->student;
        $bulan = $request->input('bulan', now()->format('Y-m'));
        $tanggal = Carbon::parse($bulan . '-01');
        
        $existingData = BangunPagi::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function ($item) {
                return (int) $item->tanggal->format('d');
            });

        // Update status berdasarkan data yang ada
        foreach ($existingData as $day => $data) {
            $itemDate = Carbon::parse($data->tanggal);
            $currentDate = Carbon::now();

            // Jika sudah ada data dan status sebelumnya 'selesai', pertahankan status
            if (($data->waktu || $data->keterangan) && $data->status === 'selesai') {
                continue; // Skip update status jika sudah selesai
            }

            // Cek apakah tanggal sudah lewat
            if ($itemDate->startOfDay()->lt($currentDate->startOfDay())) {
                $data->status = 'terlewat';
            } elseif ($itemDate->startOfDay()->eq($currentDate->startOfDay())) {
                if ($data->waktu || $data->keterangan) {
                    $data->status = 'selesai';
                } else {
                    $data->status = 'sekarang';
                }
            } else {
                $data->status = 'akan_datang';
            }
        }

        $latestRecord = BangunPagi::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->latest()
            ->first();

        $catatan = $latestRecord ? $latestRecord->catatan : '';

        // Jika request AJAX, kembalikan response JSON
        if ($request->ajax()) {
            $formattedData = [];
            foreach ($existingData as $day => $data) {
                $formattedData[$day] = [
                    'status' => $data->status,
                    'waktu' => $data->waktu ? Carbon::parse($data->waktu)->format('H:i') : '',
                    'keterangan' => $data->keterangan
                ];
            }
            
            return response()->json([
                'success' => true,
                'existingData' => $formattedData,
                'catatan' => $catatan
            ]);
        }

        return view('jurnal.habits.bangun-pagi', [
            'existingData' => $existingData,
            'catatan' => $catatan
        ]);
    }

    public function storeBangunPagi(Request $request)
    {
        $student = auth()->user()->student;
        $bulan = $request->input('bulan');
        $daysInMonth = date('t', strtotime($bulan . '-01'));
        $currentDate = Carbon::now();

        DB::beginTransaction();
        try {
            // Ambil data yang sudah ada sebelum dihapus
            $existingData = BangunPagi::where('student_id', $student->id)
                ->whereYear('tanggal', Carbon::parse($bulan)->year)
                ->whereMonth('tanggal', Carbon::parse($bulan)->month)
                ->get()
                ->keyBy(function ($item) {
                    return (int) $item->tanggal->format('d');
                });

            // Delete existing records for this month
            BangunPagi::where('student_id', $student->id)
                ->whereYear('tanggal', Carbon::parse($bulan)->year)
                ->whereMonth('tanggal', Carbon::parse($bulan)->month)
                ->delete();

            $hasData = false;
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $tanggal = Carbon::parse($bulan . '-' . str_pad($day, 2, '0', STR_PAD_LEFT));
                
                // Check if any data is filled
                $waktu = $request->input("waktu.{$day}");
                $keterangan = $request->input("keterangan.{$day}");

                if ($waktu || $keterangan) {
                    $hasData = true;

                    // Cek apakah sebelumnya sudah selesai
                    $previousStatus = isset($existingData[$day]) ? $existingData[$day]->status : null;
                    
                    // Tentukan status
                    if ($previousStatus === 'selesai') {
                        $status = 'selesai'; // Pertahankan status selesai
                    } elseif ($tanggal->startOfDay()->lt($currentDate->startOfDay())) {
                        $status = 'terlewat';  // Tetap terlewat untuk tanggal yang sudah lewat
                    } elseif ($tanggal->startOfDay()->eq($currentDate->startOfDay())) {
                        if ($waktu || $keterangan) {
                            $status = 'selesai';
                        } else {
                            $status = 'sekarang';
                        }
                    } else {
                        $status = 'akan_datang';
                    }

                    BangunPagi::create([
                        'student_id' => $student->id,
                        'tanggal' => $tanggal,
                        'waktu' => $waktu ? Carbon::parse($waktu)->format('H:i:s') : null,
                        'keterangan' => $keterangan,
                        'catatan' => $request->input('catatan'),
                        'status' => $status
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
                'message' => 'Data bangun pagi berhasil disimpan!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function beribadah(Request $request)
    {
        $student = auth()->user()->student;
        $bulan = $request->input('bulan', now()->format('Y-m'));
        $currentDate = Carbon::now();
        
        $existingData = BeribadahHabit::where('student_id', $student->id)
            ->whereYear('tanggal', Carbon::parse($bulan)->year)
            ->whereMonth('tanggal', Carbon::parse($bulan)->month)
            ->get()
            ->keyBy(function ($item) {
                return (int) $item->tanggal->format('d');
            });

        $catatan = BeribadahHabit::where('student_id', $student->id)
            ->whereYear('tanggal', Carbon::parse($bulan)->year)
            ->whereMonth('tanggal', Carbon::parse($bulan)->month)
            ->value('catatan') ?? '';

        if ($request->ajax()) {
            return response()->json([
                'existingData' => $existingData,
                'catatan' => $catatan
            ]);
        }

        return view('jurnal.habits.beribadah', [
            'existingData' => $existingData,
            'catatan' => $catatan
        ]);
    }

    public function storeBeribadah(Request $request)
    {
        $student = auth()->user()->student;
        $bulan = $request->input('bulan');
        $daysInMonth = date('t', strtotime($bulan . '-01'));
        $currentDate = Carbon::now();

        DB::beginTransaction();
        try {
            // Ambil data yang sudah ada sebelum dihapus
            $existingData = BeribadahHabit::where('student_id', $student->id)
                ->whereYear('tanggal', Carbon::parse($bulan)->year)
                ->whereMonth('tanggal', Carbon::parse($bulan)->month)
                ->get()
                ->keyBy(function ($item) {
                    return (int) $item->tanggal->format('d');
                });

            // Delete existing records for this month
            BeribadahHabit::where('student_id', $student->id)
                ->whereYear('tanggal', Carbon::parse($bulan)->year)
                ->whereMonth('tanggal', Carbon::parse($bulan)->month)
                ->delete();

            $hasData = false;
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $tanggal = Carbon::parse($bulan . '-' . str_pad($day, 2, '0', STR_PAD_LEFT));
                
                // Check if any checkbox is checked or keterangan is filled
                $subuh = $request->input("subuh.{$day}", false);
                $dzuhur = $request->input("dzuhur.{$day}", false);
                $ashar = $request->input("ashar.{$day}", false);
                $magrib = $request->input("magrib.{$day}", false);
                $isya = $request->input("isya.{$day}", false);
                $keterangan = $request->input("keterangan.{$day}");

                if ($subuh || $dzuhur || $ashar || $magrib || $isya || $keterangan) {
                    $hasData = true;

                    // Cek apakah sebelumnya sudah selesai
                    $previousStatus = isset($existingData[$day]) ? $existingData[$day]->status : null;
                    
                    // Tentukan status
                    if ($previousStatus === 'selesai') {
                        $status = 'selesai'; // Pertahankan status selesai
                    } elseif ($tanggal->startOfDay()->lt($currentDate->startOfDay())) {
                        $status = 'terlewat';  // Tetap terlewat untuk tanggal yang sudah lewat
                    } elseif ($tanggal->startOfDay()->eq($currentDate->startOfDay())) {
                        $status = 'selesai';   // Selesai hanya untuk hari ini
                    } else {
                        $status = 'akan_datang';
                    }

                    BeribadahHabit::create([
                        'student_id' => $student->id,
                        'tanggal' => $tanggal,
                        'subuh' => $subuh,
                        'dzuhur' => $dzuhur,
                        'ashar' => $ashar,
                        'magrib' => $magrib,
                        'isya' => $isya,
                        'keterangan' => $keterangan,
                        'catatan' => $request->input('catatan'),
                        'status' => $status
                    ]);
                }
            }

            if (!$hasData) {
                DB::rollback();
                return redirect()->back()->with('error', 'Tidak ada data yang diisi.');
            }

            DB::commit();
            return redirect()->back()->with('success', 'Data beribadah berhasil disimpan!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function getBeribadahData(Request $request)
    {
        $bulan = $request->query('bulan');
        [$year, $month] = explode('-', $bulan);
        
        $currentDate = now();
        $daysInMonth = Carbon::createFromDate($year, $month)->daysInMonth;
        $today = $currentDate->day;
        
        // Get existing data
        $existingData = BeribadahHabit::where('student_id', auth()->user()->student->id)
            ->whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month)
            ->get()
            ->keyBy(function($item) {
                return Carbon::parse($item->tanggal)->day;
            });

        $html = '';
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $status = '';
            $targetDate = Carbon::createFromDate($year, $month, $i);
            
            if (isset($existingData[$i])) {
                $status = 'selesai';
            } elseif ($targetDate->lt($currentDate->startOfDay())) {
                $status = 'terlewat';
            } elseif ($targetDate->eq($currentDate->startOfDay())) {
                $status = 'sekarang';
            } else {
                $status = 'akan_datang';
            }

            $isDisabled = $status === 'akan_datang' ? 'disabled' : '';
            $badge = '';
            
            if ($status === 'terlewat') {
                $badge = '<span class="badge bg-danger">Terlewat</span>';
            } elseif ($status === 'akan_datang') {
                $badge = '<span class="badge bg-secondary">Belum <br> Waktunya</span>';
            } elseif ($status === 'selesai') {
                $badge = '<span class="badge bg-success">Selesai</span>';
            }

            $existingRecord = $existingData[$i] ?? null;

            $html .= '
                <tr class="'.$status.'">
                    <td class="tanggal">
                        <div>'.$i.'</div>
                        <div>'.$badge.'</div>
                    </td>
                    <td>
                        <input type="checkbox" class="form-check-input" name="subuh['.$i.']" value="1" '.($existingRecord && $existingRecord->subuh ? 'checked' : '').' '.$isDisabled.'>
                    </td>
                    <td>
                        <input type="checkbox" class="form-check-input" name="dzuhur['.$i.']" value="1" '.($existingRecord && $existingRecord->dzuhur ? 'checked' : '').' '.$isDisabled.'>
                    </td>
                    <td>
                        <input type="checkbox" class="form-check-input" name="ashar['.$i.']" value="1" '.($existingRecord && $existingRecord->ashar ? 'checked' : '').' '.$isDisabled.'>
                    </td>
                    <td>
                        <input type="checkbox" class="form-check-input" name="magrib['.$i.']" value="1" '.($existingRecord && $existingRecord->magrib ? 'checked' : '').' '.$isDisabled.'>
                    </td>
                    <td>
                        <input type="checkbox" class="form-check-input" name="isya['.$i.']" value="1" '.($existingRecord && $existingRecord->isya ? 'checked' : '').' '.$isDisabled.'>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="keterangan['.$i.']" 
                               placeholder="Keterangan..." value="'.($existingRecord ? $existingRecord->keterangan : '').'" '.$isDisabled.'>
                    </td>
                </tr>
            ';
        }

        return response()->json(['html' => $html]);
    }

    public function berolahraga(Request $request)
    {
        $student = auth()->user()->student;
        $bulan = $request->input('bulan', now()->format('Y-m'));
        $tanggal = Carbon::parse($bulan . '-01');
        
        $existingData = BerolahragaHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function ($item) {
                return (int) $item->tanggal->format('d');
            });

        // Update status berdasarkan data yang ada
        foreach ($existingData as $day => $data) {
            $itemDate = Carbon::parse($data->tanggal);
            $currentDate = Carbon::now();

            // Jika sudah ada data dan status sebelumnya 'selesai', pertahankan status
            if (($data->mulai || $data->berakhir || $data->olahraga || $data->keterangan) && $data->status === 'selesai') {
                continue; // Skip update status jika sudah selesai
            }

            // Cek apakah tanggal sudah lewat
            if ($itemDate->startOfDay()->lt($currentDate->startOfDay())) {
                $data->status = 'terlewat';
            } elseif ($itemDate->startOfDay()->eq($currentDate->startOfDay())) {
                if ($data->mulai && $data->berakhir && $data->olahraga) {
                    $data->status = 'selesai';
                } else {
                    $data->status = 'sekarang';
                }
            } else {
                $data->status = 'akan_datang';
            }

            $data->save();
        }

        $latestRecord = BerolahragaHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->latest()
            ->first();

        $catatan = $latestRecord ? $latestRecord->catatan : '';

        if ($request->ajax()) {
            return response()->json([
                'existingData' => $existingData,
                'catatan' => $catatan
            ]);
        }

        return view('jurnal.habits.berolahraga', [
            'existingData' => $existingData,
            'catatan' => $catatan
        ]);
    }

    public function storeBerolahraga(Request $request)
    {
        $request->validate([
            'bulan' => 'required|date_format:Y-m',
            'mulai.*' => 'nullable|date_format:H:i',
            'berakhir.*' => 'nullable|date_format:H:i',
            'olahraga.*' => 'nullable|string|max:255',
            'keterangan.*' => 'nullable|string|max:255',
            'catatan' => 'nullable|string'
        ]);

        $student = auth()->user()->student;
        $bulan = $request->input('bulan');
        $daysInMonth = date('t', strtotime($bulan . '-01'));
        $currentDate = Carbon::now();

        DB::beginTransaction();
        try {
            // Ambil data yang sudah ada sebelum dihapus
            $existingData = BerolahragaHabit::where('student_id', $student->id)
                ->whereYear('tanggal', Carbon::parse($bulan)->year)
                ->whereMonth('tanggal', Carbon::parse($bulan)->month)
                ->get()
                ->keyBy(function ($item) {
                    return (int) $item->tanggal->format('d');
                });

            // Delete existing records for this month
            BerolahragaHabit::where('student_id', $student->id)
                ->whereYear('tanggal', Carbon::parse($bulan)->year)
                ->whereMonth('tanggal', Carbon::parse($bulan)->month)
                ->delete();

            $hasData = false;
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $tanggal = Carbon::parse($bulan . '-' . str_pad($day, 2, '0', STR_PAD_LEFT));
                
                // Check if any data is filled
                $mulai = $request->input("mulai.{$day}");
                $berakhir = $request->input("berakhir.{$day}");
                $olahraga = $request->input("olahraga.{$day}");
                $keterangan = $request->input("keterangan.{$day}");

                if ($mulai || $berakhir || $olahraga || $keterangan) {
                    $hasData = true;

                    // Cek apakah sebelumnya sudah selesai
                    $previousStatus = isset($existingData[$day]) ? $existingData[$day]->status : null;
                    
                    // Tentukan status
                    if ($previousStatus === 'selesai') {
                        $status = 'selesai'; // Pertahankan status selesai
                    } elseif ($tanggal->startOfDay()->lt($currentDate->startOfDay())) {
                        $status = 'terlewat';  // Tetap terlewat untuk tanggal yang sudah lewat
                    } elseif ($tanggal->startOfDay()->eq($currentDate->startOfDay())) {
                        if ($mulai && $berakhir && $olahraga) {
                            $status = 'selesai';   // Selesai hanya untuk hari ini jika lengkap
                        } else {
                            $status = 'sekarang';  // Jika belum lengkap
                        }
                    } else {
                        $status = 'akan_datang';
                    }

                    // Format waktu
                    if ($mulai) {
                        $mulai = Carbon::parse($mulai)->format('H:i:s');
                    }
                    if ($berakhir) {
                        $berakhir = Carbon::parse($berakhir)->format('H:i:s');
                    }

                    BerolahragaHabit::create([
                        'student_id' => $student->id,
                        'tanggal' => $tanggal,
                        'mulai' => $mulai,
                        'berakhir' => $berakhir,
                        'olahraga' => $olahraga,
                        'keterangan' => $keterangan,
                        'catatan' => $request->input('catatan'),
                        'status' => $status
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
                'message' => 'Data berolahraga berhasil disimpan!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getBerolahragaData(Request $request)
    {
        $bulan = $request->query('bulan');
        [$year, $month] = explode('-', $bulan);
        
        $currentDate = now();
        $daysInMonth = Carbon::createFromDate($year, $month)->daysInMonth;
        
        // Get existing data
        $existingData = BerolahragaHabit::where('student_id', auth()->user()->student->id)
            ->whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month)
            ->get()
            ->keyBy(function($item) {
                return Carbon::parse($item->tanggal)->day;
            });

        $formattedData = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $targetDate = Carbon::createFromDate($year, $month, $i);
            
            if (isset($existingData[$i])) {
                $data = $existingData[$i];
                $formattedData[$i] = [
                    'status' => $data->status,
                    'mulai' => $data->mulai ? Carbon::parse($data->mulai)->format('H:i') : '',
                    'berakhir' => $data->berakhir ? Carbon::parse($data->berakhir)->format('H:i') : '',
                    'olahraga' => $data->olahraga,
                    'keterangan' => $data->keterangan
                ];
            } else {
                // Determine status for dates without data
                if ($targetDate->lt($currentDate->startOfDay())) {
                    $status = 'terlewat';
                } elseif ($targetDate->eq($currentDate->startOfDay())) {
                    $status = 'sekarang';
                } else {
                    $status = 'akan_datang';
                }
                
                $formattedData[$i] = [
                    'status' => $status,
                    'mulai' => '',
                    'berakhir' => '',
                    'olahraga' => '',
                    'keterangan' => ''
                ];
            }
        }

        $catatan = BerolahragaHabit::where('student_id', auth()->user()->student->id)
            ->whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month)
            ->value('catatan') ?? '';

        return response()->json([
            'existingData' => $formattedData,
            'catatan' => $catatan
        ]);
    }

    public function makanSehat(Request $request)
    {
        $student = auth()->user()->student;
        $bulan = $request->input('bulan', now()->format('Y-m'));
        $tanggal = Carbon::parse($bulan . '-01');
        
        $existingData = MakanSehatHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function ($item) {
                return (int) $item->tanggal->format('d');
            });

        // Update status berdasarkan data yang ada
        foreach ($existingData as $day => $data) {
            $itemDate = Carbon::parse($data->tanggal);
            $currentDate = Carbon::now();

            // Jika sudah ada data dan status sebelumnya 'selesai', pertahankan status
            if (($data->menu || $data->keterangan) && $data->status === 'selesai') {
                continue; // Skip update status jika sudah selesai
            }

            // Cek apakah tanggal sudah lewat
            if ($itemDate->startOfDay()->lt($currentDate->startOfDay())) {
                $data->status = 'terlewat';
            } elseif ($itemDate->startOfDay()->eq($currentDate->startOfDay())) {
                if ($data->menu || $data->keterangan) {
                    $data->status = 'selesai';
                } else {
                    $data->status = 'sekarang';
                }
            } else {
                $data->status = 'akan_datang';
            }

            $data->save();
        }

        $latestRecord = MakanSehatHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->latest()
            ->first();

        $catatan = $latestRecord ? $latestRecord->catatan : '';

        if ($request->ajax()) {
            return response()->json([
                'existingData' => $existingData,
                'catatan' => $catatan
            ]);
        }

        return view('jurnal.habits.makan-sehat', [
            'existingData' => $existingData,
            'catatan' => $catatan
        ]);
    }

    public function getMakanSehatData(Request $request)
    {
        $bulan = $request->query('bulan');
        [$year, $month] = explode('-', $bulan);
        
        $currentDate = now();
        $daysInMonth = Carbon::createFromDate($year, $month)->daysInMonth;
        
        // Get existing data
        $existingData = MakanSehatHabit::where('student_id', auth()->user()->student->id)
            ->whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month)
            ->get()
            ->keyBy(function($item) {
                return Carbon::parse($item->tanggal)->day;
            });

        $formattedData = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $targetDate = Carbon::createFromDate($year, $month, $i);
            
            if (isset($existingData[$i])) {
                $data = $existingData[$i];
                $formattedData[$i] = [
                    'status' => $data->status,
                    'menu' => $data->menu,
                    'keterangan' => $data->keterangan
                ];
            } else {
                // Determine status for dates without data
                if ($targetDate->lt($currentDate->startOfDay())) {
                    $status = 'terlewat';
                } elseif ($targetDate->eq($currentDate->startOfDay())) {
                    $status = 'sekarang';
                } else {
                    $status = 'akan_datang';
                }
                
                $formattedData[$i] = [
                    'status' => $status,
                    'menu' => '',
                    'keterangan' => ''
                ];
            }
        }

        $catatan = MakanSehatHabit::where('student_id', auth()->user()->student->id)
            ->whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month)
            ->value('catatan') ?? '';

        return response()->json([
            'existingData' => $formattedData,
            'catatan' => $catatan
        ]);
    }

    public function storeMakanSehat(Request $request)
    {
        $request->validate([
            'bulan' => 'required|date_format:Y-m',
            'menu.*' => 'nullable|string|max:255',
            'keterangan.*' => 'nullable|string|max:255',
            'catatan' => 'nullable|string'
        ]);

        $student = auth()->user()->student;
        $bulan = $request->input('bulan');
        $daysInMonth = date('t', strtotime($bulan . '-01'));
        $currentDate = Carbon::now();

        DB::beginTransaction();
        try {
            // Ambil data yang sudah ada sebelum dihapus
            $existingData = MakanSehatHabit::where('student_id', $student->id)
                ->whereYear('tanggal', Carbon::parse($bulan)->year)
                ->whereMonth('tanggal', Carbon::parse($bulan)->month)
                ->get()
                ->keyBy(function ($item) {
                    return (int) $item->tanggal->format('d');
                });

            // Delete existing records for this month
            MakanSehatHabit::where('student_id', $student->id)
                ->whereYear('tanggal', Carbon::parse($bulan)->year)
                ->whereMonth('tanggal', Carbon::parse($bulan)->month)
                ->delete();

            $hasData = false;
            $savedData = [];
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $tanggal = Carbon::parse($bulan . '-' . str_pad($day, 2, '0', STR_PAD_LEFT));
                
                // Check if any data is filled
                $menu = $request->input("menu.{$day}");
                $keterangan = $request->input("keterangan.{$day}");

                if ($menu || $keterangan) {
                    $hasData = true;

                    // Cek apakah sebelumnya sudah selesai
                    $previousStatus = isset($existingData[$day]) ? $existingData[$day]->status : null;
                    
                    // Tentukan status
                    if ($previousStatus === 'selesai') {
                        $status = 'selesai'; // Pertahankan status selesai
                    } elseif ($tanggal->startOfDay()->lt($currentDate->startOfDay())) {
                        $status = 'terlewat';  // Tetap terlewat untuk tanggal yang sudah lewat
                    } elseif ($tanggal->startOfDay()->eq($currentDate->startOfDay())) {
                        if ($menu && $keterangan) {
                            $status = 'selesai';   // Selesai jika lengkap
                        } else {
                            $status = 'sekarang';  // Jika belum lengkap
                        }
                    } else {
                        $status = 'akan_datang';
                    }

                    $record = MakanSehatHabit::create([
                        'student_id' => $student->id,
                        'tanggal' => $tanggal,
                        'menu' => $menu,
                        'keterangan' => $keterangan,
                        'catatan' => $request->input('catatan'),
                        'status' => $status
                    ]);

                    $savedData[$day] = [
                        'status' => $status,
                        'menu' => $menu,
                        'keterangan' => $keterangan
                    ];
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
                'message' => 'Data makan sehat berhasil disimpan!',
                'data' => [
                    'existingData' => $savedData,
                    'catatan' => $request->input('catatan')
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error in storeMakanSehat: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function bermasyarakat(Request $request)
    {
        $student = auth()->user()->student;
        $bulan = $request->input('bulan', now()->format('Y-m'));
        $tanggal = Carbon::parse($bulan . '-01');
        
        $existingData = BermasyarakatHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function ($item) {
                return (int) $item->tanggal->format('d');
            });

        // Update status berdasarkan data yang ada
        foreach ($existingData as $day => $data) {
            $itemDate = Carbon::parse($data->tanggal);
            $currentDate = Carbon::now();

            // Jika sudah ada data dan status sebelumnya 'selesai', pertahankan status
            if (($data->kegiatan || $data->perasaan || $data->keterangan) && $data->status === 'selesai') {
                continue; // Skip update status jika sudah selesai
            }

            // Cek apakah tanggal sudah lewat
            if ($itemDate->startOfDay()->lt($currentDate->startOfDay())) {
                $data->status = 'terlewat';
            } elseif ($itemDate->startOfDay()->eq($currentDate->startOfDay())) {
                if ($data->kegiatan || $data->perasaan || $data->keterangan) {
                    $data->status = 'selesai';
                } else {
                    $data->status = 'sekarang';
                }
            } else {
                $data->status = 'akan_datang';
            }

            $data->save();
        }

        $latestRecord = BermasyarakatHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->latest()
            ->first();

        $catatan = $latestRecord ? $latestRecord->catatan : '';

        if ($request->ajax()) {
            return response()->json([
                'existingData' => $existingData,
                'catatan' => $catatan
            ]);
        }

        return view('jurnal.habits.bermasyarakat', [
            'existingData' => $existingData,
            'catatan' => $catatan
        ]);
    }

    public function storeBermasyarakat(Request $request)
    {
        $student = auth()->user()->student;
        $bulan = $request->input('bulan');
        $daysInMonth = date('t', strtotime($bulan . '-01'));
        $currentDate = Carbon::now();

        DB::beginTransaction();
        try {
            // Ambil data yang sudah ada sebelum dihapus
            $existingData = BermasyarakatHabit::where('student_id', $student->id)
                ->whereYear('tanggal', Carbon::parse($bulan)->year)
                ->whereMonth('tanggal', Carbon::parse($bulan)->month)
                ->get()
                ->keyBy(function ($item) {
                    return (int) $item->tanggal->format('d');
                });

            // Delete existing records for this month
            BermasyarakatHabit::where('student_id', $student->id)
                ->whereYear('tanggal', Carbon::parse($bulan)->year)
                ->whereMonth('tanggal', Carbon::parse($bulan)->month)
                ->delete();

            $hasData = false;
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $tanggal = Carbon::parse($bulan . '-' . str_pad($day, 2, '0', STR_PAD_LEFT));
                
                // Check if any data is filled
                $kegiatan = $request->input("kegiatan.{$day}");
                $perasaan = $request->input("perasaan.{$day}");
                $keterangan = $request->input("keterangan.{$day}");

                if ($kegiatan || $perasaan || $keterangan) {
                    $hasData = true;

                    // Cek apakah sebelumnya sudah selesai
                    $previousStatus = isset($existingData[$day]) ? $existingData[$day]->status : null;
                    
                    // Tentukan status
                    if ($previousStatus === 'selesai') {
                        $status = 'selesai'; // Pertahankan status selesai
                    } elseif ($tanggal->startOfDay()->lt($currentDate->startOfDay())) {
                        $status = 'terlewat';  // Tetap terlewat untuk tanggal yang sudah lewat
                    } elseif ($tanggal->startOfDay()->eq($currentDate->startOfDay())) {
                        if ($kegiatan || $perasaan || $keterangan) {
                            $status = 'selesai';   // Selesai jika ada data
                        } else {
                            $status = 'sekarang';  // Jika tidak ada data
                        }
                    } else {
                        $status = 'akan_datang';
                    }

                    BermasyarakatHabit::create([
                        'student_id' => $student->id,
                        'tanggal' => $tanggal,
                        'kegiatan' => $kegiatan,
                        'perasaan' => $perasaan,
                        'keterangan' => $keterangan,
                        'catatan' => $request->input('catatan'),
                        'status' => $status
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
                'message' => 'Data bermasyarakat berhasil disimpan!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function tidurCepat(Request $request)
    {
        $student = auth()->user()->student;
        $bulan = $request->input('bulan', now()->format('Y-m'));
        $tanggal = Carbon::parse($bulan . '-01');
        
        $existingData = TidurCepatHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->get()
            ->keyBy(function ($item) {
                return (int) $item->tanggal->format('d');
            });

        // Update status berdasarkan data yang ada
        foreach ($existingData as $day => $data) {
            $itemDate = Carbon::parse($data->tanggal);
            $currentDate = Carbon::now();

            // Jika sudah ada data dan status sebelumnya 'selesai', pertahankan status
            if (($data->mulai || $data->berakhir || $data->keterangan) && $data->status === 'selesai') {
                continue; // Skip update status jika sudah selesai
            }

            // Cek apakah tanggal sudah lewat
            if ($itemDate->startOfDay()->lt($currentDate->startOfDay())) {
                $data->status = 'terlewat';
            } elseif ($itemDate->startOfDay()->eq($currentDate->startOfDay())) {
                if ($data->mulai && $data->berakhir) {
                    $data->status = 'selesai';
                } else {
                    $data->status = 'sekarang';
                }
            } else {
                $data->status = 'akan_datang';
            }
        }

        $latestRecord = TidurCepatHabit::where('student_id', $student->id)
            ->whereYear('tanggal', $tanggal->year)
            ->whereMonth('tanggal', $tanggal->month)
            ->latest()
            ->first();

        $catatan = $latestRecord ? $latestRecord->catatan : '';

        // Jika request AJAX, kembalikan response JSON
        if ($request->ajax()) {
            $formattedData = [];
            foreach ($existingData as $day => $data) {
                $formattedData[$day] = [
                    'status' => $data->status,
                    'mulai' => $data->mulai ? Carbon::parse($data->mulai)->format('H:i') : '',
                    'berakhir' => $data->berakhir ? Carbon::parse($data->berakhir)->format('H:i') : '',
                    'keterangan' => $data->keterangan
                ];
            }
            
            return response()->json([
                'success' => true,
                'existingData' => $formattedData,
                'catatan' => $catatan
            ]);
        }

        return view('jurnal.habits.tidur-cepat', [
            'existingData' => $existingData,
            'catatan' => $catatan
        ]);
    }

    public function storeTidurCepat(Request $request)
    {
        $student = auth()->user()->student;
        $bulan = $request->input('bulan');
        $daysInMonth = date('t', strtotime($bulan . '-01'));
        $currentDate = Carbon::now();

        DB::beginTransaction();
        try {
            // Ambil data yang sudah ada sebelum dihapus
            $existingData = TidurCepatHabit::where('student_id', $student->id)
                ->whereYear('tanggal', Carbon::parse($bulan)->year)
                ->whereMonth('tanggal', Carbon::parse($bulan)->month)
                ->get()
                ->keyBy(function ($item) {
                    return (int) $item->tanggal->format('d');
                });

            // Delete existing records for this month
            TidurCepatHabit::where('student_id', $student->id)
                ->whereYear('tanggal', Carbon::parse($bulan)->year)
                ->whereMonth('tanggal', Carbon::parse($bulan)->month)
                ->delete();

            $hasData = false;
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $tanggal = Carbon::parse($bulan . '-' . str_pad($day, 2, '0', STR_PAD_LEFT));
                
                // Check if any data is filled
                $mulai = $request->input("mulai.{$day}");
                $berakhir = $request->input("berakhir.{$day}");
                $keterangan = $request->input("keterangan.{$day}");

                if ($mulai || $berakhir || $keterangan) {
                    $hasData = true;

                    // Cek apakah sebelumnya sudah selesai
                    $previousStatus = isset($existingData[$day]) ? $existingData[$day]->status : null;
                    
                    // Tentukan status
                    if ($previousStatus === 'selesai') {
                        $status = 'selesai'; // Pertahankan status selesai
                    } elseif ($tanggal->startOfDay()->lt($currentDate->startOfDay())) {
                        $status = 'terlewat';  // Tetap terlewat untuk tanggal yang sudah lewat
                    } elseif ($tanggal->startOfDay()->eq($currentDate->startOfDay())) {
                        if ($mulai && $berakhir) {
                            $status = 'selesai';  
                        } else {
                            $status = 'sekarang';
                        }
                    } else {
                        $status = 'akan_datang';
                    }

                    TidurCepatHabit::create([
                        'student_id' => $student->id,
                        'tanggal' => $tanggal,
                        'mulai' => $mulai ? Carbon::parse($mulai)->format('H:i:s') : null,
                        'berakhir' => $berakhir ? Carbon::parse($berakhir)->format('H:i:s') : null,
                        'keterangan' => $keterangan,
                        'catatan' => $request->input('catatan'),
                        'status' => $status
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
                'message' => 'Data tidur cepat berhasil disimpan!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getUncompletedHabits()
    {
        try {
            $student = auth()->user()->student;
            $today = now()->format('Y-m-d');
            
            $uncompletedHabits = [];
            
            // Cek Bangun Pagi
            $bangunPagi = BangunPagi::where('student_id', $student->id)
                ->whereDate('tanggal', $today)
                ->first();
            if (!$bangunPagi || $bangunPagi->status !== 'selesai') {
                $uncompletedHabits[] = 'Bangun Pagi';
            }
            
            // Cek Beribadah
            $beribadah = BeribadahHabit::where('student_id', $student->id)
                ->whereDate('tanggal', $today)
                ->first();
            if (!$beribadah || $beribadah->status !== 'selesai') {
                $uncompletedHabits[] = 'Beribadah';
            }
            
            // Cek Berolahraga
            $olahraga = BerolahragaHabit::where('student_id', $student->id)
                ->whereDate('tanggal', $today)
                ->first();
            if (!$olahraga || $olahraga->status !== 'selesai') {
                $uncompletedHabits[] = 'Berolahraga';
            }
            
            // Cek Makan Sehat
            $makanSehat = MakanSehatHabit::where('student_id', $student->id)
                ->whereDate('tanggal', $today)
                ->first();
            if (!$makanSehat || $makanSehat->status !== 'selesai') {
                $uncompletedHabits[] = 'Makan Sehat';
            }
            
            // Cek Tidur Cepat
            $tidurCepat = TidurCepatHabit::where('student_id', $student->id)
                ->whereDate('tanggal', $today)
                ->first();
            if (!$tidurCepat || $tidurCepat->status !== 'selesai') {
                $uncompletedHabits[] = 'Tidur Cepat';
            }

            // Cek Bermasyarakat
            $bermasyarakat = BermasyarakatHabit::where('student_id', $student->id)
                ->whereDate('tanggal', $today)
                ->first();
            if (!$bermasyarakat || $bermasyarakat->status !== 'selesai') {
                $uncompletedHabits[] = 'Bermasyarakat';
            }

            // Tambahkan log untuk debugging
            \Log::info('Uncompleted Habits for student ' . $student->id, [
                'date' => $today,
                'uncompleted' => $uncompletedHabits,
                'bermasyarakat_status' => $bermasyarakat ? $bermasyarakat->status : 'no_data'
            ]);
            
            return $uncompletedHabits;
        } catch (\Exception $e) {
            \Log::error('Error in getUncompletedHabits: ' . $e->getMessage());
            return ['Error: Tidak dapat mengambil data habits'];
        }
    }

    public function getCompletedHabits()
    {
        try {
            $student = auth()->user()->student;
            $today = now()->format('Y-m-d');
            
            $completedHabits = [];
            
            // Cek Bangun Pagi
            $bangunPagi = BangunPagi::where('student_id', $student->id)
                ->whereDate('tanggal', $today)
                ->first();
            if ($bangunPagi && $bangunPagi->status === 'selesai') {
                $completedHabits[] = 'Bangun Pagi';
            }
            
            // Cek Beribadah
            $beribadah = BeribadahHabit::where('student_id', $student->id)
                ->whereDate('tanggal', $today)
                ->first();
            if ($beribadah && $beribadah->status === 'selesai') {
                $completedHabits[] = 'Beribadah';
            }
            
            // Cek Berolahraga
            $olahraga = BerolahragaHabit::where('student_id', $student->id)
                ->whereDate('tanggal', $today)
                ->first();
            if ($olahraga && $olahraga->status === 'selesai') {
                $completedHabits[] = 'Berolahraga';
            }
            
            // Cek Makan Sehat
            $makanSehat = MakanSehatHabit::where('student_id', $student->id)
                ->whereDate('tanggal', $today)
                ->first();
            if ($makanSehat && $makanSehat->status === 'selesai') {
                $completedHabits[] = 'Makan Sehat';
            }
            
            // Cek Tidur Cepat
            $tidurCepat = TidurCepatHabit::where('student_id', $student->id)
                ->whereDate('tanggal', $today)
                ->first();
            if ($tidurCepat && $tidurCepat->status === 'selesai') {
                $completedHabits[] = 'Tidur Cepat';
            }

            // Cek Bermasyarakat
            $bermasyarakat = BermasyarakatHabit::where('student_id', $student->id)
                ->whereDate('tanggal', $today)
                ->first();
            if ($bermasyarakat && $bermasyarakat->status === 'selesai') {
                $completedHabits[] = 'Bermasyarakat';
            }

            return $completedHabits;
        } catch (\Exception $e) {
            \Log::error('Error in getCompletedHabits: ' . $e->getMessage());
            return ['Error: Tidak dapat mengambil data habits'];
        }
    }
}
