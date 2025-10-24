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
        <p>Periode: {{ Carbon\Carbon::createFromFormat('Y-m', $bulan)->format('F Y') }}</p>
    </div>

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
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daysInMonth as $day)
                        @php
                            $currentDate = $day->format('Y-m-d 00:00:00');
                            $data = isset($bangunPagi[$currentDate]) ? $bangunPagi[$currentDate] : null;
                        @endphp
                        <tr>
                            <td>{{ $day->format('d/m/Y') }}</td>
                            <td>{{ $data ? ($data->waktu ? Carbon\Carbon::parse($data->waktu)->format('H:i') : '-') : '-' }}</td>
                            <td>{{ $data ? ucfirst($data->status) : 'Belum diisi' }}</td>
                            <td>{{ $data ? ($data->keterangan ?: '-') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="section-title">Data Kebiasaan Beribadah</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Ibadah</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daysInMonth as $day)
                        @php
                            $currentDate = $day->format('Y-m-d 00:00:00');
                            $data = isset($beribadah[$currentDate]) ? $beribadah[$currentDate] : null;
                        @endphp
                        <tr>
                            <td>{{ $day->format('d/m/Y') }}</td>
                            <td>
                                @if($data)
                                    @php
                                        $shalat = [];
                                        if($data->subuh) $shalat[] = 'Subuh';
                                        if($data->dzuhur) $shalat[] = 'Dzuhur';
                                        if($data->ashar) $shalat[] = 'Ashar';
                                        if($data->magrib) $shalat[] = 'Magrib';
                                        if($data->isya) $shalat[] = 'Isya';
                                    @endphp
                                    {{ !empty($shalat) ? implode(', ', $shalat) : '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $data ? ucfirst($data->status) : 'Belum diisi' }}</td>
                            <td>{{ $data ? ($data->keterangan ?: '-') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="section-title">Data Kebiasaan Berolahraga (Rumah)</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Olahraga</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daysInMonth as $day)
                        @php
                            $currentDate = $day->format('Y-m-d 00:00:00');
                            $data = isset($berolahragaRumah[$currentDate]) ? $berolahragaRumah[$currentDate] : null;
                        @endphp
                        <tr>
                            <td>{{ $day->format('d/m/Y') }}</td>
                            <td>
                                @if($data)
                                    {{ $data->mulai ? Carbon\Carbon::parse($data->mulai)->format('H:i') : '-' }} -
                                    {{ $data->berakhir ? Carbon\Carbon::parse($data->berakhir)->format('H:i') : '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $data ? ($data->olahraga ?: '-') : '-' }}</td>
                            <td>{{ $data ? ucfirst($data->status) : 'Belum diisi' }}</td>
                            <td>{{ $data ? ($data->keterangan ?: '-') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="section-title">Data Kebiasaan Berolahraga (Sekolah)</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Olahraga</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daysInMonth as $day)
                        @php
                            $currentDate = $day->format('Y-m-d 00:00:00');
                            $data = isset($berolahragaSekolah[$currentDate]) ? $berolahragaSekolah[$currentDate] : null;
                        @endphp
                        <tr>
                            <td>{{ $day->format('d/m/Y') }}</td>
                            <td>
                                @if($data)
                                    {{ $data->mulai ? Carbon\Carbon::parse($data->mulai)->format('H:i') : '-' }} -
                                    {{ $data->berakhir ? Carbon\Carbon::parse($data->berakhir)->format('H:i') : '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $data ? ($data->olahraga ?: '-') : '-' }}</td>
                            <td>{{ $data ? ucfirst($data->status) : 'Belum diisi' }}</td>
                            <td>{{ $data ? ($data->keterangan ?: '-') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="section-title">Data Kebiasaan Bermasyarakat</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daysInMonth as $day)
                        @php
                            $currentDate = $day->format('Y-m-d 00:00:00');
                            $data = isset($bermasyarakat[$currentDate]) ? $bermasyarakat[$currentDate] : null;
                        @endphp
                        <tr>
                            <td>{{ $day->format('d/m/Y') }}</td>
                            <td>{{ $data ? ($data->kegiatan ?: '-') : '-' }}</td>
                            <td>{{ $data ? ucfirst($data->status) : 'Belum diisi' }}</td>
                            <td>{{ $data ? ($data->keterangan ?: '-') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="section-title">Data Kebiasaan Makan Sehat (Rumah)</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Menu</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daysInMonth as $day)
                        @php
                            $currentDate = $day->format('Y-m-d 00:00:00');
                            $data = isset($makanSehatRumah[$currentDate]) ? $makanSehatRumah[$currentDate] : null;
                        @endphp
                        <tr>
                            <td>{{ $day->format('d/m/Y') }}</td>
                            <td>{{ $data ? ($data->menu ?: '-') : '-' }}</td>
                            <td>{{ $data ? ucfirst($data->status) : 'Belum diisi' }}</td>
                            <td>{{ $data ? ($data->keterangan ?: '-') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="section-title">Data Kebiasaan Makan Sehat (Sekolah)</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Menu</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daysInMonth as $day)
                        @php
                            $currentDate = $day->format('Y-m-d 00:00:00');
                            $data = isset($makanSehatSekolah[$currentDate]) ? $makanSehatSekolah[$currentDate] : null;
                        @endphp
                        <tr>
                            <td>{{ $day->format('d/m/Y') }}</td>
                            <td>{{ $data ? ($data->menu ?: '-') : '-' }}</td>
                            <td>{{ $data ? ucfirst($data->status) : 'Belum diisi' }}</td>
                            <td>{{ $data ? ($data->keterangan ?: '-') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="section-title">Data Kebiasaan Tidur Cepat</div>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Mulai</th>
                        <th>Berakhir</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daysInMonth as $day)
                        @php
                            $currentDate = $day->format('Y-m-d 00:00:00');
                            $data = isset($tidurCepat[$currentDate]) ? $tidurCepat[$currentDate] : null;
                        @endphp
                        <tr>
                            <td>{{ $day->format('d/m/Y') }}</td>
                            <td>{{ $data ? ($data->mulai ? Carbon\Carbon::parse($data->mulai)->format('H:i') : '-') : '-' }}</td>
                            <td>{{ $data ? ($data->berakhir ? Carbon\Carbon::parse($data->berakhir)->format('H:i') : '-') : '-' }}</td>
                            <td>{{ $data ? ucfirst($data->status) : 'Belum diisi' }}</td>
                            <td>{{ $data ? ($data->keterangan ?: '-') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
