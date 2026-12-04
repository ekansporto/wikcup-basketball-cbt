<?php

namespace App\Http\Controllers;

use App\Models\MatchModel;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'semua');

        $query = MatchModel::with(['teamA', 'teamB'])
            ->whereNotNull('skor_tim_a')
            ->whereNotNull('skor_tim_b');

        if (in_array(ucfirst(strtolower($kategori)), ['Putra', 'Putri'])) {
            $katVal = ucfirst(strtolower($kategori));
            $query->whereHas('teamA', function ($q) use ($katVal) {
                $q->where('kategori', $katVal);
            });
        }

        $results = $query->orderBy('tanggal', 'desc')
            ->orderBy('jam', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('public.hasil', compact('results', 'kategori'));
    }

    public function show($id)
    {
        $match = MatchModel::with(['teamA.players', 'teamB.players', 'statistics.player.team', 'galleries'])
            ->findOrFail($id);

        // Group statistics by team
        $teamAStats = $match->statistics->filter(function ($stat) use ($match) {
            return $stat->player && $stat->player->id_team == $match->team_a_id;
        });

        $teamBStats = $match->statistics->filter(function ($stat) use ($match) {
            return $stat->player && $stat->player->id_team == $match->team_b_id;
        });

        $mvpResult = app(\App\Services\PlayerNotificationService::class)->getMatchMvpCandidate($match);
        $mvpPlayerId = (int) ($mvpResult['mvp_player_id'] ?? 0);

        return view('public.detail-hasil', compact('match', 'teamAStats', 'teamBStats', 'mvpPlayerId'));
    }
}
