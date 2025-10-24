<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Jurnal Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
        }
        .student-info {
            margin-bottom: 15px;
            page-break-inside: avoid;
        }
        .habit-data {
            margin-left: 20px;
        }
        .section-title {
            font-weight: bold;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Data Jurnal Siswa</h1>
        <p>Tanggal: {{ now()->format('d F Y') }}</p>
    </div>

    @foreach($students as $student)
    @if($student->user)
    <div class="student-info">
        <table>
            <tr>
                <th width="20%">Nama Siswa</th>
                <td>{{ $student->user->name }}</td>
            </tr>
            <tr>
                <th>Kelas</th>
                <td>{{ $student->user->kelas }}</td>
            </tr>
        </table>

        <div class="habit-data">
            <div class="section-title">Data Kebiasaan Bangun Pagi</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($student->bangunPagi->sortBy('tanggal') as $habit)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($habit->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $habit->waktu ? \Carbon\Carbon::parse($habit->waktu)->format('H:i') : '-' }}</td>
                        <td>{{ $habit->keterangan ?: '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="section-title">Data Kebiasaan Beribadah</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($student->beribadah->sortBy('tanggal') as $habit)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($habit->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $habit->waktu ? \Carbon\Carbon::parse($habit->waktu)->format('H:i') : '-' }}</td>
                        <td>{{ $habit->keterangan ?: '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="section-title">Data Kebiasaan Berolahraga</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Mulai</th>
                        <th>Berakhir</th>
                        <th>Olahraga</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($student->berolahraga->sortBy('tanggal') as $habit)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($habit->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $habit->mulai ? \Carbon\Carbon::parse($habit->mulai)->format('H:i') : '-' }}</td>
                        <td>{{ $habit->berakhir ? \Carbon\Carbon::parse($habit->berakhir)->format('H:i') : '-' }}</td>
                        <td>{{ $habit->olahraga ?: '-' }}</td>
                        <td>{{ $habit->keterangan ?: '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="section-title">Data Kebiasaan Bermasyarakat</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($student->bermasyarakat->sortBy('tanggal') as $habit)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($habit->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $habit->kegiatan ?: '-' }}</td>
                        <td>{{ $habit->keterangan ?: '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="section-title">Data Kebiasaan Makan Sehat</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Menu</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($student->makanSehat->sortBy('tanggal') as $habit)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($habit->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $habit->menu ?: '-' }}</td>
                        <td>{{ $habit->keterangan ?: '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="section-title">Data Kebiasaan Tidur Cepat</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($student->tidurCepat->sortBy('tanggal') as $habit)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($habit->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ $habit->waktu ? \Carbon\Carbon::parse($habit->waktu)->format('H:i') : '-' }}</td>
                        <td>{{ $habit->keterangan ?: '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(!$loop->last)
        <div style="page-break-after: always;"></div>
    @endif
    @endif
    @endforeach
</body>
</html>
