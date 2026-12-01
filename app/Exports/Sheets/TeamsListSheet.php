<?php

namespace App\Exports\Sheets;

use App\Models\Team;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TeamsListSheet implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles
{
    private int $row = 0;

    public function collection()
    {
        return Team::with(['players' => fn($q) => $q->orderBy('no_punggung', 'asc')])
            ->withCount('players')
            ->orderBy('nama_tim', 'asc')
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'Nama Tim', 'Kategori', 'Nama Kapten', 'Jumlah Pemain'];
    }

    public function map($team): array
    {
        $this->row++;
        $captain = $team->players->firstWhere('is_captain', true);

        return [
            $this->row,
            $team->nama_tim,
            $team->kategori ?? 'Putra',
            $captain ? $captain->nama : '-',
            $team->players_count,
        ];
    }

    public function title(): string
    {
        return 'Daftar Tim';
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
