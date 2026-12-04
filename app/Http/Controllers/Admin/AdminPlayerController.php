<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminPlayerController extends Controller
{
    public function index(Request $request)
    {
        return $this->renderIndex($request);
    }

    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'team_id' => ['nullable', 'integer', 'exists:ms_teams,id_team'],
        ]);

        $player = Player::with('user')->findOrFail($id);

        abort_unless($player->user && $player->user->isPlayer(), 404);

        $temporaryPassword = Str::random(20);

        $player->user->update([
            'password' => Hash::make($temporaryPassword),
        ]);

        Cache::store('file')->forever(
            User::passwordChangeRequiredCacheKey($player->user->id_user),
            true
        );

        return $this->renderIndex($request, $temporaryPassword);
    }

    private function renderIndex(Request $request, ?string $temporaryPassword = null)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'team_id' => ['nullable', 'integer', 'exists:ms_teams,id_team'],
        ]);

        $search = trim($filters['q'] ?? '');
        $selectedTeam = $filters['team_id'] ?? null;

        $players = Player::with(['team', 'user'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%')
                        ->orWhereHas('team', function ($teamQuery) use ($search) {
                            $teamQuery->where('nama_tim', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($selectedTeam, fn ($query) => $query->where('id_team', $selectedTeam))
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        $teams = Team::orderBy('nama_tim')->get();

        return view('admin.players.index', compact(
            'players',
            'teams',
            'search',
            'selectedTeam',
            'temporaryPassword'
        ));
    }
}
