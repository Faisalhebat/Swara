<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WeeklyAttendanceExport implements FromCollection, ShouldAutoSize, WithHeadings, WithStyles, WithTitle
{
    public function __construct(
        protected Collection $sessions,
        protected Collection $members,
        protected Collection $attendancesBySessionAndMember,
        protected Carbon $weekStart,
        protected Carbon $weekEnd
    ) {}

    public function collection(): Collection
    {
        $statusLabels = [
            'present' => 'Hadir',
            'sick' => 'Sakit',
            'permitted' => 'Izin',
            'dispensation' => 'Dispen',
            'absent' => 'Alpa',
        ];

        $rows = collect();

        foreach ($this->members as $index => $member) {
            $row = [
                $index + 1,
                $member->user?->name ?? '-',
                $member->student_number ?? '-',
                $member->class ?? '-',
                $member->group?->name ?? '-',
            ];

            $presentCount = 0;
            $notesList = [];

            foreach ($this->sessions as $session) {
                if ($session->status === 'holiday') {
                    $row[] = 'Libur';

                    continue;
                }
                if ($session->status === 'no_activity') {
                    $row[] = 'Tidak Ada Kegiatan';

                    continue;
                }

                $attendance = $this->attendancesBySessionAndMember->get($session->id.'_'.$member->id);
                if ($attendance) {
                    $row[] = $statusLabels[$attendance->status] ?? $attendance->status;
                    if ($attendance->status === 'present') {
                        $presentCount++;
                    }
                    if (! empty($attendance->notes)) {
                        $notesList[] = $session->practice_date->format('d/m').': '.$attendance->notes;
                    }
                } else {
                    $row[] = 'Belum dicatat';
                }
            }

            $row[] = $presentCount;
            $row[] = implode('; ', $notesList) ?: '-';

            $rows->push($row);
        }

        return $rows;
    }

    public function headings(): array
    {
        $headings = ['No', 'Nama Anggota', 'NIS', 'Kelas', 'Kelompok'];

        foreach ($this->sessions as $session) {
            $headings[] = $session->title.' ('.$session->practice_date->format('d/m/Y').')';
        }

        $headings[] = 'Total Hadir';
        $headings[] = 'Catatan';

        return $headings;
    }

    public function title(): string
    {
        return 'Absensi '.$this->weekStart->format('d-m').' sd '.$this->weekEnd->format('d-m');
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
