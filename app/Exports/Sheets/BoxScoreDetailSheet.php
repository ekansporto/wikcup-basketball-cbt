<?php

namespace App\Exports\Sheets;

use App\Models\Statistic;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BoxScoreDetailSheet implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles
{
    private int $row = 0;

    public function collection()
    {
        return Statistic::with(['player.team', 'match.teamA', 'match.teamB'])
            ->orderBy('id_match', 'asc')
            ->orderBy('id_player', 'asc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Pertandingan', 'Tanggal', 'Nama Tim', 'Nama Pemain',
            'MIN', 'PTS', 'REB', 'AST', 'STL', 'BLK',
            '3PM', '3PA', '2PM', '2PA', 'FTM', 'FTA',
            'TO', 'FOUL', '+/-',
        ];
    }

    public function map($stat): array
    {
        $this->row++;
        $match = $stat->match;
        $matchLabel = '-';
        if ($match && $match->teamA && $match->teamB) {
            $matchLabel = $match->teamA->nama_tim . ' vs ' . $match->teamB->nama_tim;
        }

        return [
            $this->row,
            $matchLabel,
            $match && $match->tanggal ? $match->tanggal->format('d/m/Y') : '-',
            $stat->player->team->nama_tim ?? '-',
            $stat->player->nama ?? '-',
            $stat->minutes ?? '00:00',
            $stat->poin,
            $stat->rebound,
            $stat->assist,
            $stat->steal,
            $stat->block,
            $stat->three_point_made,
            $stat->three_point_attempted,
            $stat->two_point_made,
            $stat->two_point_attempted,
            $stat->free_throw_made,
            $stat->free_throw_attempted,
            $stat->turnover,
            $stat->foul,
            $stat->plus_minus,
        ];
    }

    public function title(): string
    {
        return 'Detail Box Score Laga';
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
