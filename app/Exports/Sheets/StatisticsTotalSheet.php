<?php

namespace App\Exports\Sheets;

use App\Models\Player;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StatisticsTotalSheet implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles
{
    private int $row = 0;

    public function collection()
    {
        return Player::with(['team', 'statistics'])
            ->whereHas('statistics')
            ->orderBy('id_team', 'asc')
            ->orderBy('nama', 'asc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Nama Pemain', 'Nama Tim', 'Kategori', 'Main (GP)',
            'Total PTS', 'PPG', 'Total REB', 'RPG',
            'Total AST', 'APG', 'Total STL', 'SPG',
            'Total BLK', 'BPG',
        ];
    }

    public function map($player): array
    {
        $this->row++;
        $gp = $player->statistics->count();

        return [
            $this->row,
            $player->nama,
            $player->team->nama_tim ?? '-',
            $player->team->kategori ?? '-',
            $gp,
            $player->total_points,
            $gp > 0 ? round($player->total_points / $gp, 1) : 0,
            $player->total_rebounds,
            $gp > 0 ? round($player->total_rebounds / $gp, 1) : 0,
            $player->total_assists,
            $gp > 0 ? round($player->total_assists / $gp, 1) : 0,
            $player->total_steals,
            $gp > 0 ? round($player->total_steals / $gp, 1) : 0,
            $player->total_blocks,
            $gp > 0 ? round($player->total_blocks / $gp, 1) : 0,
        ];
    }

    public function title(): string
    {
        return 'Rekap Statistik Total';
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
