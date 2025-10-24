<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Jurnal Semua Siswa</title>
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
        <h1>Data Jurnal Semua Siswa</h1>
        <p>Tanggal: {{ now()->format('d F Y') }}</p>
    </div>

    @foreach($students as $student)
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
            <div class="section-title">Data Kebiasaan</div>
            <table>
                <thead>
                    <tr>
                        <th>Kebiasaan</th>
                        <th>Total Selesai</th>
                        <th>Total Terlewat</th>
                        <th>Total Belum Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Bangun Pagi</td>
                        <td>{{ $student->bangunPagi->where('status', 'selesai')->count() }}</td>
                        <td>{{ $student->bangunPagi->where('status', 'terlewat')->count() }}</td>
                        <td>{{ $student->bangunPagi->where('status', 'belum_selesai')->count() }}</td>
                    </tr>
                    <tr>
                        <td>Beribadah</td>
                        <td>{{ $student->beribadah->where('status', 'selesai')->count() }}</td>
                        <td>{{ $student->beribadah->where('status', 'terlewat')->count() }}</td>
                        <td>{{ $student->beribadah->where('status', 'belum_selesai')->count() }}</td>
                    </tr>
                    <tr>
                        <td>Berolahraga</td>
                        <td>{{ $student->berolahraga->where('status', 'selesai')->count() }}</td>
                        <td>{{ $student->berolahraga->where('status', 'terlewat')->count() }}</td>
                        <td>{{ $student->berolahraga->where('status', 'belum_selesai')->count() }}</td>
                    </tr>
                    <tr>
                        <td>Bermasyarakat</td>
                        <td>{{ $student->bermasyarakat->where('status', 'selesai')->count() }}</td>
                        <td>{{ $student->bermasyarakat->where('status', 'terlewat')->count() }}</td>
                        <td>{{ $student->bermasyarakat->where('status', 'belum_selesai')->count() }}</td>
                    </tr>
                    <tr>
                        <td>Makan Sehat</td>
                        <td>{{ $student->makanSehat->where('status', 'selesai')->count() }}</td>
                        <td>{{ $student->makanSehat->where('status', 'terlewat')->count() }}</td>
                        <td>{{ $student->makanSehat->where('status', 'belum_selesai')->count() }}</td>
                    </tr>
                    <tr>
                        <td>Tidur Cepat</td>
                        <td>{{ $student->tidurCepat->where('status', 'selesai')->count() }}</td>
                        <td>{{ $student->tidurCepat->where('status', 'terlewat')->count() }}</td>
                        <td>{{ $student->tidurCepat->where('status', 'belum_selesai')->count() }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    @if(!$loop->last)
        <div style="page-break-after: always;"></div>
    @endif
    @endforeach
</body>
</html>
