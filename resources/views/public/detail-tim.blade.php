@extends('layouts.app')

@section('title', $team->nama_tim . ' — Skuad & Pemain — WIKCUP')

@section('content')
<!-- Team Header Banner -->
<div class="bg-[#0B132B] text-white py-14 border-b border-[#1E2D5A] relative overflow-hidden">
    <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-orange-600/10 blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <a href="{{ route('team.index') }}" class="inline-flex items-center text-xs font-bold text-slate-400 hover:text-orange-400 transition mb-6">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Tim
        </a>

        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
            <img src="{{ $team->logo_url }}" alt="{{ $team->nama_tim }}" class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl object-contain shrink-0">
            <div class="space-y-2 text-center sm:text-left">
                <div class="flex items-center justify-center sm:justify-start gap-2 flex-wrap">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-500/20 text-orange-400 text-xs font-extrabold uppercase tracking-wider border border-orange-500/30">
                        Official WikCup Roster
                    </div>
                    @if($team->kategori === 'Putri')
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-pink-500/20 text-pink-300 text-xs font-black uppercase tracking-wider border border-pink-500/30">
                            Divisi Putri (Girls)
                        </div>
                    @else
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-xs font-black uppercase tracking-wider border border-blue-500/30">
                            Divisi Putra (Boys)
                        </div>
                    @endif
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white">{{ $team->nama_tim }}</h1>
                <p class="text-sm text-slate-400 font-medium">Total {{ $team->players->count() }} pemain terdaftar dalam turnamen ini.</p>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div class="shrink-0">
            <h2 class="text-2xl font-black text-[#0B132B] flex items-center gap-2.5 whitespace-normal md:whitespace-nowrap">
                <span class="w-2.5 h-6 bg-[#FF5722] rounded-full inline-block shrink-0"></span>
                <span>Daftar Pemain (Roster)</span>
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 whitespace-normal md:whitespace-nowrap">Susunan pemain lengkap dan profil individu</p>
        </div>

        <!-- Search Bar Pemain -->
        <div class="relative w-full md:w-80 lg:w-96 md:max-w-md shrink-0" style="position: relative;">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400 flex items-center"
                  style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); pointer-events: none; z-index: 10;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </span>
            <input type="text" id="rosterSearchInput"
                   placeholder="Cari nama pemain atau nomor punggung..." 
                   class="w-full pl-10 pr-9 py-2.5 rounded-2xl border border-slate-200/90 text-xs sm:text-sm font-medium text-slate-800 bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition shadow-sm"
                   style="padding-left: 2.5rem; padding-right: 2.25rem;">
            <button type="button" id="rosterSearchClear" 
                    class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center text-slate-400 hover:text-slate-600 hidden"
                    style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); z-index: 10;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <div id="rosterGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($team->players as $player)
            <a href="{{ route('player.show', $player->id_player) }}" 
               class="roster-player-card bg-white rounded-3xl p-5 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-orange-200 transition group flex flex-col justify-between"
               data-player-name="{{ strtolower($player->nama) }}"
               data-player-no="{{ $player->no_punggung }}"
               data-player-pos="{{ strtolower($player->posisi) }}"
               data-player-class="{{ strtolower($player->kelas_program ?? '') }}">
                <div>
                    <!-- Player Image & Jersey Number -->
                    <div class="relative mb-4">
                        <img src="{{ $player->foto_url }}" alt="{{ $player->nama }}" class="w-full h-52 rounded-2xl object-cover bg-slate-100 border border-slate-200 group-hover:scale-[1.02] transition duration-200">
                        <span class="absolute top-2.5 left-2.5 bg-[#0B132B]/90 backdrop-blur text-white text-xs font-black px-2.5 py-1 rounded-xl shadow border border-slate-700">
                            #{{ $player->no_punggung }}
                        </span>
                        @if($player->is_captain)
                            <span class="absolute top-2.5 right-2.5 bg-amber-400 text-slate-950 text-[10px] font-black px-2 py-0.5 rounded-lg shadow uppercase tracking-wider">
                                CAPTAIN
                            </span>
                        @endif
                    </div>

                    <!-- Player Name & Position -->
                    <div class="space-y-1">
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-orange-600">
                            {{ $player->posisi }}
                        </div>
                        <h3 class="font-black text-base text-[#0B132B] group-hover:text-orange-600 transition leading-snug">
                            {{ $player->nama }}
                        </h3>
                        @if($player->kelas_program)
                            <p class="text-xs text-slate-500 font-medium">{{ $player->kelas_program }}</p>
                        @endif
                    </div>
                </div>

                <!-- Stats summary mini bar -->
                <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-400 font-semibold">{{ $player->tinggi_badan ? $player->tinggi_badan . ' cm' : '' }}</span>
                    <span class="font-bold text-orange-600 group-hover:translate-x-1 transition flex items-center gap-0.5">
                        Lihat Profil →
                    </span>
                </div>
            </a>
        @empty
            <div class="col-span-4 bg-white rounded-3xl p-12 text-center border border-slate-200 text-slate-500 shadow-sm">
                Belum ada data pemain untuk tim ini.
            </div>
        @endforelse

        <!-- Pesan Real-time: Data Tidak Ditemukan -->
        <div id="rosterNoResults" class="hidden col-span-1 sm:col-span-2 md:col-span-3 lg:col-span-4 bg-white rounded-3xl p-12 text-center border border-slate-200 text-slate-500 shadow-sm">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 text-slate-400 mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <p class="font-bold text-slate-800 text-base">Data tidak ditemukan</p>
            <p class="text-xs text-slate-500 mt-1">Tidak ada pemain yang cocok dengan kata kunci "<span id="rosterSearchKeyword" class="font-semibold text-slate-700"></span>"</p>
        </div>
    </div>

    <!-- SECTION: RIWAYAT & JADWAL PERTANDINGAN TIM -->
    <div class="mt-16 pt-12 border-t border-slate-200/80">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-black text-[#0B132B] flex items-center gap-2.5">
                    <span class="w-2.5 h-6 bg-[#FF5722] rounded-full inline-block shrink-0"></span>
                    <span>Riwayat & Jadwal Pertandingan</span>
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Rekap hasil pertandingan dan jadwal laga {{ $team->nama_tim }}</p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    {{ $wins }} Menang
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    {{ $losses }} Kalah
                </span>
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                    {{ $matches->count() }} Total Laga
                </span>
            </div>
        </div>

        @if($matches->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($matches as $m)
                    @php
                        $isTeamA = $m->team_a_id == $team->id_team;
                        $myScore = $isTeamA ? $m->skor_tim_a : $m->skor_tim_b;
                        $oppScore = $isTeamA ? $m->skor_tim_b : $m->skor_tim_a;
                    @endphp
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-slate-300 transition flex flex-col justify-between">
                        <div>
                            <!-- Header Status & Tanggal -->
                            <div class="flex items-center justify-between gap-2 pb-3.5 border-b border-slate-100 flex-wrap">
                                <div class="flex items-center gap-2 flex-wrap">
                                    @if($m->is_finished)
                                        @if($myScore > $oppScore)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Menang
                                            </span>
                                        @elseif($myScore < $oppScore)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200">
                                                Kalah
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200">
                                                Seri
                                            </span>
                                        @endif
                                    @elseif($m->is_today)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-rose-100 text-rose-700 border border-rose-200 animate-pulse">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                            Hari Ini
                                        </span>
                                    @elseif($m->tanggal && $m->tanggal->lt(\Carbon\Carbon::today()))
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-slate-100 text-slate-600 border border-slate-200">
                                            Menunggu Hasil
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-orange-50 text-orange-700 border border-orange-200/60">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            Mendatang
                                        </span>
                                    @endif

                                    @if($m->babak)
                                        <span class="text-[11px] font-bold text-slate-500 bg-slate-50 px-2.5 py-0.5 rounded-full border border-slate-200/80">
                                            {{ $m->babak_label }}
                                        </span>
                                    @endif
                                </div>

                                <span class="text-[11px] font-bold text-slate-500 inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $m->formatted_date }} • {{ $m->formatted_time }}
                                </span>
                            </div>

                            <!-- Teams Face-Off & Score -->
                            <div class="grid grid-cols-7 items-center py-6 gap-2">
                                <!-- Team A -->
                                <div class="col-span-2 flex flex-col items-center text-center">
                                    @if($m->teamA)
                                        <img src="{{ $m->teamA->logo_url }}" alt="{{ $m->teamA->nama_tim }}" class="w-14 h-14 rounded-2xl object-contain mb-2 shrink-0">
                                        <a href="{{ route('team.show', $m->teamA->id_team) }}" class="font-extrabold text-xs sm:text-sm line-clamp-2 hover:text-orange-600 transition {{ $m->team_a_id == $team->id_team ? 'text-orange-600' : 'text-[#0B132B]' }}">
                                            {{ $m->teamA->nama_tim }}
                                        </a>
                                    @else
                                        <span class="text-xs font-bold text-slate-400">TBD</span>
                                    @endif
                                </div>

                                <!-- Center Score or VS -->
                                <div class="col-span-3 flex items-center justify-center gap-2.5 text-center">
                                    @if($m->is_finished)
                                        <span class="text-2xl sm:text-3xl font-black {{ $m->skor_tim_a >= $m->skor_tim_b ? 'text-orange-600' : 'text-[#0B132B]' }}">
                                            {{ $m->skor_tim_a }}
                                        </span>
                                        <span class="text-slate-300 text-xl font-bold">-</span>
                                        <span class="text-2xl sm:text-3xl font-black {{ $m->skor_tim_b >= $m->skor_tim_a ? 'text-orange-600' : 'text-[#0B132B]' }}">
                                            {{ $m->skor_tim_b }}
                                        </span>
                                    @else
                                        <span class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 inline-flex items-center justify-center font-black text-xs text-[#FF5722]">
                                            VS
                                        </span>
                                    @endif
                                </div>

                                <!-- Team B -->
                                <div class="col-span-2 flex flex-col items-center text-center">
                                    @if($m->teamB)
                                        <img src="{{ $m->teamB->logo_url }}" alt="{{ $m->teamB->nama_tim }}" class="w-14 h-14 rounded-2xl object-contain mb-2 shrink-0">
                                        <a href="{{ route('team.show', $m->teamB->id_team) }}" class="font-extrabold text-xs sm:text-sm line-clamp-2 hover:text-orange-600 transition {{ $m->team_b_id == $team->id_team ? 'text-orange-600' : 'text-[#0B132B]' }}">
                                            {{ $m->teamB->nama_tim }}
                                        </a>
                                    @else
                                        <span class="text-xs font-bold text-slate-400">TBD</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-medium inline-flex items-center gap-1 truncate">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span class="truncate">{{ $m->lokasi }}</span>
                            </span>
                            @if($m->is_finished)
                                <a href="{{ route('result.show', $m->id_match) }}" class="font-bold text-orange-600 hover:text-orange-700 whitespace-nowrap shrink-0">
                                    Lihat Box Score &rarr;
                                </a>
                            @else
                                <a href="{{ route('schedule.index') }}" class="font-bold text-slate-600 hover:text-orange-600 whitespace-nowrap shrink-0">
                                    Lihat Jadwal &rarr;
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 text-slate-500 shadow-sm">
                <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="font-bold text-slate-700">Belum ada riwayat atau jadwal pertandingan</p>
                <p class="text-xs text-slate-400 mt-1">Pertandingan untuk {{ $team->nama_tim }} akan muncul di sini setelah dijadwalkan oleh panitia.</p>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('rosterSearchInput');
    const searchClear = document.getElementById('rosterSearchClear');
    const cards = document.querySelectorAll('.roster-player-card');
    const noResults = document.getElementById('rosterNoResults');
    const keywordSpan = document.getElementById('rosterSearchKeyword');

    function filterRoster() {
        const query = searchInput.value.toLowerCase().trim();

        if (query.length > 0) {
            searchClear.classList.remove('hidden');
        } else {
            searchClear.classList.add('hidden');
        }

        let visibleCount = 0;
        cards.forEach(card => {
            const name = card.getAttribute('data-player-name') || '';
            const no = card.getAttribute('data-player-no') || '';
            const pos = card.getAttribute('data-player-pos') || '';
            const cls = card.getAttribute('data-player-class') || '';

            if (name.includes(query) || no.includes(query) || pos.includes(query) || cls.includes(query)) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (visibleCount === 0 && cards.length > 0) {
            if (keywordSpan) keywordSpan.textContent = searchInput.value;
            if (noResults) noResults.classList.remove('hidden');
        } else {
            if (noResults) noResults.classList.add('hidden');
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterRoster);
    }

    if (searchClear) {
        searchClear.addEventListener('click', function() {
            searchInput.value = '';
            filterRoster();
            searchInput.focus();
        });
    }
});
</script>
@endpush
@endsection

