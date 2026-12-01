@extends('layouts.app')

@section('title', 'Statistik Turnamen & Ranking Pemain — WIKCUP')

@section('content')
<!-- Page Header Banner -->
<div class="relative py-14 border-b border-slate-200/80 bg-white overflow-hidden">
    <!-- Abstract Blurred Circles Background (Samain persis design) -->
    <div class="absolute -top-16 left-1/4 w-[420px] h-[420px] rounded-full bg-orange-300/40 blur-[110px] pointer-events-none"></div>
    <div class="absolute top-0 right-10 w-[380px] h-[380px] rounded-full bg-cyan-200/40 blur-[100px] pointer-events-none"></div>
    <div class="absolute -bottom-10 left-10 w-[320px] h-[320px] rounded-full bg-emerald-200/30 blur-[90px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-orange-50 border border-orange-200/70 text-orange-600 text-xs font-bold mb-3 uppercase tracking-wider shadow-sm">
                <span class="w-2 h-2 rounded-full bg-[#EA580C] animate-pulse"></span>
                Turnamen Basket Resmi SMK Wikrama Bogor
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-[#0B132B]">Statistik Turnamen</h1>
            <p class="text-slate-600 mt-2 text-sm sm:text-base max-w-2xl font-normal">
                Pusat rekapitulasi data statistik pertandingan dan papan peringkat individu pemain turnamen Wikrama Cup Basketball.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8">

    <!-- ========================================================================= -->
    <!-- SPOTLIGHT: KANDIDAT MVP TURNAMEN (MVP RACE) -->
    <!-- ========================================================================= -->
    <style>
        .mvp-cards-grid {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 1.5rem !important;
        }
        @media (max-width: 768px) {
            .mvp-cards-grid {
                grid-template-columns: 1fr !important;
                gap: 1.25rem !important;
            }
        }
    </style>

    <div class="space-y-4">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-6 bg-[#EA580C] rounded-full inline-block"></span>
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-[#0B132B] tracking-tight">Kandidat MVP Turnamen (MVP Race)</h2>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium">Dihitung otomatis secara real-time dari total kontribusi Box Score pemain (Efficiency Score)</p>
                </div>
            </div>
            <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-[11px] font-extrabold text-orange-600 uppercase tracking-wider">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                <span>Live Efficiency Rating</span>
            </span>
        </div>

        <div class="mvp-cards-grid items-stretch">
            <!-- Kartu Kiri: Kandidat MVP Putra (Boys) -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-sm flex flex-col justify-between h-full"
                 style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 1.5rem; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);">

                @if($mvpBoys && $mvpBoys->player)
                    <div class="space-y-5">
                        <!-- Top Header: Badge Kategori & Badge Skor -->
                        <div class="flex items-center justify-between gap-4">
                            <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider shrink-0"
                                 style="background-color: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe;">
                                <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>
                                <span>KANDIDAT MVP PUTRA</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="px-3.5 py-1.5 rounded-xl shadow-sm text-right" style="background-color: #ffedd5; border: 1px solid #fed7aa;">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider block leading-tight" style="color: #c2410c;">MVP SCORE</span>
                                    <span class="text-lg sm:text-xl font-black leading-tight" style="color: #c2410c;">{{ $mvpBoys->mvp_score }}</span>
                                </div>
                                <div class="px-3 py-1.5 rounded-xl text-right" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                    <span class="text-[10px] font-bold text-slate-500 block leading-tight">RATING</span>
                                    <span class="text-xs sm:text-sm font-black text-slate-800 leading-tight">{{ $mvpBoys->mvp_rating }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Mid Content: Avatar Inisial/Foto, Nama Pemain, No Punggung, Posisi, Sekolah -->
                        <div class="flex items-center gap-4">
                            <a href="{{ route('player.show', $mvpBoys->player->id_player) }}" class="relative shrink-0 group">
                                <img src="{{ $mvpBoys->player->foto_url }}" alt="{{ $mvpBoys->player->nama }}"
                                     class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl object-cover bg-slate-100 border-2 border-orange-500 shadow-sm group-hover:scale-105 transition">
                                <span class="absolute -bottom-1 -right-1 w-5 h-5 bg-orange-600 text-white text-[10px] font-black rounded-lg flex items-center justify-center shadow">
                                    #1
                                </span>
                            </a>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-xs font-black px-2 py-0.5 rounded-md shrink-0" 
                                          style="background-color: #ffedd5; color: #ea580c; border: 1px solid #fed7aa;">
                                        #{{ $mvpBoys->player->no_punggung ?? '-' }}
                                    </span>
                                    <span class="text-xs font-semibold text-slate-500">
                                        {{ $mvpBoys->player->posisi }}
                                    </span>
                                    @if($mvpBoys->player->is_captain)
                                        <span class="bg-amber-400 text-slate-950 text-[9px] font-black px-1.5 py-0.5 rounded uppercase tracking-wider">
                                            CAPTAIN
                                        </span>
                                    @endif
                                </div>
                                <a href="{{ route('player.show', $mvpBoys->player->id_player) }}" 
                                   class="text-lg sm:text-xl font-extrabold hover:text-orange-600 transition block truncate mt-1"
                                   style="color: #0f172a !important;">
                                    {{ $mvpBoys->player->nama }}
                                </a>
                                <p class="text-xs text-slate-500 truncate mt-0.5 flex items-center gap-1.5 font-medium">
                                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    {{ $mvpBoys->player->team ? $mvpBoys->player->team->nama_tim : 'Tim Tidak Diketahui' }}
                                    <span class="text-slate-400 font-normal">({{ $mvpBoys->gp }} Laga)</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Summary: PPG, RPG, APG, SPG, BPG -->
                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <div class="grid grid-cols-5 gap-2 text-center" style="display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 0.5rem;">
                            <div class="rounded-xl p-2 text-center" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: #64748b;">PPG</span>
                                <span class="text-sm sm:text-base font-black text-orange-600 block">{{ $mvpBoys->ppg }}</span>
                            </div>
                            <div class="rounded-xl p-2 text-center" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: #64748b;">RPG</span>
                                <span class="text-sm sm:text-base font-black text-slate-900 block">{{ $mvpBoys->rpg }}</span>
                            </div>
                            <div class="rounded-xl p-2 text-center" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: #64748b;">APG</span>
                                <span class="text-sm sm:text-base font-black text-slate-900 block">{{ $mvpBoys->apg }}</span>
                            </div>
                            <div class="rounded-xl p-2 text-center" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: #64748b;">SPG</span>
                                <span class="text-sm sm:text-base font-black text-slate-900 block">{{ $mvpBoys->spg }}</span>
                            </div>
                            <div class="rounded-xl p-2 text-center" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: #64748b;">BPG</span>
                                <span class="text-sm sm:text-base font-black text-slate-900 block">{{ $mvpBoys->bpg }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-12 text-center my-auto h-full">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center mb-3" style="background-color: #f1f5f9; color: #64748b;">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-800">Belum Ada Data MVP Putra</h4>
                        <p class="text-xs text-slate-500 mt-1 max-w-xs">Data peringkat MVP akan muncul otomatis setelah Box Score pertandingan divisi Putra diinput.</p>
                    </div>
                @endif
            </div>

            <!-- Kartu Kanan: Kandidat MVP Putri (Girls) -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-sm flex flex-col justify-between h-full"
                 style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 1.5rem; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);">

                @if($mvpGirls && $mvpGirls->player)
                    <div class="space-y-5">
                        <!-- Top Header: Badge Kategori & Badge Skor -->
                        <div class="flex items-center justify-between gap-4">
                            <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider shrink-0"
                                 style="background-color: #fce7f3; color: #9d174d; border: 1px solid #fbcfe8;">
                                <span class="w-2 h-2 rounded-full bg-pink-600 shrink-0"></span>
                                <span>KANDIDAT MVP PUTRI</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="px-3.5 py-1.5 rounded-xl shadow-sm text-right" style="background-color: #ffedd5; border: 1px solid #fed7aa;">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider block leading-tight" style="color: #c2410c;">MVP SCORE</span>
                                    <span class="text-lg sm:text-xl font-black leading-tight" style="color: #c2410c;">{{ $mvpGirls->mvp_score }}</span>
                                </div>
                                <div class="px-3 py-1.5 rounded-xl text-right" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                    <span class="text-[10px] font-bold text-slate-500 block leading-tight">RATING</span>
                                    <span class="text-xs sm:text-sm font-black text-slate-800 leading-tight">{{ $mvpGirls->mvp_rating }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Mid Content: Avatar Inisial/Foto, Nama Pemain, No Punggung, Posisi, Sekolah -->
                        <div class="flex items-center gap-4">
                            <a href="{{ route('player.show', $mvpGirls->player->id_player) }}" class="relative shrink-0 group">
                                <img src="{{ $mvpGirls->player->foto_url }}" alt="{{ $mvpGirls->player->nama }}"
                                     class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl object-cover bg-slate-100 border-2 border-pink-500 shadow-sm group-hover:scale-105 transition">
                                <span class="absolute -bottom-1 -right-1 w-5 h-5 bg-pink-600 text-white text-[10px] font-black rounded-lg flex items-center justify-center shadow">
                                    #1
                                </span>
                            </a>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-xs font-black px-2 py-0.5 rounded-md shrink-0" 
                                          style="background-color: #fce7f3; color: #db2777; border: 1px solid #fbcfe8;">
                                        #{{ $mvpGirls->player->no_punggung ?? '-' }}
                                    </span>
                                    <span class="text-xs font-semibold text-slate-500">
                                        {{ $mvpGirls->player->posisi }}
                                    </span>
                                    @if($mvpGirls->player->is_captain)
                                        <span class="bg-amber-400 text-slate-950 text-[9px] font-black px-1.5 py-0.5 rounded uppercase tracking-wider">
                                            CAPTAIN
                                        </span>
                                    @endif
                                </div>
                                <a href="{{ route('player.show', $mvpGirls->player->id_player) }}" 
                                   class="text-lg sm:text-xl font-extrabold hover:text-pink-600 transition block truncate mt-1"
                                   style="color: #0f172a !important;">
                                    {{ $mvpGirls->player->nama }}
                                </a>
                                <p class="text-xs text-slate-500 truncate mt-0.5 flex items-center gap-1.5 font-medium">
                                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    {{ $mvpGirls->player->team ? $mvpGirls->player->team->nama_tim : 'Tim Tidak Diketahui' }}
                                    <span class="text-slate-400 font-normal">({{ $mvpGirls->gp }} Laga)</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Summary: PPG, RPG, APG, SPG, BPG -->
                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <div class="grid grid-cols-5 gap-2 text-center" style="display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 0.5rem;">
                            <div class="rounded-xl p-2 text-center" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: #64748b;">PPG</span>
                                <span class="text-sm sm:text-base font-black text-orange-600 block">{{ $mvpGirls->ppg }}</span>
                            </div>
                            <div class="rounded-xl p-2 text-center" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: #64748b;">RPG</span>
                                <span class="text-sm sm:text-base font-black text-slate-900 block">{{ $mvpGirls->rpg }}</span>
                            </div>
                            <div class="rounded-xl p-2 text-center" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: #64748b;">APG</span>
                                <span class="text-sm sm:text-base font-black text-slate-900 block">{{ $mvpGirls->apg }}</span>
                            </div>
                            <div class="rounded-xl p-2 text-center" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: #64748b;">SPG</span>
                                <span class="text-sm sm:text-base font-black text-slate-900 block">{{ $mvpGirls->spg }}</span>
                            </div>
                            <div class="rounded-xl p-2 text-center" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <span class="text-[10px] font-bold uppercase tracking-wider block" style="color: #64748b;">BPG</span>
                                <span class="text-sm sm:text-base font-black text-slate-900 block">{{ $mvpGirls->bpg }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-12 text-center my-auto h-full">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center mb-3" style="background-color: #f1f5f9; color: #64748b;">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-800">Belum Ada Data MVP Putri</h4>
                        <p class="text-xs text-slate-500 mt-1 max-w-xs">Data peringkat MVP akan muncul otomatis setelah Box Score pertandingan divisi Putri diinput.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- FILTER / RANKING SEARCH BAR (SELALU TAMPIL DI ATAS) -->
    <!-- ========================================================================= -->
    <div id="filter-section" class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200 shadow-sm scroll-mt-24" style="scroll-margin-top: 5.5rem;">
        <div class="flex items-center justify-between gap-4 mb-4 pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-5 bg-orange-600 rounded-full inline-block"></span>
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Filter & Cari Ranking Pemain</h2>
            </div>
            <span class="text-xs text-slate-500 hidden sm:inline-block">Pilih kriteria untuk menampilkan peringkat statistik pemain</span>
        </div>

        <form id="rankingFilterForm" action="{{ route('statistic.index') }}#filter-section" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
            <input type="hidden" name="filter" value="1">

            <!-- 1. Divisi (Boys / Girls) -->
            <div>
                <label for="gender" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Divisi / Kategori
                </label>
                <select name="gender" id="gender" 
                        class="w-full h-11 px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-semibold text-slate-800 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition">
                    <option value="Boys" {{ $gender === 'Boys' ? 'selected' : '' }}>Boys (Putra)</option>
                    <option value="Girls" {{ $gender === 'Girls' ? 'selected' : '' }}>Girls (Putri)</option>
                    <option value="all" {{ $gender === 'all' ? 'selected' : '' }}>Semua Divisi</option>
                </select>
            </div>

            <!-- 2. Top Limit (Top 5 / 10 / 20) -->
            <div>
                <label for="top" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Peringkat
                </label>
                <select name="top" id="top" 
                        class="w-full h-11 px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-semibold text-slate-800 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition">
                    <option value="5" {{ $top == 5 ? 'selected' : '' }}>Top 5 Pemain</option>
                    <option value="10" {{ $top == 10 ? 'selected' : '' }}>Top 10 Pemain</option>
                    <option value="20" {{ $top == 20 ? 'selected' : '' }}>Top 20 Pemain</option>
                </select>
            </div>

            <!-- 3. Kategori Statistik -->
            <div>
                <label for="category" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Kategori Statistik
                </label>
                <select name="category" id="category" 
                        class="w-full h-11 px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-semibold text-slate-800 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition">
                    @foreach($categories as $key => $cat)
                        <option value="{{ $key }}" {{ $category === $key ? 'selected' : '' }}>
                            {{ $cat['label'] }} ({{ $cat['unit'] }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- 4. Cari Nama Pemain / Tim -->
            <div>
                <label for="school" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Nama Pemain / Sekolah
                </label>
                <div class="relative w-full" style="position: relative;">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400 flex items-center"
                          style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); pointer-events: none;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </span>
                    <input type="text" name="school" id="school" value="{{ $school }}" 
                           placeholder="Cari nama pemain atau nama sekolah..."
                           class="w-full h-11 pl-10 pr-9 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-medium text-slate-800 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition"
                           style="height: 2.75rem; padding-left: 2.5rem; padding-right: 2.25rem;">
                    <button type="button" onclick="document.getElementById('school').value=''; this.classList.add('hidden');" 
                            class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center text-slate-400 hover:text-slate-600 {{ empty($school) ? 'hidden' : '' }}"
                            style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%);">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- 5. Tombol Submit & Reset -->
            <div class="flex items-end gap-2">
                <button type="submit" 
                        class="flex-1 h-11 px-4 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-500 text-white font-extrabold text-xs sm:text-sm shadow-sm transition flex items-center justify-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>Cari Ranking</span>
                </button>

                @if($isFiltered)
                    <a href="{{ route('statistic.index') }}#filter-section" 
                       title="Kembali ke Riwayat Statistik Pertandingan"
                       class="h-11 px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- ========================================================================= -->
    <!-- HASIL KONTEN STATISTIK (STATE 1: RIWAYAT / STATE 2: RANKING) -->
    <!-- ========================================================================= -->
    <div id="statistic-results">
        @if(!$isFiltered)
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 text-white flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-5 bg-orange-500 rounded-full inline-block"></span>
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold">Riwayat Statistik Pertandingan</h2>
                        <p class="text-[11px] text-slate-400">Seluruh data rekaman statistik pemain per laga turnamen WIKCUP</p>
                    </div>
                </div>

                <div>
                    <span class="px-3.5 py-1.5 rounded-full bg-slate-800 border border-slate-700 text-xs font-semibold text-orange-400 text-center shrink-0 inline-block">
                        Total {{ $statistics->total() }} Data Pertandingan
                    </span>
                </div>
            </div>

            <!-- Tabel Riwayat Statistik Pertandingan Lengkap -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-[11px] tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3.5 sticky left-0 bg-slate-50 z-10 min-w-[190px] whitespace-nowrap">Pertandingan</th>
                            <th class="px-4 py-3.5 min-w-[250px] whitespace-nowrap">Pemain</th>
                            <th class="px-3 py-3.5 text-center">MIN</th>
                            <th class="px-3 py-3.5 text-center font-black text-orange-600 bg-orange-50/50">PTS</th>
                            <th class="px-3 py-3.5 text-center font-bold">REB</th>
                            <th class="px-3 py-3.5 text-center font-bold">AST</th>
                            <th class="px-3 py-3.5 text-center">STL</th>
                            <th class="px-3 py-3.5 text-center">BLK</th>
                            <th class="px-3 py-3.5 text-center">TO</th>
                            <th class="px-3 py-3.5 text-center">FGM</th>
                            <th class="px-3 py-3.5 text-center">FGA</th>
                            <th class="px-3 py-3.5 text-center font-semibold">FG%</th>
                            <th class="px-3 py-3.5 text-center">3FGM</th>
                            <th class="px-3 py-3.5 text-center">3FGA</th>
                            <th class="px-3 py-3.5 text-center font-semibold">3FG%</th>
                            <th class="px-3 py-3.5 text-center">2FGM</th>
                            <th class="px-3 py-3.5 text-center">2FGA</th>
                            <th class="px-3 py-3.5 text-center font-semibold">2FG%</th>
                            <th class="px-3 py-3.5 text-center">FTM</th>
                            <th class="px-3 py-3.5 text-center">FTA</th>
                            <th class="px-3 py-3.5 text-center font-semibold">FT%</th>
                            <th class="px-3 py-3.5 text-center">DRB</th>
                            <th class="px-3 py-3.5 text-center">FOL</th>
                            <th class="px-3 py-3.5 text-center font-bold">+/-</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-800">
                        @forelse($statistics as $stat)
                            @php
                                $searchRow = strtolower(($stat->player->nama ?? '') . ' ' . ($stat->player->team->nama_tim ?? '') . ' ' . ($stat->match->teamA->nama_tim ?? '') . ' ' . ($stat->match->teamB->nama_tim ?? ''));
                            @endphp
                            <tr class="stat-history-row hover:bg-slate-50 transition" data-search="{{ $searchRow }}">
                                <!-- Pertandingan -->
                                <td class="px-4 py-3 sticky left-0 bg-white hover:bg-slate-50 z-10 border-r border-slate-100 sm:border-r-0 min-w-[190px]">
                                    @if($stat->match)
                                        <a href="{{ route('result.show', $stat->match->id_match) }}" class="font-bold text-slate-900 hover:text-orange-600 transition block leading-snug">
                                            <span class="block whitespace-nowrap">{{ $stat->match->teamA->nama_tim ?? '-' }} vs</span>
                                            <span class="block whitespace-nowrap">{{ $stat->match->teamB->nama_tim ?? '-' }}</span>
                                        </a>
                                        <span class="text-[11px] text-slate-400 block mt-1 whitespace-nowrap">{{ $stat->match->formatted_date }}</span>
                                    @else
                                        -
                                    @endif
                                </td>

                                <!-- Pemain & Tim -->
                                <td class="px-4 py-3 min-w-[250px] whitespace-nowrap">
                                    @if($stat->player)
                                        <a href="{{ route('player.show', $stat->player->id_player) }}" class="flex items-center gap-2.5 group whitespace-nowrap">
                                            <img src="{{ $stat->player->foto_url }}" alt="{{ $stat->player->nama }}" class="w-8 h-8 rounded-lg object-cover bg-slate-100 border border-slate-200 shrink-0">
                                            <div class="whitespace-nowrap">
                                                <div class="font-extrabold text-slate-900 group-hover:text-orange-600 transition flex items-center gap-1 whitespace-nowrap">
                                                    <span>{{ $stat->player->nama }}</span>
                                                    <span class="text-[10px] text-slate-400 font-normal">#{{ $stat->player->no_punggung }}</span>
                                                </div>
                                                <div class="text-[11px] text-slate-500 flex items-center gap-1 whitespace-nowrap mt-0.5">
                                                    <span>{{ $stat->player->team->nama_tim ?? '-' }}</span>
                                                    <span>•</span>
                                                    <span class="text-orange-600 font-semibold">{{ $stat->player->gender ?? 'Boys' }}</span>
                                                </div>
                                            </div>
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                <!-- Statistik Columns -->
                                <td class="px-3 py-3 text-center text-slate-500">{{ $stat->minutes ?? '00:00' }}</td>
                                <td class="px-3 py-3 text-center font-black text-orange-600 text-sm bg-orange-50/50">{{ $stat->poin }}</td>
                                <td class="px-3 py-3 text-center font-bold text-slate-900">{{ $stat->rebound }}</td>
                                <td class="px-3 py-3 text-center font-bold text-slate-900">{{ $stat->assist }}</td>
                                <td class="px-3 py-3 text-center text-slate-700">{{ $stat->steal }}</td>
                                <td class="px-3 py-3 text-center text-slate-700">{{ $stat->block }}</td>
                                <td class="px-3 py-3 text-center text-slate-500">{{ $stat->turnover }}</td>
                                <td class="px-3 py-3 text-center text-slate-700">{{ $stat->fgm }}</td>
                                <td class="px-3 py-3 text-center text-slate-700">{{ $stat->fga }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-slate-800">{{ $stat->fg_percentage }}%</td>
                                <td class="px-3 py-3 text-center text-slate-700">{{ $stat->three_point_made }}</td>
                                <td class="px-3 py-3 text-center text-slate-700">{{ $stat->three_point_attempted }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-slate-800">{{ $stat->three_pt_percentage }}%</td>
                                <td class="px-3 py-3 text-center text-slate-700">{{ $stat->two_point_made }}</td>
                                <td class="px-3 py-3 text-center text-slate-700">{{ $stat->two_point_attempted }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-slate-800">{{ $stat->two_pt_percentage }}%</td>
                                <td class="px-3 py-3 text-center text-slate-700">{{ $stat->free_throw_made }}</td>
                                <td class="px-3 py-3 text-center text-slate-700">{{ $stat->free_throw_attempted }}</td>
                                <td class="px-3 py-3 text-center font-semibold text-slate-800">{{ $stat->ft_percentage }}%</td>
                                <td class="px-3 py-3 text-center text-slate-700">{{ $stat->defensive_rebound }}</td>
                                <td class="px-3 py-3 text-center text-slate-700">{{ $stat->foul }}</td>
                                <td class="px-3 py-3 text-center font-bold {{ $stat->plus_minus >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $stat->plus_minus > 0 ? '+' : '' }}{{ $stat->plus_minus }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="24" class="px-6 py-12 text-center text-slate-400 font-medium">
                                    Belum ada data statistik pertandingan yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($statistics->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $statistics->links() }}
                </div>
            @endif
        </div>

    <!-- ========================================================================= -->
    <!-- STATE 2 — SETELAH FILTER: RANKING PEMAIN -->
    <!-- Tampil setelah user memilih filter dan klik Cari Ranking -->
    <!-- ========================================================================= -->
    @else
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 text-white flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-5 bg-orange-500 rounded-full inline-block"></span>
                        <h2 class="text-base sm:text-lg font-extrabold">
                            Hasil Ranking: Top {{ $top }} Pemain — {{ $currentCat['label'] }} ({{ $currentCat['unit'] }})
                        </h2>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 mt-1.5">
                        <span class="px-2.5 py-0.5 rounded-full bg-slate-800 text-[11px] font-semibold text-orange-400 border border-slate-700">
                            Divisi: {{ $gender === 'all' ? 'Semua Divisi' : ($gender === 'Boys' ? 'Boys (Putra)' : 'Girls (Putri)') }}
                        </span>
                        @if(!empty($school))
                            <span class="px-2.5 py-0.5 rounded-full bg-slate-800 text-[11px] font-semibold text-slate-300 border border-slate-700">
                                Pencarian: "{{ $school }}"
                            </span>
                        @endif
                    </div>
                </div>

                <div>
                    <a href="{{ route('statistic.index') }}#filter-section" 
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs text-orange-400 hover:text-orange-300 font-bold transition whitespace-nowrap shrink-0 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span>Kembali ke Riwayat</span>
                    </a>
                </div>
            </div>

            <!-- Tabel Ranking Pemain -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-[11px] tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3.5 w-16 text-center">Rank</th>
                            <th class="px-5 py-3.5">Pemain</th>
                            <th class="px-5 py-3.5">Tim / Sekolah</th>
                            <th class="px-3 py-3.5 text-center">Divisi</th>
                            <th class="px-3 py-3.5 text-center">Laga (GP)</th>
                            <th class="px-4 py-3.5 text-center font-extrabold text-orange-600 bg-orange-50/60">
                                Total {{ $currentCat['unit'] }}
                            </th>
                            <th class="px-4 py-3.5 text-center font-bold text-slate-800">
                                Rata-rata ({{ $currentCat['per_game'] }})
                            </th>
                            <th class="px-3 py-3.5 text-center">PTS</th>
                            <th class="px-3 py-3.5 text-center">REB</th>
                            <th class="px-3 py-3.5 text-center">AST</th>
                            <th class="px-3 py-3.5 text-center">STL</th>
                            <th class="px-3 py-3.5 text-center">BLK</th>
                            <th class="px-3 py-3.5 text-center">3FGM</th>
                            <th class="px-3 py-3.5 text-center">FTM</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-800">
                        @forelse($rankings as $index => $row)
                            @php
                                $rank = $index + 1;
                                $searchRankRow = strtolower(($row->player->nama ?? '') . ' ' . ($row->player->team->nama_tim ?? '') . ' ' . ($row->player->posisi ?? '') . ' ' . ($row->player->kelas_program ?? ''));
                            @endphp
                            <tr class="ranking-row hover:bg-slate-50 transition" data-search="{{ $searchRankRow }}">
                                <!-- Rank Badge -->
                                <td class="px-4 py-4 text-center">
                                    @if($rank === 1)
                                        <span class="w-7 h-7 rounded-full bg-amber-400 text-slate-950 font-black inline-flex items-center justify-center text-xs shadow-sm">
                                            1
                                        </span>
                                    @elseif($rank === 2)
                                        <span class="w-7 h-7 rounded-full bg-slate-300 text-slate-950 font-black inline-flex items-center justify-center text-xs shadow-sm">
                                            2
                                        </span>
                                    @elseif($rank === 3)
                                        <span class="w-7 h-7 rounded-full bg-amber-700 text-white font-black inline-flex items-center justify-center text-xs shadow-sm">
                                            3
                                        </span>
                                    @else
                                        <span class="text-slate-500 font-bold text-xs">{{ $rank }}</span>
                                    @endif
                                </td>

                                <!-- Pemain -->
                                <td class="px-5 py-4">
                                    @if($row->player)
                                        <a href="{{ route('player.show', $row->player->id_player) }}" class="flex items-center gap-3 group">
                                            <img src="{{ $row->player->foto_url }}" alt="{{ $row->player->nama }}" class="w-10 h-10 rounded-xl object-cover bg-slate-100 border border-slate-200 shrink-0">
                                            <div>
                                                <div class="font-extrabold text-slate-900 group-hover:text-orange-600 transition flex items-center gap-1.5">
                                                    <span>{{ $row->player->nama }}</span>
                                                    <span class="text-xs text-slate-400 font-normal">#{{ $row->player->no_punggung }}</span>
                                                </div>
                                                <div class="text-xs text-slate-500">{{ $row->player->posisi }}</div>
                                            </div>
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                <!-- Tim / Sekolah -->
                                <td class="px-5 py-4">
                                    @if($row->player && $row->player->team)
                                        <a href="{{ route('team.show', $row->player->team->id_team) }}" class="font-bold text-slate-700 hover:text-orange-600 transition block">
                                            {{ $row->player->team->nama_tim }}
                                        </a>
                                        <span class="text-[11px] text-slate-400">{{ $row->player->kelas_program ?? 'Siswa' }}</span>
                                    @else
                                        -
                                    @endif
                                </td>

                                <!-- Divisi -->
                                <td class="px-3 py-4 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ ($row->player->gender ?? 'Boys') === 'Girls' ? 'bg-pink-100 text-pink-700' : 'bg-blue-100 text-blue-700' }}">
                                        {{ $row->player->gender ?? 'Boys' }}
                                    </span>
                                </td>

                                <!-- GP -->
                                <td class="px-3 py-4 text-center font-bold text-slate-600">
                                    {{ $row->gp }}
                                </td>

                                <!-- Total Stat Highlighted -->
                                <td class="px-4 py-4 text-center font-black text-lg text-orange-600 bg-orange-50/60">
                                    {{ $row->total_val }}
                                </td>

                                <!-- Rata-rata per game -->
                                <td class="px-4 py-4 text-center font-extrabold text-slate-900">
                                    {{ $row->avg_val }}
                                </td>

                                <!-- Breakdown Stats -->
                                <td class="px-3 py-4 text-center font-semibold text-slate-700">{{ $row->sum_poin }}</td>
                                <td class="px-3 py-4 text-center font-semibold text-slate-700">{{ $row->sum_rebound }}</td>
                                <td class="px-3 py-4 text-center font-semibold text-slate-700">{{ $row->sum_assist }}</td>
                                <td class="px-3 py-4 text-center text-slate-600">{{ $row->sum_steal }}</td>
                                <td class="px-3 py-4 text-center text-slate-600">{{ $row->sum_block }}</td>
                                <td class="px-3 py-4 text-center text-slate-600">{{ $row->sum_3pm }}</td>
                                <td class="px-3 py-4 text-center text-slate-600">{{ $row->sum_ftm }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="14" class="px-6 py-12 text-center text-slate-400">
                                    <div class="max-w-sm mx-auto space-y-2">
                                        <svg class="w-10 h-10 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <p class="font-bold text-slate-700">Tidak ada data pemain yang cocok</p>
                                        <p class="text-xs text-slate-500">Coba ubah kriteria filter pencarian atau reset filter untuk kembali ke riwayat pertandingan.</p>
                                        <div class="pt-2">
                                            <a href="{{ route('statistic.index') }}" class="inline-block px-4 py-2 rounded-xl bg-orange-600 text-white font-bold text-xs shadow-sm hover:bg-orange-500 transition">
                                                Reset Filter
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer info -->
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-500">
                <span>Menampilkan maksimal {{ $top }} pemain dengan total {{ $currentCat['label'] }} tertinggi.</span>
                <a href="{{ route('statistic.index') }}#filter-section" class="font-bold text-orange-600 hover:text-orange-700 transition">
                    ← Lihat Seluruh Riwayat Statistik Pertandingan
                </a>
            </div>
        </div>
    @endif
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterSection = document.getElementById('filter-section');

    @if($isFiltered)
    if (filterSection) {
        setTimeout(function() {
            filterSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 100);
    }
    @endif

    // Real-time AJAX Filter Submission agar halaman tidak reload dari atas
    document.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'rankingFilterForm') {
            e.preventDefault();
            const form = e.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.75';
            }

            const formData = new FormData(form);
            const params = new URLSearchParams(formData);
            const targetUrl = form.getAttribute('action').split('#')[0] + '?' + params.toString();

            fetch(targetUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function(res) {
                if (!res.ok) throw new Error('Response status ' + res.status);
                return res.text();
            })
            .then(function(html) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                const newResults = doc.getElementById('statistic-results');
                const curResults = document.getElementById('statistic-results');
                if (newResults && curResults) {
                    curResults.innerHTML = newResults.innerHTML;
                }

                const newForm = doc.getElementById('rankingFilterForm');
                if (newForm && form) {
                    form.innerHTML = newForm.innerHTML;
                }

                window.history.pushState(null, '', targetUrl + '#filter-section');

                if (filterSection) {
                    filterSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            })
            .catch(function(err) {
                console.warn('AJAX filter fallback to standard submit:', err);
                form.submit();
            })
            .finally(function() {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                }
            });
        }
    });
});
</script>
@endpush
@endsection
