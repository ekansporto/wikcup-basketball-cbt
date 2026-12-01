<?php

namespace App\Http\Controllers;

use App\Models\MatchModel;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'semua');
        $kategori = $request->query('kategori', 'semua');
        $today = Carbon::today();

        $query = MatchModel::with(['teamA', 'teamB'])
            ->whereNull('skor_tim_a')
            ->whereNull('skor_tim_b');

        if ($filter === 'hari_ini') {
            $query->whereDate('tanggal', $today);
        } elseif ($filter === 'mendatang') {
            $query->whereDate('tanggal', '>', $today);
        }

        if (in_array(ucfirst(strtolower($kategori)), ['Putra', 'Putri'])) {
            $katVal = ucfirst(strtolower($kategori));
            $query->whereHas('teamA', function ($q) use ($katVal) {
                $q->where('kategori', $katVal);
            });
        }

        $matches = $query->orderBy('tanggal', 'asc')
            ->orderBy('jam', 'asc')
            ->paginate(12)
            ->withQueryString();

        return view('public.jadwal', compact('matches', 'filter', 'kategori'));
    }
}
