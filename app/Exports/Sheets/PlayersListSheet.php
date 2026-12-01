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

class PlayersListSheet implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles
{
    private int $row = 0;

    public function collection()
    {
        return Player::with('team')
            ->orderBy('id_team', 'asc')
            ->orderBy('no_punggung', 'asc')
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'Nama Tim', 'Kategori', 'Nama Pemain', 'No. Punggung', 'Posisi', 'Kelas/Jurusan', 'Tinggi (cm)', 'Berat (kg)', 'Status Captain'];
    }

    public function map($player): array
    {
        $this->row++;

        return [
            $this->row,
            $player->team->nama_tim ?? '-',
            $player->team->kategori ?? '-',
            $player->nama,
            $player->no_punggung,
            $player->posisi,
            $player->kelas_program ?? '-',
            $player->tinggi_badan ? number_format($player->tinggi_badan, 0) : '-',
            $player->berat_badan ? number_format($player->berat_badan, 0) : '-',
            $player->is_captain ? '👑 Captain' : '-',
        ];
    }

    public function title(): string
    {
        return 'Daftar Pemain';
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
