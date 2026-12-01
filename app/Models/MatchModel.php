<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchModel extends Model
{
    use HasFactory;

    protected $table = 'tr_matches';
    protected $primaryKey = 'id_match';

    protected $fillable = [
        'team_a_id',
        'team_b_id',
        'kategori',
        'babak',
        'bracket_order',
        'next_match_id',
        'next_slot',
        'tanggal',
        'jam',
        'lokasi',
        'skor_tim_a',
        'skor_tim_b',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'skor_tim_a' => 'integer',
        'skor_tim_b' => 'integer',
        'bracket_order' => 'integer',
    ];

    public function teamA()
    {
        return $this->belongsTo(Team::class, 'team_a_id', 'id_team');
    }

    public function teamB()
    {
        return $this->belongsTo(Team::class, 'team_b_id', 'id_team');
    }

    public function nextMatch()
    {
        return $this->belongsTo(MatchModel::class, 'next_match_id', 'id_match');
    }

    public function feederMatches()
    {
        return $this->hasMany(MatchModel::class, 'next_match_id', 'id_match');
    }

    public function statistics()
    {
        return $this->hasMany(Statistic::class, 'id_match', 'id_match');
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class, 'id_match', 'id_match');
    }

    public function getIsFinishedAttribute(): bool
    {
        return !is_null($this->skor_tim_a) && !is_null($this->skor_tim_b);
    }

    public function getIsTodayAttribute(): bool
    {
        return $this->tanggal ? $this->tanggal->isToday() : false;
    }

    public function getIsUpcomingAttribute(): bool
    {
        return !$this->is_finished && $this->tanggal && $this->tanggal->gte(Carbon::today());
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->tanggal ? $this->tanggal->translatedFormat('d F Y') : '-';
    }

    public function getFormattedTimeAttribute(): string
    {
        return $this->jam ? Carbon::parse($this->jam)->format('H:i') . ' WIB' : '-';
    }

    public function getWinnerAttribute(): ?Team
    {
        if (!$this->is_finished) return null;
        if ($this->skor_tim_a > $this->skor_tim_b) return $this->teamA;
        if ($this->skor_tim_b > $this->skor_tim_a) return $this->teamB;
        return null;
    }

    public function getLoserAttribute(): ?Team
    {
        if (!$this->is_finished) return null;
        if ($this->skor_tim_a > $this->skor_tim_b) return $this->teamB;
        if ($this->skor_tim_b > $this->skor_tim_a) return $this->teamA;
        return null;
    }

    public function getBabakLabelAttribute(): string
    {
        $labels = [
            'kualifikasi' => 'Babak Kualifikasi (12-16 Tim)',
            'babak_16_besar' => 'Babak 16 Besar',
            'babak_12_besar' => 'Babak 12 Besar (Kualifikasi)',
            'playoff' => 'Babak Playoff',
            'perempat_final' => 'Perempat Final (Quarter Finals)',
            'semifinal' => 'Semifinal (4 Besar)',
            'final' => 'Grand Final (Championship)',
            'juara_3' => 'Perebutan Juara 3',
        ];

        return $labels[$this->babak] ?? ($this->babak ? ucwords(str_replace('_', ' ', $this->babak)) : 'Babak Penyisihan');
    }
}
