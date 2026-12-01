<?php

namespace App\Exports;

use App\Exports\Sheets\StatisticsTotalSheet;
use App\Exports\Sheets\BoxScoreDetailSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class StatisticsExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new StatisticsTotalSheet(),
            new BoxScoreDetailSheet(),
        ];
    }
}
