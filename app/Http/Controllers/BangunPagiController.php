<?php

namespace App\Http\Controllers;

use App\Models\BangunPagi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BangunPagiController extends Controller
{
    public function index()
    {
        return view('jurnal.habits.bangun-pagi');
    }

    public function store(Request $request)
    {
        $student = Auth::user()->student;
        $bulan = $request->input('bulan');
        $waktu = $request->input('waktu');
        $keterangan = $request->input('keterangan');
        $catatan = $request->input('catatan');

        // Simpan data untuk setiap hari dalam bulan
        foreach ($waktu as $tanggal => $jam) {
            if (!empty($jam)) {
                BangunPagi::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'tanggal' => date('Y-m-d', strtotime("$bulan-$tanggal")),
                    ],
                    [
                        'waktu' => $jam,
                        'keterangan' => $keterangan[$tanggal] ?? null,
                        'catatan' => $catatan,
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Data bangun pagi berhasil disimpan!');
    }
}
