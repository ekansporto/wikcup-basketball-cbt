<?php

namespace Tests\Feature;

use App\Models\MatchModel;
use App\Models\Player;
use App\Models\Statistic;
use App\Models\Team;
use App\Models\User;
use App\Services\PlayerNotificationService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PlayerNotificationsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        parent::tearDown();
    }

    public function test_match_reminders_only_reach_players_from_the_competing_teams_and_are_deduplicated(): void
    {
        [$teamA, $teamB, $teamOther] = $this->createTeams();
        $playerA = $this->createPlayer($teamA, 'Pemain A');
        $playerB = $this->createPlayer($teamB, 'Pemain B');
        $playerOther = $this->createPlayer($teamOther, 'Pemain Lain');
        $match = $this->createMatch($teamA, $teamB);
        $service = app(PlayerNotificationService::class);
        $now = CarbonImmutable::parse('2026-04-14 19:00:00', 'Asia/Jakarta');

        $this->assertSame(2, $service->sendDueMatchReminders($now));
        $this->assertSame(0, $service->sendDueMatchReminders($now));

        $this->assertSame(1, $playerA->user->notifications()->count());
        $this->assertSame(1, $playerB->user->notifications()->count());
        $this->assertSame(0, $playerOther->user->notifications()->count());
        $this->assertSame($match->id_match, $playerA->user->notifications()->first()->related_match_id);
    }

    public function test_match_day_and_one_hour_reminders_are_distinct_events(): void
    {
        [$teamA, $teamB] = $this->createTeams();
        $player = $this->createPlayer($teamA, 'Pemain');
        $this->createPlayer($teamB, 'Lawan');
        $this->createMatch($teamA, $teamB);
        $service = app(PlayerNotificationService::class);

        $this->assertSame(
            2,
            $service->sendDueMatchReminders(CarbonImmutable::parse('2026-04-15 00:01:00', 'Asia/Jakarta'))
        );
        $this->assertSame(
            2,
            $service->sendDueMatchReminders(CarbonImmutable::parse('2026-04-15 18:00:00', 'Asia/Jakarta'))
        );

        $this->assertSame(2, $player->user->notifications()->count());
        $types = $player->user->notifications()->get()->pluck('data.reminder_type')->sort()->values()->all();
        $this->assertSame(['match_day', 'one_hour'], $types);
    }

    public function test_rescheduling_a_match_refreshes_existing_reminder_details_without_duplicates(): void
    {
        [$teamA, $teamB] = $this->createTeams();
        $player = $this->createPlayer($teamA, 'Pemain');
        $this->createPlayer($teamB, 'Lawan');
        $match = $this->createMatch($teamA, $teamB);
        $service = app(PlayerNotificationService::class);
        $service->sendDueMatchReminders(CarbonImmutable::parse('2026-04-14 19:00:00', 'Asia/Jakarta'));

        $match->update([
            'tanggal' => '2030-04-16',
            'jam' => '20:00:00',
            'lokasi' => 'GOR Baru',
        ]);
        $service->refreshMatchReminders($match);

        $notifications = $player->user->notifications()->get();
        $this->assertCount(1, $notifications);
        $this->assertSame('Jadwal Pertandingan Diperbarui', $notifications->first()->data['title']);
        $this->assertStringContainsString('16/04/2030', $notifications->first()->data['body']);
        $this->assertStringContainsString('20:00', $notifications->first()->data['body']);
        $this->assertStringContainsString('GOR Baru', $notifications->first()->data['body']);
        $this->assertNull($notifications->first()->read_at);
    }

    public function test_mvp_race_leader_changes_do_not_send_notifications(): void
    {
        [$boysTeam, $opposingTeam] = $this->createTeams();
        $existingLeaderScore = (int) (Statistic::getMvpCandidates('Boys', 1)->first()?->mvp_score ?? 0);
        $baselineScore = max(1000, $existingLeaderScore + 10000);
        $leader = $this->createPlayer($boysTeam, 'Pemimpin Lama', 'Boys');
        $challenger = $this->createPlayer($opposingTeam, 'Pemimpin Baru', 'Boys');
        $match = $this->createMatch($boysTeam, $opposingTeam);
        $this->createStats($leader, $baselineScore, $match);
        $this->createStats($challenger, $baselineScore - 500, $match);

        $service = app(PlayerNotificationService::class);
        $service->initializeMvpRaceLeaders();

        $challenger->statistics()->first()->update(['poin' => $baselineScore + 1000]);
        $this->assertSame(
            (int) $challenger->id_player,
            (int) Statistic::getMvpCandidates('Boys', 1)->first()->id_player
        );
        $service->notifyMvpRaceLeaderChanges();
        $service->notifyMvpRaceLeaderChanges();

        $this->assertSame(0, $challenger->user->notifications()->count());
        $this->assertSame(0, $leader->user->notifications()->count());
    }

    public function test_match_mvp_uses_eff_plus_minus_and_points_then_deduplicates_the_award(): void
    {
        [$teamA, $teamB] = $this->createTeams();
        $mvp = $this->createPlayer($teamA, 'MVP Pertandingan');
        $this->createPlayer($teamB, 'Lawan MVP');
        $match = $this->createMatch($teamA, $teamB);

        $winnerStats = Statistic::create([
            'id_player' => $mvp->id_player,
            'id_match' => $match->id_match,
            'poin' => 18,
            'rebound' => 8,
            'assist' => 5,
            'steal' => 3,
            'block' => 2,
            'turnover' => 2,
            'fgm' => 7,
            'fga' => 12,
            'free_throw_made' => 4,
            'free_throw_attempted' => 5,
            'plus_minus' => 10,
        ]);
        Statistic::create([
            'id_player' => $teamB->players()->first()->id_player,
            'id_match' => $match->id_match,
            'poin' => 12,
            'rebound' => 4,
            'assist' => 3,
            'steal' => 1,
            'block' => 1,
            'turnover' => 3,
            'fgm' => 5,
            'fga' => 10,
            'free_throw_made' => 2,
            'free_throw_attempted' => 2,
            'plus_minus' => 3,
        ]);

        $match->update([
            'skor_tim_a' => 18,
            'skor_tim_b' => 12,
        ]);

        $service = app(PlayerNotificationService::class);
        $first = $service->determineMatchMvp($match->fresh());
        $second = $service->determineMatchMvp($match->fresh());

        $this->assertSame('created', $first['status']);
        $this->assertSame('existing', $second['status']);
        $this->assertSame((int) $mvp->id_player, $second['mvp_player_id']);
        $this->assertSame(1, $mvp->user->notifications()->where('type', 'mvp_match')->count());
        $this->assertSame((int) $match->id_match, $mvp->user->notifications()->where('type', 'mvp_match')->first()->related_match_id);
    }

    public function test_match_result_displays_badge_only_for_the_calculated_match_mvp(): void
    {
        [$teamA, $teamB] = $this->createTeams();
        $mvp = $this->createPlayer($teamA, 'Pemenang MVP');
        $loser = $this->createPlayer($teamB, 'Pemain Biasa');
        $match = $this->createMatch($teamA, $teamB);

        Statistic::create([
            'id_player' => $mvp->id_player,
            'id_match' => $match->id_match,
            'poin' => 20,
            'rebound' => 7,
            'assist' => 4,
            'steal' => 2,
            'block' => 1,
            'turnover' => 2,
            'fgm' => 8,
            'fga' => 12,
            'free_throw_made' => 4,
            'free_throw_attempted' => 5,
            'plus_minus' => 12,
        ]);
        Statistic::create([
            'id_player' => $loser->id_player,
            'id_match' => $match->id_match,
            'poin' => 15,
            'rebound' => 3,
            'assist' => 2,
            'steal' => 1,
            'block' => 0,
            'turnover' => 2,
            'fgm' => 6,
            'fga' => 10,
            'free_throw_made' => 3,
            'free_throw_attempted' => 4,
            'plus_minus' => 4,
        ]);
        $match->update(['skor_tim_a' => 20, 'skor_tim_b' => 15]);

        $candidate = app(PlayerNotificationService::class)->getMatchMvpCandidate($match->fresh());
        $this->assertSame((int) $mvp->id_player, $candidate['mvp_player_id']);

        $this->get(route('result.show', $match->id_match))
            ->assertOk()
            ->assertSee('Pemenang MVP')
            ->assertSee('MVP');
    }

    public function test_public_player_profile_displays_match_mvp_award_count(): void
    {
        [$teamA, $teamB] = $this->createTeams();
        $mvp = $this->createPlayer($teamA, 'Juara MVP Profil');
        $other = $this->createPlayer($teamB, 'Pemain Profil Lain');
        $match = $this->createMatch($teamA, $teamB);

        Statistic::create([
            'id_player' => $mvp->id_player,
            'id_match' => $match->id_match,
            'poin' => 22,
            'rebound' => 8,
            'assist' => 5,
            'steal' => 2,
            'block' => 1,
            'turnover' => 1,
            'fgm' => 9,
            'fga' => 13,
            'free_throw_made' => 4,
            'free_throw_attempted' => 5,
            'plus_minus' => 14,
        ]);
        Statistic::create([
            'id_player' => $other->id_player,
            'id_match' => $match->id_match,
            'poin' => 10,
            'rebound' => 3,
            'assist' => 2,
            'steal' => 1,
            'block' => 0,
            'turnover' => 2,
            'fgm' => 4,
            'fga' => 9,
            'free_throw_made' => 2,
            'free_throw_attempted' => 3,
            'plus_minus' => 2,
        ]);
        $match->update(['skor_tim_a' => 22, 'skor_tim_b' => 10]);

        $this->get(route('player.show', $mvp->id_player))
            ->assertOk()
            ->assertSee('MVP')
            ->assertDontSee('MVP Pertandingan')
            ->assertSee('1×');

        $this->get(route('player.show', $other->id_player))
            ->assertOk()
            ->assertSee('MVP')
            ->assertDontSee('MVP Pertandingan')
            ->assertSee('0×');
    }

    public function test_player_can_only_mark_their_own_notifications_as_read(): void
    {
        [$teamA, $teamB] = $this->createTeams();
        $owner = $this->createPlayer($teamA, 'Pemilik Notifikasi');
        $otherPlayer = $this->createPlayer($teamB, 'Pemain Lain');
        $notification = $owner->user->notifications()->create([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'mvp_race',
            'data' => [
                'category' => 'mvp',
                'title' => 'Test',
                'body' => 'Test notification',
            ],
            'event_key' => 'test:player-scope',
        ]);

        $this->actingAs($otherPlayer->user)
            ->from('/')
            ->post(route('player.notifications.read', $notification->id))
            ->assertNotFound();
        $this->assertNull($owner->user->notifications()->findOrFail($notification->id)->read_at);

        $this->actingAs($owner->user)
            ->from('/')
            ->post(route('player.notifications.read', $notification->id))
            ->assertRedirect('/');
        $this->assertNotNull($owner->user->notifications()->findOrFail($notification->id)->read_at);
    }

    private function createTeams(): array
    {
        return collect(['A', 'B', 'Lain'])->map(fn ($suffix) => Team::create([
            'nama_tim' => "Tim {$suffix}",
            'kategori' => 'Putra',
        ]))->all();
    }

    private function createPlayer(Team $team, string $name, string $gender = 'Boys'): Player
    {
        $user = User::create([
            'name' => $name,
            'email' => strtolower(str_replace(' ', '.', $name)) . '@wikcup.test',
            'password' => 'test-password',
            'role' => 'pemain',
        ]);

        return Player::create([
            'id_user' => $user->id_user,
            'id_team' => $team->id_team,
            'nama' => $name,
            'gender' => $gender,
            'no_punggung' => 1,
            'posisi' => 'Guard',
        ])->load('user');
    }

    private function createMatch(Team $teamA, Team $teamB): MatchModel
    {
        return MatchModel::create([
            'team_a_id' => $teamA->id_team,
            'team_b_id' => $teamB->id_team,
            'tanggal' => '2026-04-15',
            'jam' => '19:00:00',
            'lokasi' => 'Lapangan Utama',
        ]);
    }

    private function createStats(Player $player, int $points, MatchModel $match): void
    {
        Statistic::create([
            'id_player' => $player->id_player,
            'id_match' => $match->id_match,
            'poin' => $points,
            'rebound' => 0,
            'assist' => 0,
            'steal' => 0,
            'block' => 0,
            'turnover' => 0,
        ]);
    }
}
