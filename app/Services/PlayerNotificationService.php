<?php

namespace App\Services;

use App\Models\MatchModel;
use App\Models\MvpRaceState;
use App\Models\Player;
use App\Models\Statistic;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PlayerNotificationService
{
    private const TIMEZONE = 'Asia/Jakarta';

    private const MVP_RACES = [
        'boys' => ['gender' => 'Boys', 'label' => 'Putra'],
        'girls' => ['gender' => 'Girls', 'label' => 'Putri'],
    ];

    public function sendDueMatchReminders(?CarbonImmutable $now = null, ?int $matchId = null): int
    {
        $now = ($now ?? CarbonImmutable::now(self::TIMEZONE))
            ->setTimezone(self::TIMEZONE)
            ->startOfMinute();

        $matches = MatchModel::with(['teamA', 'teamB'])
            ->whereDate('tanggal', '>=', $now->toDateString())
            ->whereDate('tanggal', '<=', $now->addDay()->toDateString())
            ->when($matchId, fn ($query) => $query->where('id_match', $matchId))
            ->get();

        $processed = 0;

        foreach ($matches as $match) {
            if ($match->is_finished || !$match->teamA || !$match->teamB) {
                continue;
            }

            $startsAt = $this->matchStart($match);
            $reminders = [];

            $dayBefore = $startsAt->subDay();
            if (
                $now->toDateString() === $dayBefore->toDateString()
                && $now->lessThan($startsAt)
            ) {
                $reminders[] = 'day_before';
            }

            if ($now->toDateString() === $startsAt->toDateString()) {
                $reminders[] = 'match_day';
            }

            $oneHourBefore = $startsAt->subHour();
            if ($now->greaterThanOrEqualTo($oneHourBefore) && $now->lessThan($startsAt)) {
                $reminders[] = 'one_hour';
            }

            if (!$reminders) {
                continue;
            }

            $teamIds = [$match->team_a_id, $match->team_b_id];
            $players = Player::with('user')
                ->whereIn('id_team', $teamIds)
                ->whereNotNull('id_user')
                ->get();

            foreach ($players as $player) {
                if (!$player->user || !$player->user->isPlayer()) {
                    continue;
                }

                foreach ($reminders as $reminderType) {
                    $payload = $this->matchReminderPayload($match, $startsAt, $reminderType);
                    $eventKey = 'match:' . $match->id_match . ':' . $reminderType;

                    if ($this->storeNotification(
                        $player->user,
                        $eventKey,
                        'match_reminder',
                        $payload,
                        $match->id_match,
                        $this->reminderTime($startsAt, $reminderType)
                    )) {
                        $processed++;
                    }
                }
            }
        }

        return $processed;
    }

    public function initializeMvpRaceLeaders(): void
    {
        // MVP Race no longer creates player notifications.
    }

    public function notifyMvpRaceLeaderChanges(): void
    {
        // MVP Race remains available in the statistics display, but rank changes are intentionally not notified.
        DB::table('notifications')->where('type', 'mvp_race')->delete();
    }

    public function determineMatchMvp(MatchModel $match): array
    {
        $candidateResult = $this->getMatchMvpCandidate($match);
        if (($candidateResult['status'] ?? null) !== 'determined') {
            if (in_array($candidateResult['status'] ?? null, ['tie', 'incomplete', 'unfinished'], true)) {
                $this->clearMatchMvpAward($match);
            }
            return $candidateResult;
        }

        $winner = $candidateResult['stat'];
        $existing = DB::table('notifications')
            ->where('type', 'mvp_match')
            ->where('related_match_id', $match->id_match)
            ->first();

        if ($existing) {
            $existingData = json_decode($existing->data, true) ?? [];
            if ((int) ($existingData['mvp_player_id'] ?? 0) === (int) $winner->id_player) {
                return ['status' => 'existing', 'mvp_player_id' => (int) $winner->id_player];
            }

            DB::table('notifications')
                ->where('type', 'mvp_match')
                ->where('related_match_id', $match->id_match)
                ->delete();
        }

        $player = Player::with('user')->find($winner->id_player);
        if (!$player || !$player->user || !$player->user->isPlayer()) {
            return ['status' => 'no_account', 'mvp_player_id' => (int) $winner->id_player];
        }

        $this->storeNotification(
            $player->user,
            'mvp_match:' . $match->id_match,
            'mvp_match',
            [
                'category' => 'mvp',
                'title' => 'Selamat! Kamu Terpilih Menjadi MVP!',
                'body' => 'Kamu berhasil menjadi Most Valuable Player pada pertandingan '
                    . $match->teamA->nama_tim . ' vs ' . $match->teamB->nama_tim . '.',
                'event' => 'match_mvp',
                'match_id' => $match->id_match,
                'mvp_player_id' => (int) $winner->id_player,
            ],
            $match->id_match
        );

        return ['status' => 'created', 'mvp_player_id' => (int) $winner->id_player];
    }

    public function getMatchMvpCandidate(MatchModel $match): array
    {
        if (!$match->is_finished) {
            return ['status' => 'unfinished', 'mvp_player_id' => null];
        }

        $match->load(['teamA.players', 'teamB.players', 'statistics.player.team']);

        $teamAPlayerIds = $match->teamA?->players->pluck('id_player')->filter()->map(fn ($id) => (int) $id)->values()->all() ?? [];
        $teamBPlayerIds = $match->teamB?->players->pluck('id_player')->filter()->map(fn ($id) => (int) $id)->values()->all() ?? [];
        $matchPlayerIds = array_values(array_unique(array_merge($teamAPlayerIds, $teamBPlayerIds)));

        if (count($matchPlayerIds) === 0) {
            return ['status' => 'incomplete', 'mvp_player_id' => null];
        }

        $statisticsByPlayer = $match->statistics->keyBy(fn ($stat) => (int) $stat->id_player);
        foreach ($matchPlayerIds as $playerId) {
            if (!$statisticsByPlayer->has($playerId)) {
                return ['status' => 'incomplete', 'mvp_player_id' => null];
            }
        }

        $candidates = $statisticsByPlayer
            ->filter(fn ($stat, $playerId) => in_array((int) $playerId, $matchPlayerIds, true))
            ->map(function ($stat) {
                return [
                    'stat' => $stat,
                    'eff' => (int) $stat->eff,
                    'plus_minus' => (int) $stat->plus_minus,
                    'points' => (int) $stat->poin,
                ];
            })
            ->sort(function ($a, $b) {
                $effComparison = $b['eff'] <=> $a['eff'];
                if ($effComparison !== 0) return $effComparison;

                $plusMinusComparison = $b['plus_minus'] <=> $a['plus_minus'];
                if ($plusMinusComparison !== 0) return $plusMinusComparison;

                $pointsComparison = $b['points'] <=> $a['points'];
                if ($pointsComparison !== 0) return $pointsComparison;

                return (int) $b['stat']->id_player <=> (int) $a['stat']->id_player;
            })
            ->values();

        if ($candidates->isEmpty()) {
            return ['status' => 'incomplete', 'mvp_player_id' => null];
        }

        $top = $candidates->first();
        $tied = $candidates->filter(fn ($candidate) =>
            $candidate['eff'] === $top['eff']
            && $candidate['plus_minus'] === $top['plus_minus']
            && $candidate['points'] === $top['points']
        )->values();

        if ($tied->count() > 1) {
            return [
                'status' => 'tie',
                'mvp_player_id' => null,
                'players' => $tied->map(fn ($candidate) => $candidate['stat']->player?->nama)->filter()->implode(', '),
            ];
        }

        return [
            'status' => 'determined',
            'mvp_player_id' => (int) $top['stat']->id_player,
            'stat' => $top['stat'],
        ];
    }

    private function clearMatchMvpAward(MatchModel $match): void
    {
        DB::table('notifications')
            ->where('type', 'mvp_match')
            ->where('related_match_id', $match->id_match)
            ->delete();
    }

    public function refreshMatchReminders(MatchModel $match): void
    {
        if ($match->is_finished) {
            DB::table('notifications')
                ->where('related_match_id', $match->id_match)
                ->where('type', 'match_reminder')
                ->delete();

            return;
        }

        $match->load(['teamA', 'teamB']);
        if (!$match->teamA || !$match->teamB) {
            DB::table('notifications')->where('related_match_id', $match->id_match)->delete();

            return;
        }

        $eligibleUserIds = User::query()
            ->where('role', 'pemain')
            ->whereHas('player', fn ($query) => $query->whereIn('id_team', [$match->team_a_id, $match->team_b_id]))
            ->pluck('id_user')
            ->map(fn ($id) => (string) $id)
            ->all();

        $notifications = DB::table('notifications')
            ->where('related_match_id', $match->id_match)
            ->get();

        $startsAt = $this->matchStart($match);

        foreach ($notifications as $notification) {
            if (!in_array((string) $notification->notifiable_id, $eligibleUserIds, true)) {
                DB::table('notifications')->where('id', $notification->id)->delete();

                continue;
            }

            $oldData = json_decode($notification->data, true) ?? [];
            $reminderType = $oldData['reminder_type'] ?? null;
            if (!in_array($reminderType, ['day_before', 'match_day', 'one_hour'], true)) {
                continue;
            }

            $payload = $this->matchReminderPayload($match, $startsAt, $reminderType);
            $payload['title'] = 'Jadwal Pertandingan Diperbarui';

            DB::table('notifications')
                ->where('id', $notification->id)
                ->update([
                    'data' => json_encode($payload),
                    'scheduled_at' => $this->reminderTime($startsAt, $reminderType),
                    'read_at' => null,
                    'updated_at' => now(),
                ]);
        }

        $this->sendDueMatchReminders(CarbonImmutable::now(self::TIMEZONE), $match->id_match);
    }

    private function matchStart(MatchModel $match): CarbonImmutable
    {
        return CarbonImmutable::parse(
            $match->tanggal->toDateString() . ' ' . $match->jam,
            self::TIMEZONE
        )->startOfMinute();
    }

    private function reminderTime(CarbonImmutable $startsAt, string $reminderType): CarbonImmutable
    {
        $reminderAt = match ($reminderType) {
            'day_before' => $startsAt->subDay(),
            'match_day' => $startsAt->startOfDay(),
            'one_hour' => $startsAt->subHour(),
        };

        return $reminderAt->setTimezone('UTC');
    }

    private function matchReminderPayload(MatchModel $match, CarbonImmutable $startsAt, string $reminderType): array
    {
        $title = match ($reminderType) {
            'day_before' => 'Pertandingan Besok!',
            'match_day' => 'Pertandingan Hari Ini!',
            'one_hour' => 'Pertandingan Segera Dimulai!',
        };

        $matchup = $match->teamA->nama_tim . ' vs ' . $match->teamB->nama_tim;
        $date = $startsAt->format('d/m/Y');
        $time = $startsAt->format('H:i');
        $body = $reminderType === 'one_hour'
            ? "{$matchup} akan dimulai pukul {$time} WIB di {$match->lokasi}."
            : "{$matchup} dijadwalkan {$date} pukul {$time} WIB di {$match->lokasi}.";

        return [
            'category' => 'match',
            'title' => $title,
            'body' => $body,
            'match_id' => $match->id_match,
            'reminder_type' => $reminderType,
            'starts_at' => $startsAt->toIso8601String(),
        ];
    }

    private function notifyMvpLeader(
        int $leaderId,
        string $raceKey,
        string $division,
        int $currentLeaderId,
        ?int $previousLeaderId
    ): void {
        $player = Player::with('user')->find($leaderId);
        if (!$player || !$player->user || !$player->user->isPlayer()) {
            return;
        }

        $changeId = (string) Str::uuid();
        $this->storeNotification(
            $player->user,
            "mvp:{$raceKey}:{$changeId}:leader",
            'mvp_race',
            [
                'category' => 'mvp',
                'title' => 'Selamat! Kamu Memimpin MVP Race!',
                'body' => "Kamu kini menjadi Kandidat MVP Teratas sementara divisi {$division}. Peringkat masih dapat berubah hingga turnamen selesai.",
                'event' => 'leader',
                'race_key' => $raceKey,
                'leader_player_id' => $currentLeaderId,
                'previous_leader_player_id' => $previousLeaderId,
            ]
        );
    }

    private function notifyDisplacedMvpLeader(
        int $previousLeaderId,
        string $raceKey,
        string $division,
        int $currentLeaderId,
        int $oldLeaderId
    ): void {
        $player = Player::with('user')->find($previousLeaderId);
        if (!$player || !$player->user || !$player->user->isPlayer()) {
            return;
        }

        $newLeader = Player::find($currentLeaderId);
        $changeId = (string) Str::uuid();
        $this->storeNotification(
            $player->user,
            "mvp:{$raceKey}:{$changeId}:displaced",
            'mvp_race',
            [
                'category' => 'mvp',
                'title' => 'Posisi MVP Race Berubah',
                'body' => 'Kamu telah tergeser dari posisi pertama divisi ' . $division
                    . ($newLeader ? '. Pemimpin sementara kini ' . $newLeader->nama . '.' : '.'),
                'event' => 'displaced',
                'race_key' => $raceKey,
                'leader_player_id' => $currentLeaderId,
                'previous_leader_player_id' => $oldLeaderId,
            ]
        );
    }

    private function storeNotification(
        User $user,
        string $eventKey,
        string $type,
        array $data,
        ?int $matchId = null,
        ?CarbonImmutable $scheduledAt = null
    ): bool {
        $notification = $user->notifications()->where('event_key', $eventKey)->first();

        if ($notification) {
            if ($notification->data == $data) {
                return false;
            }

            $notification->forceFill([
                'data' => $data,
                'related_match_id' => $matchId,
                'scheduled_at' => $scheduledAt,
                'read_at' => null,
            ])->save();

            return true;
        }

        $user->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => $type,
            'data' => $data,
            'event_key' => $eventKey,
            'related_match_id' => $matchId,
            'scheduled_at' => $scheduledAt,
            'read_at' => null,
        ]);

        return true;
    }
}
