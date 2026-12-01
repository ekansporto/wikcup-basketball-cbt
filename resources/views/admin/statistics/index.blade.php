@extends('layouts.admin')

@section('title', 'Kelola Box Score & Statistik Total — WIKCUP Admin')
@section('header_title', 'Kelola Box Score & Statistik Total')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar & Match Selector -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-orange-600 text-xs font-bold uppercase tracking-wider mb-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Box Score & Input Statistik Total
            </div>
            <h2 class="text-xl font-black text-slate-900">Statistik Pertandingan (Box Score)</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pilih pertandingan untuk mengisi atau mengubah statistik lengkap setiap pemain dari kedua tim.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Match Selector Form -->
            <form action="{{ route('admin.statistics.index') }}" method="GET" class="flex items-center gap-2">
                <label for="match_select" class="text-xs font-bold text-slate-600 uppercase tracking-wider hidden sm:inline whitespace-nowrap">Pilih Laga:</label>
                <select name="match_id" id="match_select" onchange="this.form.submit()" 
                        class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-bold text-slate-800 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-orange-500 outline-none shadow-sm">
                    @forelse($matches as $m)
                        <option value="{{ $m->id_match }}" {{ $matchId == $m->id_match ? 'selected' : '' }}>
                            {{ $m->teamA->nama_tim }} ({{ $m->skor_tim_a ?? 0 }}) vs ({{ $m->skor_tim_b ?? 0 }}) {{ $m->teamB->nama_tim }} — {{ $m->formatted_date }}
                        </option>
                    @empty
                        <option value="">-- Belum Ada Jadwal Pertandingan --</option>
                    @endforelse
                </select>
            </form>

            <!-- Export Excel Button -->
            <a href="{{ route('admin.statistics.export.excel') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl px-4 py-2.5 text-xs font-semibold inline-flex items-center gap-2 shadow-sm transition whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export Excel
            </a>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- PANEL: REKOMENDASI MVP TURNAMEN (OTOMATIS & COLLAPSIBLE) -->
    <!-- ========================================================================= -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base sm:text-lg font-black text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-5 bg-orange-600 rounded-full inline-block shrink-0"></span>
                    Rekomendasi MVP Turnamen (Otomatis)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Dihitung otomatis dan real-time dari akumulasi Box Score: (PTS + REB + AST + STL + BLK) - TO</p>
            </div>
            <div class="flex items-center gap-2.5 shrink-0">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 border border-slate-200 text-xs font-bold text-slate-700">
                    <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    Live Efficiency Ranking
                </span>
                <button type="button" onclick="toggleMvpPanel()" id="mvpToggleBtn"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shadow-sm">
                    <span id="mvpToggleText">Tampilkan</span>
                    <svg id="mvpToggleIcon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mvpPanelContent" class="hidden pt-5 mt-5 border-t border-slate-100">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
            <!-- Kolom Kiri: Top 3 Kandidat MVP Putra -->
            <div class="bg-slate-50 rounded-2xl p-4 sm:p-5 border border-slate-200/80 flex flex-col justify-between h-full">
                <div>
                    <div class="flex items-center justify-between mb-3.5 pb-2.5 border-b border-slate-200">
                        <span class="text-xs font-black uppercase tracking-wider text-blue-700 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span> Top 3 Kandidat MVP Putra
                        </span>
                        <span class="text-[11px] font-bold text-slate-500">Divisi Boys</span>
                    </div>

                    <div class="space-y-2.5">
                        @forelse($mvpBoysTop3 as $idx => $mvp)
                            <div class="bg-white rounded-xl p-3 border border-slate-200 shadow-sm flex items-center justify-between gap-3 hover:border-orange-200 transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-7 h-7 rounded-lg flex items-center justify-center font-black text-xs shrink-0 {{ $idx === 0 ? 'bg-amber-400 text-slate-950 shadow-sm' : ($idx === 1 ? 'bg-slate-200 text-slate-700' : 'bg-orange-100 text-orange-700') }}">
                                        #{{ $idx + 1 }}
                                    </span>
                                    <img src="{{ $mvp->player->foto_url }}" alt="{{ $mvp->player->nama }}" class="w-9 h-9 rounded-xl object-cover bg-slate-100 border border-slate-200 shrink-0">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="font-extrabold text-sm text-slate-900 truncate">{{ $mvp->player->nama }}</span>
                                            <span class="text-[11px] font-bold text-orange-600 shrink-0">#{{ $mvp->player->no_punggung }}</span>
                                            @if($mvp->player->is_captain)
                                                <span class="bg-amber-50 text-amber-700 border border-amber-200 px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase">
                                                    CAPTAIN
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-500 truncate mt-0.5">
                                            {{ $mvp->player->team ? $mvp->player->team->nama_tim : '-' }}
                                        </div>
                                        <div class="text-[10px] font-semibold text-slate-400 mt-1 flex items-center gap-1.5 flex-wrap">
                                            <span>{{ $mvp->gp }} GP</span>
                                            <span>&bull;</span>
                                            <span class="text-slate-600 font-bold">{{ $mvp->sum_poin }} PTS</span>
                                            <span>&bull;</span>
                                            <span>{{ $mvp->sum_rebound }} REB</span>
                                            <span>&bull;</span>
                                            <span>{{ $mvp->sum_assist }} AST</span>
                                            <span>&bull;</span>
                                            <span>{{ $mvp->sum_steal }} STL</span>
                                            <span>&bull;</span>
                                            <span>{{ $mvp->sum_block }} BLK</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 pl-2">
                                    <span class="text-[9px] font-extrabold uppercase tracking-wider text-slate-400 block leading-none">MVP SCORE</span>
                                    <span class="text-base sm:text-lg font-black text-orange-600 leading-tight">{{ $mvp->mvp_score }}</span>
                                    <span class="text-[10px] font-bold text-slate-400 block leading-none">{{ $mvp->mvp_rating }} /g</span>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center text-xs text-slate-400 font-medium">
                                Belum ada data statistik pemain divisi Putra.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Top 3 Kandidat MVP Putri -->
            <div class="bg-slate-50 rounded-2xl p-4 sm:p-5 border border-slate-200/80 flex flex-col justify-between h-full">
                <div>
                    <div class="flex items-center justify-between mb-3.5 pb-2.5 border-b border-slate-200">
                        <span class="text-xs font-black uppercase tracking-wider text-pink-700 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-pink-600"></span> Top 3 Kandidat MVP Putri
                        </span>
                        <span class="text-[11px] font-bold text-slate-500">Divisi Girls</span>
                    </div>

                    <div class="space-y-2.5">
                        @forelse($mvpGirlsTop3 as $idx => $mvp)
                            <div class="bg-white rounded-xl p-3 border border-slate-200 shadow-sm flex items-center justify-between gap-3 hover:border-pink-200 transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-7 h-7 rounded-lg flex items-center justify-center font-black text-xs shrink-0 {{ $idx === 0 ? 'bg-amber-400 text-slate-950 shadow-sm' : ($idx === 1 ? 'bg-slate-200 text-slate-700' : 'bg-pink-100 text-pink-700') }}">
                                        #{{ $idx + 1 }}
                                    </span>
                                    <img src="{{ $mvp->player->foto_url }}" alt="{{ $mvp->player->nama }}" class="w-9 h-9 rounded-xl object-cover bg-slate-100 border border-slate-200 shrink-0">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="font-extrabold text-sm text-slate-900 truncate">{{ $mvp->player->nama }}</span>
                                            <span class="text-[11px] font-bold text-pink-600 shrink-0">#{{ $mvp->player->no_punggung }}</span>
                                            @if($mvp->player->is_captain)
                                                <span class="bg-amber-50 text-amber-700 border border-amber-200 px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase">
                                                    CAPTAIN
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-500 truncate mt-0.5">
                                            {{ $mvp->player->team ? $mvp->player->team->nama_tim : '-' }}
                                        </div>
                                        <div class="text-[10px] font-semibold text-slate-400 mt-1 flex items-center gap-1.5 flex-wrap">
                                            <span>{{ $mvp->gp }} GP</span>
                                            <span>&bull;</span>
                                            <span class="text-slate-600 font-bold">{{ $mvp->sum_poin }} PTS</span>
                                            <span>&bull;</span>
                                            <span>{{ $mvp->sum_rebound }} REB</span>
                                            <span>&bull;</span>
                                            <span>{{ $mvp->sum_assist }} AST</span>
                                            <span>&bull;</span>
                                            <span>{{ $mvp->sum_steal }} STL</span>
                                            <span>&bull;</span>
                                            <span>{{ $mvp->sum_block }} BLK</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 pl-2">
                                    <span class="text-[9px] font-extrabold uppercase tracking-wider text-slate-400 block leading-none">MVP SCORE</span>
                                    <span class="text-base sm:text-lg font-black text-orange-600 leading-tight">{{ $mvp->mvp_score }}</span>
                                    <span class="text-[10px] font-bold text-slate-400 block leading-none">{{ $mvp->mvp_rating }} /g</span>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center text-xs text-slate-400 font-medium">
                                Belum ada data statistik pemain divisi Putri.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>

    @if(!$selectedMatch)
        <div class="bg-white rounded-3xl p-12 border border-slate-200 text-center shadow-sm">
            <div class="w-16 h-16 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Tidak ada pertandingan yang dipilih</h3>
            <p class="text-slate-500 text-sm mt-1 mb-6">Silakan buat jadwal pertandingan terlebih dahulu di menu Jadwal & Skor.</p>
            <a href="{{ route('admin.matches.create') }}" class="px-5 py-2.5 bg-orange-600 hover:bg-orange-500 text-white font-bold text-xs rounded-xl shadow-sm transition">
                + Tambah Jadwal Pertandingan
            </a>
        </div>
    @else

        <!-- Selected Match Overview Banner -->
        <div class="bg-slate-900 text-white rounded-3xl p-6 border border-slate-800 shadow-md">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                
                <!-- Tim A -->
                <div class="flex items-center gap-4 text-right flex-1 justify-end">
                    <div>
                        <h3 class="text-lg sm:text-xl font-black text-white">{{ $selectedMatch->teamA->nama_tim }}</h3>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Tim A (Home)</p>
                    </div>
                    <img src="{{ $selectedMatch->teamA->logo_url }}" alt="" class="w-12 h-12 rounded-2xl object-contain shrink-0">
                </div>

                <!-- Match VS & Score Badge -->
                <div class="text-center px-6 py-2 bg-slate-800/80 rounded-2xl border border-slate-700/60 shrink-0">
                    <div class="text-xs font-bold text-orange-400 uppercase tracking-widest mb-1">
                        {{ $selectedMatch->formatted_date }} • {{ $selectedMatch->formatted_time }}
                    </div>
                    <div class="flex items-center justify-center gap-3 text-2xl sm:text-3xl font-black">
                        <span id="header_score_a" class="text-orange-400">{{ $selectedMatch->skor_tim_a ?? 0 }}</span>
                        <span class="text-slate-500 text-xl">-</span>
                        <span id="header_score_b" class="text-orange-400">{{ $selectedMatch->skor_tim_b ?? 0 }}</span>
                    </div>
                    <div class="text-[11px] text-slate-400 mt-1 inline-flex items-center justify-center gap-1">
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>{{ $selectedMatch->lokasi }}</span>
                    </div>
                </div>

                <!-- Tim B -->
                <div class="flex items-center gap-4 text-left flex-1 justify-start">
                    <img src="{{ $selectedMatch->teamB->logo_url }}" alt="" class="w-12 h-12 rounded-2xl object-contain shrink-0">
                    <div>
                        <h3 class="text-lg sm:text-xl font-black text-white">{{ $selectedMatch->teamB->nama_tim }}</h3>
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Tim B (Away)</p>
                    </div>
                </div>

            </div>

            <div class="mt-4 pt-4 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-2">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Skor pertandingan pada tabel jadwal dan seluruh halaman web publik otomatis disinkronkan dari kalkulasi total poin di bawah.</span>
                </div>
                <form action="{{ route('admin.statistics.match.clear', $selectedMatch->id_match) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mereset seluruh statistik dan skor pertandingan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-rose-400 hover:text-rose-300 font-bold underline transition">
                        Reset Semua Box Score Laga Ini
                    </button>
                </form>
            </div>
        </div>

        <!-- Box Score Batch Edit Form -->
        <form action="{{ route('admin.statistics.batch.update', $selectedMatch->id_match) }}" method="POST" id="boxScoreForm">
            @csrf
            @method('PUT')

            <!-- ========================================== -->
            <!-- 1. TIM A BOX SCORE TABLE -->
            <!-- ========================================== -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden mb-8">
                <div class="p-5 bg-gradient-to-r from-orange-50/70 to-white border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ $selectedMatch->teamA->logo_url }}" class="w-10 h-10 object-contain rounded-xl bg-white p-1 border border-slate-200 shadow-sm">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">
                                Box Score Tim A: {{ $selectedMatch->teamA->nama_tim }}
                            </h3>
                            <p class="text-xs text-slate-500">Daftar statistik seluruh pemain tim ini</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="px-3 py-1.5 rounded-xl bg-orange-100/80 text-orange-800 font-extrabold text-xs">
                            Total Poin Tim A: <span id="team_a_total_pts" class="text-sm font-black text-orange-600 ml-1">0</span> PTS
                        </div>
                        <button type="button" onclick="openAddPlayerModal({{ $selectedMatch->teamA->id_team }}, '{{ addslashes($selectedMatch->teamA->nama_tim) }}')" 
                                class="px-3 py-1.5 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs transition shadow-sm">
                            + Tambah Pemain ke Tim A
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="text-slate-600 bg-slate-50 font-bold uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-3 sticky left-0 bg-slate-50 z-10 shadow-[1px_0_0_0_#e2e8f0]">Pemain</th>
                                <th class="px-2 py-3 text-center">MIN</th>
                                <th class="px-2 py-3 text-center text-orange-600 bg-orange-50/50">PTS</th>
                                <th class="px-2 py-3 text-center">REB</th>
                                <th class="px-2 py-3 text-center">AST</th>
                                <th class="px-2 py-3 text-center">STL</th>
                                <th class="px-2 py-3 text-center">BLK</th>
                                <th class="px-2 py-3 text-center bg-blue-50/40 text-blue-700">3PM</th>
                                <th class="px-2 py-3 text-center bg-blue-50/40 text-blue-700">3PA</th>
                                <th class="px-2 py-3 text-center bg-emerald-50/40 text-emerald-700">2PM</th>
                                <th class="px-2 py-3 text-center bg-emerald-50/40 text-emerald-700">2PA</th>
                                <th class="px-2 py-3 text-center bg-amber-50/40 text-amber-700">FTM</th>
                                <th class="px-2 py-3 text-center bg-amber-50/40 text-amber-700">FTA</th>
                                <th class="px-2 py-3 text-center text-rose-600">TO</th>
                                <th class="px-2 py-3 text-center text-rose-600">FOUL</th>
                                <th class="px-2 py-3 text-center">+/-</th>
                                <th class="px-3 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-800">
                            @forelse($selectedMatch->teamA->players as $player)
                                @php $s = $statsMap->get($player->id_player); @endphp
                                <tr class="hover:bg-slate-50/80 transition stat-row team-a-row">
                                    <!-- Player Info Sticky -->
                                    <td class="px-4 py-2.5 sticky left-0 bg-white z-10 shadow-[1px_0_0_0_#e2e8f0] whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <img src="{{ $player->foto_url }}" alt="{{ $player->nama }}" class="w-8 h-8 rounded-lg object-cover bg-slate-100 border border-slate-200 shrink-0">
                                            <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-800 flex items-center justify-center font-bold text-[11px] shrink-0">
                                                #{{ $player->no_punggung }}
                                            </span>
                                            <div>
                                                <span class="font-bold text-slate-900 block text-xs">
                                                    {{ $player->nama }}
                                                    @if($player->is_captain)
                                                        <span class="ml-1.5 bg-amber-50 text-amber-700 border border-amber-200 px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider">CAPTAIN</span>
                                                    @endif
                                                </span>
                                                <span class="text-[10px] text-slate-400 font-normal">{{ $player->posisi }} • {{ $player->gender }}</span>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- MIN -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="text" name="stats[{{ $player->id_player }}][minutes]" value="{{ $s->minutes ?? '20:00' }}" 
                                               class="w-14 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs font-semibold focus:ring-1 focus:ring-orange-500 outline-none">
                                    </td>

                                    <!-- PTS -->
                                    <td class="px-1.5 py-2 text-center bg-orange-50/30">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][poin]" value="{{ $s->poin ?? 0 }}" 
                                               class="w-14 text-center py-1 px-1 rounded-lg border border-orange-300 bg-white text-xs font-black text-orange-600 focus:ring-2 focus:ring-orange-500 outline-none stat-input-pts stat-input-a">
                                    </td>

                                    <!-- REB -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][rebound]" value="{{ $s->rebound ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs font-bold text-slate-800 focus:ring-1 focus:ring-orange-500 outline-none stat-input-reb-a">
                                    </td>

                                    <!-- AST -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][assist]" value="{{ $s->assist ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs font-bold text-slate-800 focus:ring-1 focus:ring-orange-500 outline-none stat-input-ast-a">
                                    </td>

                                    <!-- STL -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][steal]" value="{{ $s->steal ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-slate-700 focus:ring-1 focus:ring-orange-500 outline-none">
                                    </td>

                                    <!-- BLK -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][block]" value="{{ $s->block ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-slate-700 focus:ring-1 focus:ring-orange-500 outline-none">
                                    </td>

                                    <!-- 3PM -->
                                    <td class="px-1.5 py-2 text-center bg-blue-50/20">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][three_point_made]" value="{{ $s->three_point_made ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-blue-300 bg-blue-50/50 text-xs font-bold text-blue-700 focus:ring-1 focus:ring-blue-500 outline-none">
                                    </td>

                                    <!-- 3PA -->
                                    <td class="px-1.5 py-2 text-center bg-blue-50/20">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][three_point_attempted]" value="{{ $s->three_point_attempted ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-slate-700 focus:ring-1 focus:ring-blue-500 outline-none">
                                    </td>

                                    <!-- 2PM -->
                                    <td class="px-1.5 py-2 text-center bg-emerald-50/20">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][two_point_made]" value="{{ $s->two_point_made ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-emerald-300 bg-emerald-50/50 text-xs font-bold text-emerald-700 focus:ring-1 focus:ring-emerald-500 outline-none">
                                    </td>

                                    <!-- 2PA -->
                                    <td class="px-1.5 py-2 text-center bg-emerald-50/20">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][two_point_attempted]" value="{{ $s->two_point_attempted ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-slate-700 focus:ring-1 focus:ring-emerald-500 outline-none">
                                    </td>

                                    <!-- FTM -->
                                    <td class="px-1.5 py-2 text-center bg-amber-50/20">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][free_throw_made]" value="{{ $s->free_throw_made ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-amber-300 bg-amber-50/50 text-xs font-bold text-amber-700 focus:ring-1 focus:ring-amber-500 outline-none">
                                    </td>

                                    <!-- FTA -->
                                    <td class="px-1.5 py-2 text-center bg-amber-50/20">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][free_throw_attempted]" value="{{ $s->free_throw_attempted ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-slate-700 focus:ring-1 focus:ring-amber-500 outline-none">
                                    </td>

                                    <!-- TO -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][turnover]" value="{{ $s->turnover ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-rose-600 focus:ring-1 focus:ring-rose-500 outline-none">
                                    </td>

                                    <!-- FOUL -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][foul]" value="{{ $s->foul ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-rose-600 focus:ring-1 focus:ring-rose-500 outline-none">
                                    </td>

                                    <!-- +/- -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" name="stats[{{ $player->id_player }}][plus_minus]" value="{{ $s->plus_minus ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-slate-600 focus:ring-1 focus:ring-slate-500 outline-none">
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-3 py-2 text-right whitespace-nowrap space-x-2">
                                        <button type="button" onclick="openEditPlayerModal({{ $player->id_player }}, '{{ addslashes($player->nama) }}', {{ $player->id_team }}, {{ $player->no_punggung }}, '{{ addslashes($player->posisi) }}', '{{ $player->gender }}', '{{ addslashes($player->kelas_program ?? '') }}', {{ $player->is_captain ? 'true' : 'false' }})" class="text-blue-600 hover:text-blue-800 text-[10px] font-bold">
                                            Edit
                                        </button>
                                        @if($s)
                                            <button type="button" onclick="deleteStatRow({{ $s->id_statistic }})" class="text-rose-500 hover:text-rose-700 text-[10px] font-bold">
                                                Hapus Stat
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="17" class="px-6 py-6 text-center text-slate-400">
                                        Belum ada pemain di tim ini. Klik tombol <button type="button" onclick="openAddPlayerModal({{ $selectedMatch->teamA->id_team }}, '{{ addslashes($selectedMatch->teamA->nama_tim) }}')" class="text-orange-600 font-bold underline">+ Tambah Pemain</button> untuk menambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>


            <!-- ========================================== -->
            <!-- 2. TIM B BOX SCORE TABLE -->
            <!-- ========================================== -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden mb-8">
                <div class="p-5 bg-gradient-to-r from-blue-50/70 to-white border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ $selectedMatch->teamB->logo_url }}" class="w-10 h-10 object-contain rounded-xl bg-white p-1 border border-slate-200 shadow-sm">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">
                                Box Score Tim B: {{ $selectedMatch->teamB->nama_tim }}
                            </h3>
                            <p class="text-xs text-slate-500">Daftar statistik seluruh pemain tim ini</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="px-3 py-1.5 rounded-xl bg-blue-100/80 text-blue-900 font-extrabold text-xs">
                            Total Poin Tim B: <span id="team_b_total_pts" class="text-sm font-black text-blue-700 ml-1">0</span> PTS
                        </div>
                        <button type="button" onclick="openAddPlayerModal({{ $selectedMatch->teamB->id_team }}, '{{ addslashes($selectedMatch->teamB->nama_tim) }}')" 
                                class="px-3 py-1.5 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs transition shadow-sm">
                            + Tambah Pemain ke Tim B
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="text-slate-600 bg-slate-50 font-bold uppercase tracking-wider border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-3 sticky left-0 bg-slate-50 z-10 shadow-[1px_0_0_0_#e2e8f0]">Pemain</th>
                                <th class="px-2 py-3 text-center">MIN</th>
                                <th class="px-2 py-3 text-center text-orange-600 bg-orange-50/50">PTS</th>
                                <th class="px-2 py-3 text-center">REB</th>
                                <th class="px-2 py-3 text-center">AST</th>
                                <th class="px-2 py-3 text-center">STL</th>
                                <th class="px-2 py-3 text-center">BLK</th>
                                <th class="px-2 py-3 text-center bg-blue-50/40 text-blue-700">3PM</th>
                                <th class="px-2 py-3 text-center bg-blue-50/40 text-blue-700">3PA</th>
                                <th class="px-2 py-3 text-center bg-emerald-50/40 text-emerald-700">2PM</th>
                                <th class="px-2 py-3 text-center bg-emerald-50/40 text-emerald-700">2PA</th>
                                <th class="px-2 py-3 text-center bg-amber-50/40 text-amber-700">FTM</th>
                                <th class="px-2 py-3 text-center bg-amber-50/40 text-amber-700">FTA</th>
                                <th class="px-2 py-3 text-center text-rose-600">TO</th>
                                <th class="px-2 py-3 text-center text-rose-600">FOUL</th>
                                <th class="px-2 py-3 text-center">+/-</th>
                                <th class="px-3 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-800">
                            @forelse($selectedMatch->teamB->players as $player)
                                @php $s = $statsMap->get($player->id_player); @endphp
                                <tr class="hover:bg-slate-50/80 transition stat-row team-b-row">
                                    <!-- Player Info Sticky -->
                                    <td class="px-4 py-2.5 sticky left-0 bg-white z-10 shadow-[1px_0_0_0_#e2e8f0] whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <img src="{{ $player->foto_url }}" alt="{{ $player->nama }}" class="w-8 h-8 rounded-lg object-cover bg-slate-100 border border-slate-200 shrink-0">
                                            <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-800 flex items-center justify-center font-bold text-[11px] shrink-0">
                                                #{{ $player->no_punggung }}
                                            </span>
                                            <div>
                                                <span class="font-bold text-slate-900 block text-xs">
                                                    {{ $player->nama }}
                                                    @if($player->is_captain)
                                                        <span class="ml-1.5 bg-amber-50 text-amber-700 border border-amber-200 px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider">CAPTAIN</span>
                                                    @endif
                                                </span>
                                                <span class="text-[10px] text-slate-400 font-normal">{{ $player->posisi }} • {{ $player->gender }}</span>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- MIN -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="text" name="stats[{{ $player->id_player }}][minutes]" value="{{ $s->minutes ?? '20:00' }}" 
                                               class="w-14 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs font-semibold focus:ring-1 focus:ring-orange-500 outline-none">
                                    </td>

                                    <!-- PTS -->
                                    <td class="px-1.5 py-2 text-center bg-orange-50/30">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][poin]" value="{{ $s->poin ?? 0 }}" 
                                               class="w-14 text-center py-1 px-1 rounded-lg border border-orange-300 bg-white text-xs font-black text-orange-600 focus:ring-2 focus:ring-orange-500 outline-none stat-input-pts stat-input-b">
                                    </td>

                                    <!-- REB -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][rebound]" value="{{ $s->rebound ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs font-bold text-slate-800 focus:ring-1 focus:ring-orange-500 outline-none stat-input-reb-b">
                                    </td>

                                    <!-- AST -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][assist]" value="{{ $s->assist ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs font-bold text-slate-800 focus:ring-1 focus:ring-orange-500 outline-none stat-input-ast-b">
                                    </td>

                                    <!-- STL -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][steal]" value="{{ $s->steal ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-slate-700 focus:ring-1 focus:ring-orange-500 outline-none">
                                    </td>

                                    <!-- BLK -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][block]" value="{{ $s->block ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-slate-700 focus:ring-1 focus:ring-orange-500 outline-none">
                                    </td>

                                    <!-- 3PM -->
                                    <td class="px-1.5 py-2 text-center bg-blue-50/20">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][three_point_made]" value="{{ $s->three_point_made ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-blue-300 bg-blue-50/50 text-xs font-bold text-blue-700 focus:ring-1 focus:ring-blue-500 outline-none">
                                    </td>

                                    <!-- 3PA -->
                                    <td class="px-1.5 py-2 text-center bg-blue-50/20">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][three_point_attempted]" value="{{ $s->three_point_attempted ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-slate-700 focus:ring-1 focus:ring-blue-500 outline-none">
                                    </td>

                                    <!-- 2PM -->
                                    <td class="px-1.5 py-2 text-center bg-emerald-50/20">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][two_point_made]" value="{{ $s->two_point_made ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-emerald-300 bg-emerald-50/50 text-xs font-bold text-emerald-700 focus:ring-1 focus:ring-emerald-500 outline-none">
                                    </td>

                                    <!-- 2PA -->
                                    <td class="px-1.5 py-2 text-center bg-emerald-50/20">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][two_point_attempted]" value="{{ $s->two_point_attempted ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-slate-700 focus:ring-1 focus:ring-emerald-500 outline-none">
                                    </td>

                                    <!-- FTM -->
                                    <td class="px-1.5 py-2 text-center bg-amber-50/20">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][free_throw_made]" value="{{ $s->free_throw_made ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-amber-300 bg-amber-50/50 text-xs font-bold text-amber-700 focus:ring-1 focus:ring-amber-500 outline-none">
                                    </td>

                                    <!-- FTA -->
                                    <td class="px-1.5 py-2 text-center bg-amber-50/20">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][free_throw_attempted]" value="{{ $s->free_throw_attempted ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-slate-700 focus:ring-1 focus:ring-amber-500 outline-none">
                                    </td>

                                    <!-- TO -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][turnover]" value="{{ $s->turnover ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-rose-600 focus:ring-1 focus:ring-rose-500 outline-none">
                                    </td>

                                    <!-- FOUL -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" min="0" name="stats[{{ $player->id_player }}][foul]" value="{{ $s->foul ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-rose-600 focus:ring-1 focus:ring-rose-500 outline-none">
                                    </td>

                                    <!-- +/- -->
                                    <td class="px-1.5 py-2 text-center">
                                        <input type="number" name="stats[{{ $player->id_player }}][plus_minus]" value="{{ $s->plus_minus ?? 0 }}" 
                                               class="w-12 text-center py-1 px-1 rounded-lg border border-slate-300 text-xs text-slate-600 focus:ring-1 focus:ring-slate-500 outline-none">
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-3 py-2 text-right whitespace-nowrap space-x-2">
                                        <button type="button" onclick="openEditPlayerModal({{ $player->id_player }}, '{{ addslashes($player->nama) }}', {{ $player->id_team }}, {{ $player->no_punggung }}, '{{ addslashes($player->posisi) }}', '{{ $player->gender }}', '{{ addslashes($player->kelas_program ?? '') }}', {{ $player->is_captain ? 'true' : 'false' }})" class="text-blue-600 hover:text-blue-800 text-[10px] font-bold">
                                            Edit
                                        </button>
                                        @if($s)
                                            <button type="button" onclick="deleteStatRow({{ $s->id_statistic }})" class="text-rose-500 hover:text-rose-700 text-[10px] font-bold">
                                                Hapus Stat
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="17" class="px-6 py-6 text-center text-slate-400">
                                        Belum ada pemain di tim ini. Klik tombol <button type="button" onclick="openAddPlayerModal({{ $selectedMatch->teamB->id_team }}, '{{ addslashes($selectedMatch->teamB->nama_tim) }}')" class="text-blue-600 font-bold underline">+ Tambah Pemain</button> untuk menambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Sticky Bottom Action Bar -->
            <div class="sticky bottom-4 bg-slate-900/95 backdrop-blur text-white p-4 rounded-2xl shadow-2xl border border-slate-800 flex items-center justify-between z-40">
                <div class="hidden sm:flex items-center gap-4 text-xs font-semibold text-slate-300">
                    <div>
                        <span class="text-orange-400 font-bold">{{ $selectedMatch->teamA->nama_tim }}:</span>
                        <span id="bottom_total_a" class="font-black text-white text-sm">0</span> PTS
                    </div>
                    <span>vs</span>
                    <div>
                        <span class="text-blue-400 font-bold">{{ $selectedMatch->teamB->nama_tim }}:</span>
                        <span id="bottom_total_b" class="font-black text-white text-sm">0</span> PTS
                    </div>
                </div>

                <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                    <button type="reset" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold text-xs transition">
                        Reset Angka
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-500 text-white font-extrabold text-xs shadow-lg shadow-orange-600/30 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Semua Statistik Box Score
                    </button>
                </div>
            </div>
        </form>

    @endif

</div>

<!-- ========================================================================= -->
<!-- MODAL 1: TAMBAH PEMAIN BARU -->
<!-- ========================================================================= -->
<div id="addPlayerModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-200 animate-in fade-in duration-200">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h3 id="modal_player_title" class="text-lg font-black text-slate-900">Tambah Pemain Baru</h3>
                <p id="modal_player_subtitle" class="text-xs text-slate-500">Daftarkan pemain langsung ke tim/sekolah</p>
            </div>
            <button type="button" onclick="closeAddPlayerModal()" class="text-slate-400 hover:text-slate-600 text-lg font-bold">✕</button>
        </div>

        <form id="playerForm" action="{{ route('admin.statistics.player.store') }}" method="POST" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="player_form_method" value="POST">
            <input type="hidden" name="player_id" id="modal_player_id" value="">
            <input type="hidden" name="match_id" value="{{ $selectedMatch->id_match ?? '' }}">

            <!-- Pilih Tim / Sekolah -->
            <div>
                <label for="modal_id_team" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Sekolah / Tim <span class="text-rose-500">*</span></label>
                <select name="id_team" id="modal_id_team" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-semibold text-slate-800 bg-white focus:ring-2 focus:ring-orange-500 outline-none">
                    <option value="">-- Pilih Tim yang Sudah Ada --</option>
                    @foreach($teams as $t)
                        <option value="{{ $t->id_team }}">{{ $t->nama_tim }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Atau Ketik Nama Sekolah Baru -->
            <div id="wrapper_nama_tim_baru" class="bg-orange-50/50 p-3 rounded-xl border border-orange-200/60">
                <label for="modal_nama_tim_baru" class="block text-[11px] font-bold text-orange-800 mb-1">
                    Atau Ketik Nama Sekolah / Tim Baru (Jika belum ada di daftar):
                </label>
                <input type="text" name="nama_tim_baru" id="modal_nama_tim_baru" 
                       class="w-full px-3 py-2 rounded-lg border border-orange-300 bg-white text-xs font-medium focus:ring-2 focus:ring-orange-500 outline-none" 
                       placeholder="Contoh: SMA Negeri 3 Bogor">
            </div>

            <!-- Nama Pemain: Dependent Dropdown & Manual Input -->
            <div id="wrapper_player_select">
                <label for="modal_player_select" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Nama Pemain <span class="text-rose-500">*</span>
                </label>
                <select name="player_select" id="modal_player_select" 
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-semibold text-slate-800 bg-white focus:ring-2 focus:ring-orange-500 outline-none">
                    <option value="">-- Pilih Pemain di Tim Ini --</option>
                    <option value="__manual__">+ Tambah Pemain Baru Manual</option>
                </select>
                <p id="player_select_hint" class="text-[11px] text-slate-400 mt-1">Pilih nama pemain terdaftar untuk auto-fill, atau pilih manual untuk pemain baru.</p>
            </div>

            <!-- Input Manual Nama Pemain (Tampil saat opsi manual dipilih atau saat edit pemain) -->
            <div id="wrapper_nama_manual" class="hidden">
                <label id="modal_nama_label" for="modal_nama" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Ketik Nama Pemain Baru <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="nama" id="modal_nama" 
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-medium focus:ring-2 focus:ring-orange-500 outline-none" 
                       placeholder="Contoh: Ahmad Fauzan">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <!-- No Punggung -->
                <div>
                    <label for="modal_no_punggung" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">No Punggung <span class="text-rose-500">*</span></label>
                    <input type="number" min="0" max="99" name="no_punggung" id="modal_no_punggung" required 
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-bold focus:ring-2 focus:ring-orange-500 outline-none" 
                           placeholder="Contoh: 10">
                </div>

                <!-- Posisi -->
                <div>
                    <label for="modal_posisi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Posisi <span class="text-rose-500">*</span></label>
                    <select name="posisi" id="modal_posisi" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-semibold text-slate-800 bg-white focus:ring-2 focus:ring-orange-500 outline-none">
                        <option value="Point Guard (PG)">Point Guard (PG)</option>
                        <option value="Shooting Guard (SG)">Shooting Guard (SG)</option>
                        <option value="Small Forward (SF)">Small Forward (SF)</option>
                        <option value="Power Forward (PF)">Power Forward (PF)</option>
                        <option value="Center (C)">Center (C)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <!-- Gender / Divisi -->
                <div>
                    <label for="modal_gender" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Divisi <span class="text-rose-500">*</span></label>
                    <select name="gender" id="modal_gender" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-semibold text-slate-800 bg-white focus:ring-2 focus:ring-orange-500 outline-none">
                        <option value="Boys">Boys (Putra)</option>
                        <option value="Girls">Girls (Putri)</option>
                    </select>
                </div>

                <!-- Kelas / Jurusan -->
                <div>
                    <label for="modal_kelas" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Kelas / Jurusan</label>
                    <input type="text" name="kelas_program" id="modal_kelas" 
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-medium focus:ring-2 focus:ring-orange-500 outline-none" 
                           placeholder="Contoh: XII PPLG 2">
                </div>
            </div>

            <!-- Checkbox Jadikan Team Captain & Info -->
            <div id="modal_captain_wrapper" class="pt-1">
                <div id="modal_captain_checkbox_box" class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-slate-50 transition cursor-pointer">
                    <input type="checkbox" name="is_captain" id="modal_is_captain" value="1"
                           class="w-4 h-4 text-orange-600 rounded border-slate-300 focus:ring-orange-500 cursor-pointer">
                    <label for="modal_is_captain" class="text-xs font-bold text-slate-800 cursor-pointer select-none flex items-center gap-1.5">
                        <span class="bg-amber-50 text-amber-700 border border-amber-200 px-2 py-0.5 rounded-full text-[10px] font-bold tracking-wider">CAPTAIN</span>
                        <span>Jadikan Team Captain</span>
                    </label>
                </div>

                <!-- Info jika tim sudah memiliki Captain -->
                <div id="modal_captain_info_box" class="hidden p-3 rounded-xl border border-amber-200 bg-amber-50/80 text-amber-800 text-xs font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span id="modal_captain_info_text">Tim ini sudah memiliki Captain</span>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <button type="button" onclick="closeAddPlayerModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs hover:bg-slate-200 transition">
                    Batal
                </button>
                <button id="modal_player_submit_btn" type="submit" class="px-5 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-500 text-white font-bold text-xs shadow-sm transition">
                    Simpan Pemain
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL 2: TAMBAH TIM / SEKOLAH BARU -->
<!-- ========================================================================= -->
<div id="addTeamModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-200 animate-in fade-in duration-200">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-lg font-black text-slate-900">Tambah Sekolah / Tim Baru</h3>
                <p class="text-xs text-slate-500">Daftarkan institusi sekolah atau nama tim turnamen</p>
            </div>
            <button type="button" onclick="closeAddTeamModal()" class="text-slate-400 hover:text-slate-600 text-lg font-bold">✕</button>
        </div>

        <form action="{{ route('admin.statistics.team.store') }}" method="POST" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" name="match_id" value="{{ $selectedMatch->id_match ?? '' }}">

            <div>
                <label for="team_nama_tim" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Nama Tim / Sekolah <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_tim" id="team_nama_tim" required 
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-medium focus:ring-2 focus:ring-orange-500 outline-none" 
                       placeholder="Contoh: SMA Regina Pacis Bogor">
            </div>

            <div>
                <label for="team_kategori" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Kategori Divisi <span class="text-rose-500">*</span></label>
                <select name="kategori" id="team_kategori" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-medium focus:ring-2 focus:ring-orange-500 outline-none bg-white">
                    <option value="Putra">Tim Putra (Boys)</option>
                    <option value="Putri">Tim Putri (Girls)</option>
                </select>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <button type="button" onclick="closeAddTeamModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs hover:bg-slate-200 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition">
                    Simpan Sekolah/Tim
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Single Statistic Delete Form -->
<form id="deleteStatForm" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

@endsection

@push('scripts')
<script>
    // Data Mapping Kapten per Tim
    const teamCaptains = {
        @foreach($teams as $t)
            @php $cap = $t->players->firstWhere('is_captain', true); @endphp
            @if($cap)
                "{{ $t->id_team }}": {
                    id: {{ $cap->id_player }},
                    nama: "{{ addslashes($cap->nama) }}"
                },
            @endif
        @endforeach
    };

    // Data Mapping Pemain per Tim untuk Dependent Dropdown
    const teamPlayers = {
        @foreach($teams as $t)
            "{{ $t->id_team }}": [
                @foreach($t->players as $p)
                    {
                        id: {{ $p->id_player }},
                        nama: @json($p->nama),
                        no_punggung: {{ (int) $p->no_punggung }},
                        posisi: @json($p->posisi),
                        gender: @json($p->gender),
                        kelas: @json($p->kelas_program ?? ''),
                        is_captain: {{ $p->is_captain ? 'true' : 'false' }}
                    },
                @endforeach
            ],
        @endforeach
    };

    function populatePlayerDropdown(teamId, selectedPlayerId = null) {
        const select = document.getElementById('modal_player_select');
        const wrapperSelect = document.getElementById('wrapper_player_select');
        const wrapperManual = document.getElementById('wrapper_nama_manual');
        const inputNama = document.getElementById('modal_nama');
        const labelNama = document.getElementById('modal_nama_label');

        if (!select) return;

        select.innerHTML = '';

        const defaultOption = document.createElement('option');
        defaultOption.value = '';
        defaultOption.textContent = '-- Pilih Pemain di Tim Ini --';
        select.appendChild(defaultOption);

        const players = (teamId && teamPlayers[teamId]) ? teamPlayers[teamId] : [];

        if (players.length > 0) {
            players.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.id;
                opt.textContent = `#${p.no_punggung} — ${p.nama} (${p.posisi})`;
                opt.dataset.nama = p.nama;
                opt.dataset.no = p.no_punggung;
                opt.dataset.posisi = p.posisi;
                opt.dataset.gender = p.gender;
                opt.dataset.kelas = p.kelas || '';
                opt.dataset.captain = p.is_captain ? '1' : '0';
                select.appendChild(opt);
            });
        }

        // Opsi paling bawah: Tambah Pemain Baru Manual
        const manualOption = document.createElement('option');
        manualOption.value = '__manual__';
        manualOption.textContent = '+ Tambah Pemain Baru Manual';
        manualOption.className = 'font-bold text-orange-600';
        select.appendChild(manualOption);

        if (selectedPlayerId) {
            select.value = selectedPlayerId;
            handlePlayerSelectChange();
        } else if (players.length === 0) {
            // Jika belum ada pemain sama sekali di tim ini, langsung aktifkan mode manual
            select.value = '__manual__';
            handlePlayerSelectChange();
        } else {
            select.value = '';
            handlePlayerSelectChange();
        }
    }

    function handlePlayerSelectChange() {
        const select = document.getElementById('modal_player_select');
        const wrapperManual = document.getElementById('wrapper_nama_manual');
        const inputNama = document.getElementById('modal_nama');
        const labelNama = document.getElementById('modal_nama_label');
        const inputNo = document.getElementById('modal_no_punggung');
        const selectPosisi = document.getElementById('modal_posisi');
        const selectGender = document.getElementById('modal_gender');
        const inputKelas = document.getElementById('modal_kelas');
        const teamSelect = document.getElementById('modal_id_team');

        if (!select) return;

        const val = select.value;

        if (val === '__manual__') {
            wrapperManual.classList.remove('hidden');
            if (labelNama) labelNama.textContent = 'Ketik Nama Pemain Baru';
            inputNama.required = true;
            inputNama.value = '';
            inputNo.value = '';
            inputKelas.value = '';
            updateCaptainVisibility(teamSelect ? teamSelect.value : null, null);
        } else if (val && val !== '') {
            wrapperManual.classList.add('hidden');
            inputNama.required = false;

            const selectedOpt = select.options[select.selectedIndex];
            if (selectedOpt) {
                inputNama.value = selectedOpt.dataset.nama || '';
                inputNo.value = selectedOpt.dataset.no || '';
                if (selectedOpt.dataset.posisi) selectPosisi.value = selectedOpt.dataset.posisi;
                if (selectedOpt.dataset.gender) selectGender.value = selectedOpt.dataset.gender;
                inputKelas.value = selectedOpt.dataset.kelas || '';

                updateCaptainVisibility(teamSelect ? teamSelect.value : null, val);
            }
        } else {
            wrapperManual.classList.add('hidden');
            inputNama.required = false;
            inputNama.value = '';
            inputNo.value = '';
            inputKelas.value = '';
            updateCaptainVisibility(teamSelect ? teamSelect.value : null, null);
        }
    }

    function updateCaptainVisibility(selectedTeamId, editingPlayerId = null) {
        const checkboxBox = document.getElementById('modal_captain_checkbox_box');
        const infoBox = document.getElementById('modal_captain_info_box');
        const infoText = document.getElementById('modal_captain_info_text');
        const checkbox = document.getElementById('modal_is_captain');
        const newTeamInput = document.getElementById('modal_nama_tim_baru');

        // Jika mengetik nama sekolah/tim baru, tim baru pasti belum punya captain
        if (newTeamInput && newTeamInput.value.trim().length > 0) {
            if (checkboxBox) checkboxBox.classList.remove('hidden');
            if (infoBox) infoBox.classList.add('hidden');
            return;
        }

        if (!selectedTeamId || !teamCaptains[selectedTeamId]) {
            // Tim belum punya captain
            if (checkboxBox) checkboxBox.classList.remove('hidden');
            if (infoBox) infoBox.classList.add('hidden');
        } else {
            const cap = teamCaptains[selectedTeamId];
            // Jika sedang mengedit pemain yang memang kapten tim itu sendiri
            if (editingPlayerId && parseInt(editingPlayerId) === parseInt(cap.id)) {
                if (checkboxBox) checkboxBox.classList.remove('hidden');
                if (infoBox) infoBox.classList.add('hidden');
                if (checkbox) checkbox.checked = true;
            } else {
                // Tim sudah punya kapten selain pemain ini
                if (checkbox) checkbox.checked = false;
                if (checkboxBox) checkboxBox.classList.add('hidden');
                if (infoText) infoText.textContent = `Tim ini sudah memiliki Captain (${cap.nama})`;
                if (infoBox) infoBox.classList.remove('hidden');
            }
        }
    }

    function openAddPlayerModal(teamId = null, teamName = '') {
        const form = document.getElementById('playerForm');
        form.action = "{{ route('admin.statistics.player.store') }}";
        document.getElementById('player_form_method').value = 'POST';
        document.getElementById('modal_player_id').value = '';
        document.getElementById('modal_player_title').textContent = 'Tambah Pemain Baru';
        document.getElementById('modal_player_subtitle').textContent = 'Pilih pemain terdaftar atau daftarkan pemain baru ke tim';
        document.getElementById('modal_player_submit_btn').textContent = 'Simpan Pemain';

        const wrapperNewTeam = document.getElementById('wrapper_nama_tim_baru');
        if (wrapperNewTeam) wrapperNewTeam.classList.remove('hidden');

        const wrapperSelect = document.getElementById('wrapper_player_select');
        if (wrapperSelect) wrapperSelect.classList.remove('hidden');

        const wrapperManual = document.getElementById('wrapper_nama_manual');
        if (wrapperManual) wrapperManual.classList.add('hidden');

        // Reset input fields
        document.getElementById('modal_nama').value = '';
        document.getElementById('modal_no_punggung').value = '';
        document.getElementById('modal_kelas').value = '';
        const newTeamInput = document.getElementById('modal_nama_tim_baru');
        if (newTeamInput) newTeamInput.value = '';

        const select = document.getElementById('modal_id_team');
        if (teamId) {
            select.value = teamId;
        } else {
            select.selectedIndex = 0;
        }

        const checkbox = document.getElementById('modal_is_captain');
        if (checkbox) checkbox.checked = false;

        populatePlayerDropdown(select.value);
        updateCaptainVisibility(select.value, null);
        document.getElementById('addPlayerModal').classList.remove('hidden');
    }

    function openEditPlayerModal(id, nama, teamId, noPunggung, posisi, gender, kelas, isCaptain) {
        const form = document.getElementById('playerForm');
        form.action = "/admin/statistics/player/" + id;
        document.getElementById('player_form_method').value = 'PUT';
        document.getElementById('modal_player_id').value = id;
        document.getElementById('modal_player_title').textContent = 'Edit Data Pemain';
        document.getElementById('modal_player_subtitle').textContent = 'Ubah profil atau status kapten pemain';
        document.getElementById('modal_player_submit_btn').textContent = 'Perbarui Pemain';

        const wrapperNewTeam = document.getElementById('wrapper_nama_tim_baru');
        if (wrapperNewTeam) wrapperNewTeam.classList.add('hidden');

        const wrapperSelect = document.getElementById('wrapper_player_select');
        if (wrapperSelect) wrapperSelect.classList.add('hidden');

        const wrapperManual = document.getElementById('wrapper_nama_manual');
        if (wrapperManual) wrapperManual.classList.remove('hidden');

        const labelNama = document.getElementById('modal_nama_label');
        if (labelNama) labelNama.textContent = 'Nama Lengkap Pemain';

        const inputNama = document.getElementById('modal_nama');
        inputNama.required = true;
        inputNama.value = nama;

        document.getElementById('modal_no_punggung').value = noPunggung;
        document.getElementById('modal_posisi').value = posisi;
        document.getElementById('modal_gender').value = gender;
        document.getElementById('modal_kelas').value = kelas || '';

        const select = document.getElementById('modal_id_team');
        select.value = teamId;

        const checkbox = document.getElementById('modal_is_captain');
        if (checkbox) checkbox.checked = Boolean(isCaptain);

        updateCaptainVisibility(teamId, id);
        document.getElementById('addPlayerModal').classList.remove('hidden');
    }

    function closeAddPlayerModal() {
        document.getElementById('addPlayerModal').classList.add('hidden');
    }

    function openAddTeamModal() {
        document.getElementById('addTeamModal').classList.remove('hidden');
    }

    function closeAddTeamModal() {
        document.getElementById('addTeamModal').classList.add('hidden');
    }

    function deleteStatRow(statId) {
        if (confirm('Hapus baris data statistik pemain ini dari pertandingan?')) {
            const form = document.getElementById('deleteStatForm');
            form.action = '/admin/statistics/' + statId;
            form.submit();
        }
    }

    // Dynamic Live Point & Score Calculation
    function calculateTotals() {
        let totalA = 0;
        let totalB = 0;

        document.querySelectorAll('.stat-input-a').forEach(input => {
            totalA += parseInt(input.value) || 0;
        });

        document.querySelectorAll('.stat-input-b').forEach(input => {
            totalB += parseInt(input.value) || 0;
        });

        // Update indicators
        const elTotalA = document.getElementById('team_a_total_pts');
        const elTotalB = document.getElementById('team_b_total_pts');
        const headerA = document.getElementById('header_score_a');
        const headerB = document.getElementById('header_score_b');
        const bottomA = document.getElementById('bottom_total_a');
        const bottomB = document.getElementById('bottom_total_b');

        if (elTotalA) elTotalA.textContent = totalA;
        if (elTotalB) elTotalB.textContent = totalB;
        if (headerA) headerA.textContent = totalA;
        if (headerB) headerB.textContent = totalB;
        if (bottomA) bottomA.textContent = totalA;
        if (bottomB) bottomB.textContent = totalB;
    }

    function toggleMvpPanel() {
        const content = document.getElementById('mvpPanelContent');
        const text = document.getElementById('mvpToggleText');
        const icon = document.getElementById('mvpToggleIcon');
        if (!content) return;

        if (content.classList.contains('hidden')) {
            content.classList.remove('hidden');
            if (text) text.textContent = 'Sembunyikan';
            if (icon) icon.classList.add('rotate-180');
        } else {
            content.classList.add('hidden');
            if (text) text.textContent = 'Tampilkan';
            if (icon) icon.classList.remove('rotate-180');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        calculateTotals();

        document.querySelectorAll('.stat-input-pts').forEach(input => {
            input.addEventListener('input', calculateTotals);
        });

        const selectTeam = document.getElementById('modal_id_team');
        if (selectTeam) {
            selectTeam.addEventListener('change', function() {
                const playerId = document.getElementById('modal_player_id').value;
                populatePlayerDropdown(this.value);
                updateCaptainVisibility(this.value, playerId);
            });
        }

        const selectPlayer = document.getElementById('modal_player_select');
        if (selectPlayer) {
            selectPlayer.addEventListener('change', handlePlayerSelectChange);
        }

        const inputNewTeam = document.getElementById('modal_nama_tim_baru');
        if (inputNewTeam) {
            inputNewTeam.addEventListener('input', function() {
                const wrapperSelect = document.getElementById('wrapper_player_select');
                const wrapperManual = document.getElementById('wrapper_nama_manual');
                const inputNama = document.getElementById('modal_nama');

                if (this.value.trim().length > 0) {
                    if (wrapperSelect) wrapperSelect.classList.add('hidden');
                    if (wrapperManual) wrapperManual.classList.remove('hidden');
                    if (inputNama) inputNama.required = true;
                    updateCaptainVisibility(null);
                } else {
                    if (wrapperSelect) wrapperSelect.classList.remove('hidden');
                    if (selectTeam) {
                        populatePlayerDropdown(selectTeam.value);
                        updateCaptainVisibility(selectTeam.value, null);
                    }
                }
            });
        }
    });
</script>
@endpush
