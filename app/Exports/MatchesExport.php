<?php

namespace App\Exports;

use App\Models\MatchModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MatchesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private int $row = 0;

    public function collection()
    {
        return MatchModel::with(['teamA', 'teamB'])
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam', 'asc')
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'Jam (WIB)', 'Kategori', 'Tim A', 'Skor Tim A', 'Skor Tim B', 'Tim B', 'Lokasi', 'Status'];
    }

    public function map($match): array
    {
        $this->row++;

        $status = 'Mendatang';
        if ($match->is_finished) {
            $status = 'Selesai';
        } elseif ($match->is_today) {
            $status = 'Hari Ini';
        }

        return [
            $this->row,
            $match->tanggal ? $match->tanggal->format('d/m/Y') : '-',
            $match->jam ? \Carbon\Carbon::parse($match->jam)->format('H:i') . ' WIB' : '-',
            ($match->teamA->kategori ?? 'Putra') === 'Putri' ? 'Putri (Girls)' : 'Putra (Boys)',
            $match->teamA->nama_tim ?? '-',
            $match->is_finished ? $match->skor_tim_a : '-',
            $match->is_finished ? $match->skor_tim_b : '-',
            $match->teamB->nama_tim ?? '-',
            $match->lokasi ?? '-',
            $status,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F97316'],
                ],
            ],
        ];
    }
}
