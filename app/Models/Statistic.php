<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Statistic extends Model
{
    use HasFactory;

    protected $table = 'tr_statistics';
    protected $primaryKey = 'id_statistic';

    protected $fillable = [
        'id_player',
        'id_match',
        'minutes',
        'poin',
        'rebound',
        'assist',
        'steal',
        'block',
        'turnover',
        'fgm',
        'fga',
        'three_point_made',
        'three_point_attempted',
        'two_point_made',
        'two_point_attempted',
        'free_throw_made',
        'free_throw_attempted',
        'defensive_rebound',
        'foul',
        'plus_minus',
    ];

    protected $casts = [
        'poin' => 'integer',
        'rebound' => 'integer',
        'assist' => 'integer',
        'steal' => 'integer',
        'block' => 'integer',
        'turnover' => 'integer',
        'fgm' => 'integer',
        'fga' => 'integer',
        'three_point_made' => 'integer',
        'three_point_attempted' => 'integer',
        'two_point_made' => 'integer',
        'two_point_attempted' => 'integer',
        'free_throw_made' => 'integer',
        'free_throw_attempted' => 'integer',
        'defensive_rebound' => 'integer',
        'foul' => 'integer',
        'plus_minus' => 'integer',
    ];

    public function player()
    {
        return $this->belongsTo(Player::class, 'id_player', 'id_player');
    }

    public function match()
    {
        return $this->belongsTo(MatchModel::class, 'id_match', 'id_match');
    }

    public function getFgPercentageAttribute(): float
    {
        return $this->fga > 0 ? round(($this->fgm / $this->fga) * 100, 1) : 0.0;
    }

    public function getThreePtPercentageAttribute(): float
    {
        return $this->three_point_attempted > 0 ? round(($this->three_point_made / $this->three_point_attempted) * 100, 1) : 0.0;
    }

    public function getTwoPtPercentageAttribute(): float
    {
        return $this->two_point_attempted > 0 ? round(($this->two_point_made / $this->two_point_attempted) * 100, 1) : 0.0;
    }

    public function getFtPercentageAttribute(): float
    {
        return $this->free_throw_attempted > 0 ? round(($this->free_throw_made / $this->free_throw_attempted) * 100, 1) : 0.0;
    }

    public function getEffAttribute(): int
    {
        $pts = $this->poin;
        $reb = $this->rebound;
        $ast = $this->assist;
        $stl = $this->steal;
        $blk = $this->block;
        $missedFg = $this->fga - $this->fgm;
        $missedFt = $this->free_throw_attempted - $this->free_throw_made;
        $to = $this->turnover;

        return ($pts + $reb + $ast + $stl + $blk) - ($missedFg + $missedFt + $to);
    }

    /**
     * Hitung akumulasi ranking MVP (Most Valuable Player) otomatis dan real-time.
     * Rumus: MVP Score = (PTS + REB + AST + STL + BLK) - TO
     * Rating: MVP Score / GP
     */
    public static function getMvpCandidates(?string $gender = 'all', int $limit = 5)
    {
        $mvpExpr = "(COALESCE(SUM(tr_statistics.poin), 0) + COALESCE(SUM(tr_statistics.rebound), 0) + COALESCE(SUM(tr_statistics.assist), 0) + COALESCE(SUM(tr_statistics.steal), 0) + COALESCE(SUM(tr_statistics.block), 0) - COALESCE(SUM(tr_statistics.turnover), 0))";

        $query = static::query()
            ->join('ms_players', 'tr_statistics.id_player', '=', 'ms_players.id_player')
            ->join('ms_teams', 'ms_players.id_team', '=', 'ms_teams.id_team');

        if ($gender === 'Boys') {
            $query->where(function ($q) {
                $q->where('ms_players.gender', 'Boys')
                  ->orWhere('ms_teams.kategori', 'Putra')
                  ->orWhere('ms_players.gender', 'Putra');
            });
        } elseif ($gender === 'Girls') {
            $query->where(function ($q) {
                $q->where('ms_players.gender', 'Girls')
                  ->orWhere('ms_teams.kategori', 'Putri')
                  ->orWhere('ms_players.gender', 'Putri');
            });
        }

        return $query->select(
                'tr_statistics.id_player',
                \Illuminate\Support\Facades\DB::raw("$mvpExpr as mvp_score"),
                \Illuminate\Support\Facades\DB::raw("COUNT(tr_statistics.id_match) as gp"),
                \Illuminate\Support\Facades\DB::raw("ROUND($mvpExpr / COUNT(tr_statistics.id_match), 1) as mvp_rating"),
                \Illuminate\Support\Facades\DB::raw("SUM(tr_statistics.poin) as sum_poin"),
                \Illuminate\Support\Facades\DB::raw("SUM(tr_statistics.rebound) as sum_rebound"),
                \Illuminate\Support\Facades\DB::raw("SUM(tr_statistics.assist) as sum_assist"),
                \Illuminate\Support\Facades\DB::raw("SUM(tr_statistics.steal) as sum_steal"),
                \Illuminate\Support\Facades\DB::raw("SUM(tr_statistics.block) as sum_block"),
                \Illuminate\Support\Facades\DB::raw("SUM(tr_statistics.turnover) as sum_turnover"),
                \Illuminate\Support\Facades\DB::raw("ROUND(SUM(tr_statistics.poin) / COUNT(tr_statistics.id_match), 1) as ppg"),
                \Illuminate\Support\Facades\DB::raw("ROUND(SUM(tr_statistics.rebound) / COUNT(tr_statistics.id_match), 1) as rpg"),
                \Illuminate\Support\Facades\DB::raw("ROUND(SUM(tr_statistics.assist) / COUNT(tr_statistics.id_match), 1) as apg"),
                \Illuminate\Support\Facades\DB::raw("ROUND(SUM(tr_statistics.steal) / COUNT(tr_statistics.id_match), 1) as spg"),
                \Illuminate\Support\Facades\DB::raw("ROUND(SUM(tr_statistics.block) / COUNT(tr_statistics.id_match), 1) as bpg")
            )
            ->groupBy('tr_statistics.id_player')
            ->having('gp', '>=', 1)
            ->orderByDesc('mvp_score')
            ->orderByDesc('mvp_rating')
            ->with(['player.team'])
            ->take($limit)
            ->get();
    }
}
