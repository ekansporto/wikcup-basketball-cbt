<?php

namespace App\Http\Controllers;

use App\Models\MatchModel;
use App\Models\Player;
use App\Models\Team;
use App\Services\PlayerNotificationService;
use Illuminate\Http\Request;

class TeamPlayerController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'semua');
        $search = trim($request->query('q', ''));

        $query = Team::with(['players' => fn($q) => $q->orderBy('no_punggung', 'asc')])->withCount('players');

        if (in_array(ucfirst(strtolower($kategori)), ['Putra', 'Putri'])) {
            $query->where('kategori', ucfirst(strtolower($kategori)));
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_tim', 'like', "%{$search}%")
                  ->orWhereHas('players', function ($p) use ($search) {
                      $p->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        $teams = $query->orderBy('nama_tim', 'asc')->get();

        return view('public.tim', compact('teams', 'kategori', 'search'));
    }

    public function showTeam($id)
    {
        $team = Team::with(['players' => function ($q) {
            $q->orderBy('is_captain', 'desc')->orderBy('no_punggung', 'asc');
        }])->findOrFail($id);

        $matches = MatchModel::with(['teamA', 'teamB'])
            ->where(function ($q) use ($team) {
                $q->where('team_a_id', $team->id_team)
                  ->orWhere('team_b_id', $team->id_team);
            })
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam', 'desc')
            ->get();

        $wins = 0;
        $losses = 0;
        foreach ($matches as $m) {
            if ($m->is_finished) {
                $isTeamA = $m->team_a_id == $team->id_team;
                $myScore = $isTeamA ? $m->skor_tim_a : $m->skor_tim_b;
                $oppScore = $isTeamA ? $m->skor_tim_b : $m->skor_tim_a;
                if ($myScore > $oppScore) {
                    $wins++;
                } elseif ($myScore < $oppScore) {
                    $losses++;
                }
            }
        }

        return view('public.detail-tim', compact('team', 'matches', 'wins', 'losses'));
    }

    public function showPlayer($id)
    {
        $player = Player::with(['team', 'statistics.match.teamA', 'statistics.match.teamB'])
            ->findOrFail($id);

        // Sort match stats by match date
        $statistics = $player->statistics->sortByDesc(function ($stat) {
            return $stat->match ? $stat->match->tanggal->timestamp : 0;
        });

        $mvpAwardCount = 0;
        $notificationService = app(PlayerNotificationService::class);

        foreach ($statistics as $stat) {
            $match = $stat->match;
            if (!$match || !$match->is_finished) {
                continue;
            }

            $mvpResult = $notificationService->getMatchMvpCandidate($match);
            if ((int) ($mvpResult['mvp_player_id'] ?? 0) === (int) $player->id_player) {
                $mvpAwardCount++;
            }
        }

        return view('public.pemain', compact('player', 'statistics', 'mvpAwardCount'));
    }
}
