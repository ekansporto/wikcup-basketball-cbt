<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $updateMatchScoreSql = static function (string $matchRef): string {
            return "
                UPDATE tr_matches m
                SET
                    m.skor_tim_a = COALESCE((
                        SELECT SUM(s.poin)
                        FROM tr_statistics s
                        INNER JOIN ms_players p ON p.id_player = s.id_player
                        WHERE s.id_match = {$matchRef}.id_match
                          AND p.id_team = m.team_a_id
                    ), 0),
                    m.skor_tim_b = COALESCE((
                        SELECT SUM(s.poin)
                        FROM tr_statistics s
                        INNER JOIN ms_players p ON p.id_player = s.id_player
                        WHERE s.id_match = {$matchRef}.id_match
                          AND p.id_team = m.team_b_id
                    ), 0)
                WHERE m.id_match = {$matchRef}.id_match;
            ";
        };

        DB::unprepared('DROP TRIGGER IF EXISTS trg_update_match_score_after_insert');
        DB::unprepared("
            CREATE TRIGGER trg_update_match_score_after_insert
            AFTER INSERT ON tr_statistics
            FOR EACH ROW
            BEGIN
                {$updateMatchScoreSql('NEW')}
            END
        ");

        DB::unprepared('DROP TRIGGER IF EXISTS trg_update_match_score_after_update');
        DB::unprepared("
            CREATE TRIGGER trg_update_match_score_after_update
            AFTER UPDATE ON tr_statistics
            FOR EACH ROW
            BEGIN
                {$updateMatchScoreSql('NEW')}
            END
        ");

        DB::unprepared('DROP TRIGGER IF EXISTS trg_update_match_score_after_delete');
        DB::unprepared("
            CREATE TRIGGER trg_update_match_score_after_delete
            AFTER DELETE ON tr_statistics
            FOR EACH ROW
            BEGIN
                {$updateMatchScoreSql('OLD')}
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_update_match_score_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_update_match_score_after_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_update_match_score_after_delete');
    }
};
