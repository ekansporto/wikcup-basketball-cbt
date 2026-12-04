@extends('layouts.admin')

@section('title', 'Kelola Pemain — WIKCUP Admin')
@section('header_title', 'Kelola Pemain')

@section('content')
<style>
    .admin-player-avatar {
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        overflow: hidden;
        border-radius: 50%;
    }
    .admin-player-avatar img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }
</style>

<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100">
        <h2 class="text-lg font-extrabold text-slate-900">Daftar Pemain Turnamen</h2>
        <p class="text-xs text-slate-500 mt-0.5">Seluruh pemain dan status akun yang terhubung</p>
    </div>

    @if($temporaryPassword)
        <div class="mx-6 mt-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-xl">
            <p class="text-sm font-bold">Reset password berhasil. Berikan password sementara ini kepada pemain melalui saluran yang aman. Password ini hanya ditampilkan pada halaman ini.</p>
            <div class="mt-3 inline-flex items-center gap-3 bg-white border border-emerald-200 rounded-lg px-4 py-2">
                <span class="text-xs font-bold text-slate-500">Password sementara</span>
                <code class="font-mono font-bold select-all">{{ $temporaryPassword }}</code>
            </div>
            <p class="text-xs text-emerald-800 mt-2">Pemain wajib mengganti password setelah login.</p>
        </div>
    @endif

    <form method="GET" action="{{ route('admin.players.index') }}" class="px-6 py-4 bg-slate-50/70 border-b border-slate-200/80 flex flex-col sm:flex-row gap-3">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama pemain atau nama tim..."
               class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-medium text-slate-800 bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition shadow-sm">
        <select name="team_id" class="sm:w-56 px-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-medium text-slate-800 bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition shadow-sm">
            <option value="">Semua Tim</option>
            @foreach($teams as $team)
                <option value="{{ $team->id_team }}" {{ (string) $selectedTeam === (string) $team->id_team ? 'selected' : '' }}>
                    {{ $team->nama_tim }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">Cari</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[1050px] table-fixed text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-xs tracking-wider border-b border-slate-200">
                <tr>
                    <th class="w-[23%] px-5 py-4">Pemain</th>
                    <th class="w-[15%] px-5 py-4">Tim</th>
                    <th class="w-[24%] px-5 py-4">Email Akun</th>
                    <th class="w-[10%] px-5 py-4 text-center">No. Punggung</th>
                    <th class="w-[15%] px-5 py-4 text-center">Status Akun</th>
                    <th class="w-[13%] px-5 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium text-slate-800">
                @forelse($players as $player)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3 min-w-52">
                                <div class="admin-player-avatar bg-slate-100">
                                    <img src="{{ $player->foto_url }}" alt="Foto {{ $player->nama }}">
                                </div>
                                <span class="font-bold text-slate-900 truncate">{{ $player->nama }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4 truncate" title="{{ $player->team->nama_tim ?? 'Tim tidak tersedia' }}">{{ $player->team->nama_tim ?? 'Tim tidak tersedia' }}</td>
                        <td class="px-5 py-4">
                            @if($player->user)
                                <span class="block truncate text-xs" title="{{ $player->user->email }}">{{ $player->user->email }}</span>
                            @else
                                <span class="text-xs text-slate-400">Belum Terdaftar</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-center">{{ $player->no_punggung }}</td>
                        <td class="px-5 py-4 text-center">
                            @if($player->user)
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Sudah Terhubung</span>
                            @else
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">Belum Registrasi</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-3">
                                <button type="button"
                                        class="text-xs font-bold text-slate-700 hover:text-orange-600 transition"
                                        data-player-detail
                                        data-player-name="{{ $player->nama }}"
                                        data-player-photo="{{ $player->foto_url }}"
                                        data-player-team="{{ $player->team->nama_tim ?? 'Tim tidak tersedia' }}"
                                        data-player-number="{{ $player->no_punggung }}"
                                        data-player-position="{{ $player->posisi }}"
                                        data-player-gender="{{ $player->gender ?? '' }}"
                                        data-player-height="{{ $player->tinggi_badan ?? '' }}"
                                        data-player-weight="{{ $player->berat_badan ?? '' }}"
                                        data-player-class="{{ $player->kelas_program ?? '' }}"
                                        data-player-captain="{{ $player->is_captain ? 'Kapten' : 'Bukan Kapten' }}"
                                        data-account-email="{{ $player->user->email ?? '' }}"
                                        data-account-role="{{ $player->user->role ?? '' }}"
                                        data-account-status="{{ $player->user ? 'Sudah Terhubung' : 'Belum Registrasi' }}">
                                    Detail
                                </button>
                            @if($player->user && $player->user->isPlayer())
                                <form action="{{ route('admin.players.reset-password', $player->id_player) }}" method="POST" class="inline"
                                      onsubmit="return confirm(@js('Pastikan identitas pemain ' . $player->nama . ' dari tim ' . ($player->team->nama_tim ?? 'tidak diketahui') . '. Lanjutkan reset password?'))">
                                    @csrf
                                    <input type="hidden" name="q" value="{{ $search }}">
                                    <input type="hidden" name="team_id" value="{{ $selectedTeam }}">
                                    <button type="submit" class="text-xs font-bold text-orange-600 hover:text-orange-700 transition">Reset Password</button>
                                </form>
                            @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-400">Belum ada data pemain yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($players->hasPages())
        <div class="p-6 border-t border-slate-100">
            {{ $players->links() }}
        </div>
    @endif
</div>

<div id="playerDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true" aria-labelledby="playerDetailTitle">
    <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h2 id="playerDetailTitle" class="text-lg font-extrabold text-slate-900">Detail Pemain</h2>
            <button type="button" data-close-player-detail class="rounded-lg px-2 py-1 text-xl font-bold text-slate-400 hover:text-slate-700" aria-label="Tutup detail">&times;</button>
        </div>

        <div class="space-y-6 p-6">
            <div class="flex items-center gap-4">
                <img id="detailPlayerPhoto" src="" alt="" class="h-20 w-20 rounded-2xl bg-slate-100 object-cover">
                <div>
                    <h3 id="detailPlayerName" class="text-xl font-black text-slate-900"></h3>
                    <p id="detailPlayerTeam" class="mt-1 text-sm font-semibold text-slate-500"></p>
                </div>
            </div>

            <section>
                <h3 class="mb-3 border-b border-slate-100 pb-2 text-sm font-extrabold text-slate-900">Informasi Pemain</h3>
                <dl class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-2">
                    <div><dt class="text-xs font-bold text-slate-500">Nomor Punggung</dt><dd id="detailPlayerNumber" class="mt-1 text-sm font-semibold text-slate-800"></dd></div>
                    <div><dt class="text-xs font-bold text-slate-500">Posisi</dt><dd id="detailPlayerPosition" class="mt-1 text-sm font-semibold text-slate-800"></dd></div>
                    <div><dt class="text-xs font-bold text-slate-500">Gender</dt><dd id="detailPlayerGender" class="mt-1 text-sm font-semibold text-slate-800"></dd></div>
                    <div><dt class="text-xs font-bold text-slate-500">Tinggi Badan</dt><dd id="detailPlayerHeight" class="mt-1 text-sm font-semibold text-slate-800"></dd></div>
                    <div><dt class="text-xs font-bold text-slate-500">Berat Badan</dt><dd id="detailPlayerWeight" class="mt-1 text-sm font-semibold text-slate-800"></dd></div>
                    <div><dt class="text-xs font-bold text-slate-500">Kelas / Program</dt><dd id="detailPlayerClass" class="mt-1 text-sm font-semibold text-slate-800"></dd></div>
                    <div><dt class="text-xs font-bold text-slate-500">Status Kapten</dt><dd id="detailPlayerCaptain" class="mt-1 text-sm font-semibold text-slate-800"></dd></div>
                </dl>
            </section>

            <section>
                <h3 class="mb-3 border-b border-slate-100 pb-2 text-sm font-extrabold text-slate-900">Informasi Akun</h3>
                <dl class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-2">
                    <div><dt class="text-xs font-bold text-slate-500">Email Akun</dt><dd id="detailAccountEmail" class="mt-1 break-all text-sm font-semibold text-slate-800"></dd></div>
                    <div><dt class="text-xs font-bold text-slate-500">Role Akun</dt><dd id="detailAccountRole" class="mt-1 text-sm font-semibold text-slate-800"></dd></div>
                    <div><dt class="text-xs font-bold text-slate-500">Status Akun</dt><dd id="detailAccountStatus" class="mt-1 text-sm font-semibold text-slate-800"></dd></div>
                </dl>
            </section>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const playerDetailModal = document.getElementById('playerDetailModal');
    const playerDetailValue = (value) => value || '—';

    document.querySelectorAll('[data-player-detail]').forEach((button) => {
        button.addEventListener('click', () => {
            const data = button.dataset;

            document.getElementById('detailPlayerPhoto').src = data.playerPhoto;
            document.getElementById('detailPlayerPhoto').alt = `Foto ${data.playerName}`;
            document.getElementById('detailPlayerName').textContent = data.playerName;
            document.getElementById('detailPlayerTeam').textContent = data.playerTeam;
            document.getElementById('detailPlayerNumber').textContent = playerDetailValue(data.playerNumber);
            document.getElementById('detailPlayerPosition').textContent = playerDetailValue(data.playerPosition);
            document.getElementById('detailPlayerGender').textContent = playerDetailValue(data.playerGender);
            document.getElementById('detailPlayerHeight').textContent = data.playerHeight ? `${data.playerHeight} cm` : '—';
            document.getElementById('detailPlayerWeight').textContent = data.playerWeight ? `${data.playerWeight} kg` : '—';
            document.getElementById('detailPlayerClass').textContent = playerDetailValue(data.playerClass);
            document.getElementById('detailPlayerCaptain').textContent = playerDetailValue(data.playerCaptain);

            const notRegistered = data.accountStatus === 'Belum Registrasi';
            document.getElementById('detailAccountEmail').textContent = notRegistered ? 'Belum Registrasi' : data.accountEmail;
            document.getElementById('detailAccountRole').textContent = notRegistered ? 'Belum Registrasi' : data.accountRole;
            document.getElementById('detailAccountStatus').textContent = data.accountStatus;

            playerDetailModal.classList.remove('hidden');
            playerDetailModal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        });
    });

    const closePlayerDetail = () => {
        playerDetailModal.classList.add('hidden');
        playerDetailModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    playerDetailModal.querySelectorAll('[data-close-player-detail]').forEach((button) => {
        button.addEventListener('click', closePlayerDetail);
    });

    playerDetailModal.addEventListener('click', (event) => {
        if (event.target === playerDetailModal) {
            closePlayerDetail();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !playerDetailModal.classList.contains('hidden')) {
            closePlayerDetail();
        }
    });
</script>
@endpush
@endsection
