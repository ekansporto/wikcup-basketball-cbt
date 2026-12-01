<?php

namespace App\Exports;

use App\Exports\Sheets\TeamsListSheet;
use App\Exports\Sheets\PlayersListSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TeamsExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new TeamsListSheet(),
            new PlayersListSheet(),
        ];
    }
}
