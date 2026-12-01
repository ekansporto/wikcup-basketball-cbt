<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\TeamsExport;
use App\Exports\MatchesExport;
use App\Exports\StatisticsExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminExportController extends Controller
{
    public function exportTeams()
    {
        return Excel::download(new TeamsExport(), 'Data_Tim_WikCup.xlsx');
    }

    public function exportMatches()
    {
        return Excel::download(new MatchesExport(), 'Jadwal_Hasil_Pertandingan_WikCup.xlsx');
    }

    public function exportStatistics()
    {
        return Excel::download(new StatisticsExport(), 'Rekap_Statistik_WikCup.xlsx');
    }
}
