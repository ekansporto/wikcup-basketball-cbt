<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use App\Models\User;
use App\Services\PlayerNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PlayerProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $player = Player::with(['team', 'statistics.match'])->where('id_user', $user->id_user)->first();

        // Jika akun pemain belum terikat, cek apakah ada data pemain yang cocok berdasarkan nama yang belum diklaim
        if (!$player) {
            $candidate = Player::with(['team', 'statistics.match'])
                ->whereRaw('LOWER(TRIM(nama)) = ?', [strtolower(trim($user->name))])
                ->where(function ($q) {
                    $q->whereNull('id_user')
                      ->orWhereHas('user', function ($u) {
                          $u->where('email', 'like', '%@wikcup.id');
                      });
                })
                ->first();

            if ($candidate) {
                $player = $candidate;
            }
        }

        $teams = Team::orderBy('nama_tim', 'asc')->get();
        $mvpAwardCount = 0;
        if ($player) {
            $notificationService = app(\App\Services\PlayerNotificationService::class);
            foreach ($player->statistics as $stat) {
                $match = $stat->match;
                if (!$match || !$match->is_finished) {
                    continue;
                }
                $mvpResult = $notificationService->getMatchMvpCandidate($match);
                if ((int) ($mvpResult['mvp_player_id'] ?? 0) === (int) $player->id_player) {
                    $mvpAwardCount++;
                }
            }
        }

        return view('player.profil', compact('user', 'player', 'teams', 'mvpAwardCount'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $player = Player::where('id_user', $user->id_user)->first();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'id_team' => ['required', 'exists:ms_teams,id_team'],
            'no_punggung' => ['required', 'integer', 'min:0', 'max:99'],
            'posisi' => ['required', 'string', 'max:50'],
            'gender' => ['required', 'string', 'in:Boys,Girls'],
            'tinggi_badan' => ['nullable', 'numeric', 'min:120', 'max:250'],
            'berat_badan' => ['nullable', 'numeric', 'min:30', 'max:180'],
            'kelas_program' => ['nullable', 'string', 'max:100'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'id_team.required' => 'Silakan pilih tim Anda.',
            'id_team.exists' => 'Tim yang dipilih tidak valid.',
            'no_punggung.required' => 'Nomor punggung wajib diisi.',
            'posisi.required' => 'Posisi bermain wajib dipilih.',
            'gender.required' => 'Divisi/Gender wajib dipilih.',
            'gender.in' => 'Divisi yang dipilih harus Boys atau Girls.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        // Handle foto upload if present
        $fotoPath = $player ? $player->foto : null;
        if ($request->hasFile('foto')) {
            if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto')->store('players', 'public');
        }

        if ($player) {
            $player->update([
                'id_team' => $validated['id_team'],
                'nama' => $validated['nama'],
                'no_punggung' => $validated['no_punggung'],
                'posisi' => $validated['posisi'],
                'gender' => $validated['gender'],
                'tinggi_badan' => $validated['tinggi_badan'],
                'berat_badan' => $validated['berat_badan'],
                'kelas_program' => $validated['kelas_program'],
                'foto' => $fotoPath ?? $player->foto,
            ]);
        } else {
            // Sinkronisasi / Klaim Otomatis saat Pemain Baru Login (/profil):
            // Cek apakah di ms_players sudah ada data pemain dengan id_team sama,
            // nama sama persis (case-insensitive: LOWER(TRIM(nama))), dan user_id masih null
            // atau masih terhubung dengan user dummy @wikcup.id yang dibuat saat input admin.
            $existingPlayer = Player::where('id_team', $validated['id_team'])
                ->whereRaw('LOWER(TRIM(nama)) = ?', [strtolower(trim($validated['nama']))])
                ->where(function ($q) use ($user) {
                    $q->whereNull('id_user')
                      ->orWhere('id_user', $user->id_user)
                      ->orWhereHas('user', function ($u) {
                          $u->where('email', 'like', '%@wikcup.id');
                      });
                })
                ->first();

            if ($existingPlayer) {
                // JANGAN buat baris baru; perbarui baris yang sudah ada
                $oldUserId = $existingPlayer->id_user;

                $existingPlayer->update([
                    'id_user' => $user->id_user,
                    'no_punggung' => $validated['no_punggung'],
                    'posisi' => $validated['posisi'],
                    'gender' => $validated['gender'],
                    'tinggi_badan' => $validated['tinggi_badan'],
                    'berat_badan' => $validated['berat_badan'],
                    'kelas_program' => $validated['kelas_program'],
                    'foto' => $fotoPath ?? $existingPlayer->foto,
                ]);

                // Bersihkan user dummy lama jika ada agar tidak menumpuk di ms_users
                if ($oldUserId && $oldUserId != $user->id_user) {
                    $oldUser = User::find($oldUserId);
                    if ($oldUser && str_ends_with($oldUser->email, '@wikcup.id')) {
                        $oldUser->delete();
                    }
                }

                $player = $existingPlayer;
            } else {
                // Buat baris baru jika memang belum pernah diinput sama sekali
                $player = Player::create([
                    'id_user' => $user->id_user,
                    'id_team' => $validated['id_team'],
                    'nama' => $validated['nama'],
                    'no_punggung' => $validated['no_punggung'],
                    'posisi' => $validated['posisi'],
                    'gender' => $validated['gender'],
                    'tinggi_badan' => $validated['tinggi_badan'],
                    'berat_badan' => $validated['berat_badan'],
                    'kelas_program' => $validated['kelas_program'],
                    'foto' => $fotoPath,
                    'is_captain' => false,
                ]);
            }
        }

        // Also update name on user record if changed
        if ($user->name !== $validated['nama']) {
            $user->update(['name' => $validated['nama']]);
        }

        app(PlayerNotificationService::class)->sendDueMatchReminders();

        return redirect()->route('player.profile')->with('success', 'Profil pemain Anda berhasil diperbarui!');
    }
}
