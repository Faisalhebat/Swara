<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Absensi Mingguan — Swara</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #2c2824;
        }
        .header {
            border-bottom: 2px solid #6f4e37;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }
        .header h1 {
            margin: 0 0 4px 0;
            font-size: 16px;
            color: #6f4e37;
        }
        .meta {
            font-size: 10px;
            color: #5c534a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #d9d0c5;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f5f0e8;
            color: #3a342e;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .badge-hadir { color: #155724; font-weight: bold; }
        .badge-sakit { color: #856404; font-weight: bold; }
        .badge-izin { color: #004085; font-weight: bold; }
        .badge-dispen { color: #0c5460; font-weight: bold; }
        .badge-alpa { color: #721c24; font-weight: bold; }
        .summary-box {
            margin-top: 14px;
            padding: 8px 10px;
            background-color: #f8f4ec;
            border: 1px solid #e8e1d7;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Swara — Laporan Absensi Latihan Mingguan</h1>
        <div class="meta">
            Periode Minggu: {{ $weekStart->translatedFormat('d F Y') }} s.d. {{ $weekEnd->translatedFormat('d F Y') }}
            &bull; Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }} WIB
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 28px;">No</th>
                <th>Nama Anggota</th>
                <th>NIS</th>
                <th>Kelas</th>
                <th>Kelompok</th>
                @foreach ($sessions as $session)
                    <th class="text-center">
                        {{ $session->title }}<br>
                        <small>{{ $session->practice_date->format('d/m/Y') }}</small>
                    </th>
                @endforeach
                <th class="text-center" style="width: 55px;">Total Hadir</th>
            </tr>
        </thead>
        <tbody>
            @php
                $statusLabels = [
                    'present' => ['label' => 'Hadir', 'class' => 'badge-hadir'],
                    'sick' => ['label' => 'Sakit', 'class' => 'badge-sakit'],
                    'permitted' => ['label' => 'Izin', 'class' => 'badge-izin'],
                    'dispensation' => ['label' => 'Dispen', 'class' => 'badge-dispen'],
                    'absent' => ['label' => 'Alpa', 'class' => 'badge-alpa'],
                ];
            @endphp
            @forelse ($members as $index => $member)
                @php $presentCount = 0; @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $member->user?->name ?? '-' }}</td>
                    <td>{{ $member->student_number ?? '-' }}</td>
                    <td>{{ $member->class ?? '-' }}</td>
                    <td>{{ $member->group?->name ?? '-' }}</td>
                    @foreach ($sessions as $session)
                        <td class="text-center">
                            @if ($session->status === 'holiday')
                                <span>Libur</span>
                            @elseif ($session->status === 'no_activity')
                                <span>Tidak Ada Kegiatan</span>
                            @else
                                @php $att = $attendancesBySessionAndMember->get($session->id . '_' . $member->id); @endphp
                                @if ($att)
                                    @php
                                        if ($att->status === 'present') {
                                            $presentCount++;
                                        }
                                        $info = $statusLabels[$att->status] ?? ['label' => $att->status, 'class' => ''];
                                    @endphp
                                    <span class="{{ $info['class'] }}">{{ $info['label'] }}</span>
                                @else
                                    <span>-</span>
                                @endif
                            @endif
                        </td>
                    @endforeach
                    <td class="text-center"><strong>{{ $presentCount }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 6 + $sessions->count() }}" class="text-center">Tidak ada data anggota aktif.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-box">
        <strong>Jadwal Sesi pada Minggu Ini:</strong>
        @foreach ($sessions as $session)
            <div>
                &bull; {{ $session->practice_date->translatedFormat('l, d F Y') }} — {{ $session->title }}
                @if ($session->status === 'holiday')
                    (<strong>Libur</strong>)
                @elseif ($session->status === 'no_activity')
                    (<strong>Tidak Ada Kegiatan</strong>)
                @endif
            </div>
        @endforeach
    </div>
</body>
</html>
