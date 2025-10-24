<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Semester {{ $student->name }} - Tahun Ajaran {{ $academic_year }}</title>
    <style>
        @page {
            size: portrait;
            margin: 2cm;
        }
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .student-info {
            margin-bottom: 20px;
        }
        .table-container {
            width: 100%;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f5f5f5;
        }
        .habit-name {
            text-align: left;
            font-weight: bold;
        }
        .status-sudah {
            color: #4CAF50;
            font-weight: bold;
            background-color: #E8F5E9;
        }
        .status-belum {
            color: #f44336;
            font-weight: bold;
            background-color: #FFEBEE;
        }
        .status-none {
            color: #9E9E9E;
            background-color: #F5F5F5;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        .legend {
            margin: 20px 0;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .legend-item {
            display: inline-block;
            margin-right: 20px;
        }
        .legend-color {
            display: inline-block;
            width: 20px;
            height: 20px;
            margin-right: 5px;
            vertical-align: middle;
        }
        .legend-green {
            background-color: #E8F5E9;
            border: 1px solid #4CAF50;
        }
        .legend-red {
            background-color: #FFEBEE;
            border: 1px solid #f44336;
        }
        .legend-gray {
            background-color: #F5F5F5;
            border: 1px solid #9E9E9E;
        }
        .semester-info {
            margin: 20px 0;
            padding: 10px;
            background-color: #FFF3E0;
            border-radius: 4px;
            text-align: center;
            font-weight: bold;
            color: #FF9800;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Semester Tujuh Kebiasaan Anak Indonesia Hebat</h2>
        <h3>Tahun Ajaran {{ $academic_year }}</h3>
    </div>

    <div class="student-info">
        <p><strong>Nama Siswa:</strong> {{ $student->name }}</p>
        <p><strong>Kelas:</strong> {{ $student->kelas }}</p>
    </div>

    <div class="semester-info">
        Semester {{ $semester }}
    </div>

    <div class="legend">
        <div class="legend-item">
            <div class="legend-color legend-green"></div>
            <span>Sudah Terbiasa (&check;)</span>
        </div>
        <div class="legend-item">
            <div class="legend-color legend-red"></div>
            <span>Belum Terbiasa (&times;)</span>
        </div>
        <div class="legend-item">
            <div class="legend-color legend-gray"></div>
            <span>Belum Ada Data (-)</span>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No.</th>
                    <th>Tujuh Kebiasaan Anak Indonesia Hebat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($habits as $index => $habit)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="habit-name">{{ $habit }}</td>
                        <td class="status-{{ $report && isset($report->habits[$index]) ? $report->habits[$index] : 'none' }}">
                            @if($report && isset($report->habits[$index]))
                                @if($report->habits[$index] === 'sudah')
                                    &check;
                                @elseif($report->habits[$index] === 'belum')
                                    &times;
                                @endif
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
