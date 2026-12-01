@extends('layouts.app')

@section('title', 'Tim & Pemain — WIKCUP Basketball')

@section('content')
<!-- Page Header Banner -->
<div class="relative py-14 border-b border-slate-200/80 bg-white overflow-hidden">
    <!-- Abstract Blurred Circles Background (Samain persis design) -->
    <div class="absolute -top-16 left-1/4 w-[420px] h-[420px] rounded-full bg-orange-300/40 blur-[110px] pointer-events-none"></div>
    <div class="absolute top-0 right-10 w-[380px] h-[380px] rounded-full bg-cyan-200/40 blur-[100px] pointer-events-none"></div>
    <div class="absolute -bottom-10 left-10 w-[320px] h-[320px] rounded-full bg-emerald-200/30 blur-[90px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-orange-50 border border-orange-200/70 text-orange-600 text-xs font-bold mb-3 uppercase tracking-wider shadow-sm">
            <span class="w-2 h-2 rounded-full bg-[#EA580C] animate-pulse"></span>
            Turnamen Basket Resmi SMK Wikrama Bogor
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-[#0B132B]">Tim & Pemain</h1>
        <p class="text-slate-600 mt-2 text-sm sm:text-base max-w-2xl font-normal">Daftar tim basket dan skuad pemain resmi yang bertanding di turnamen Wikrama Cup Basketball</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Filter Kategori Divisi & Search Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <!-- Filter Kategori Divisi -->
        <div class="flex items-center gap-1.5 bg-white p-1.5 rounded-2xl border border-slate-200/90 shadow-sm w-full sm:w-auto shrink-0 overflow-x-auto">
            <span class="text-xs font-bold text-slate-400 pl-2 pr-1 hidden sm:inline whitespace-nowrap shrink-0">Divisi:</span>
            <a href="{{ route('team.index', array_merge(request()->query(), ['kategori' => 'semua'])) }}" 
               class="tab-btn tab-btn-semua whitespace-nowrap shrink-0 text-center {{ $kategori === 'semua' ? 'active' : '' }}"
               style="white-space: nowrap;">
                Semua
            </a>
            <a href="{{ route('team.index', array_merge(request()->query(), ['kategori' => 'Putra'])) }}" 
               class="tab-btn tab-btn-putra whitespace-nowrap shrink-0 text-center {{ strtolower($kategori) === 'putra' ? 'active' : '' }}"
               style="white-space: nowrap;">
                Putra
            </a>
            <a href="{{ route('team.index', array_merge(request()->query(), ['kategori' => 'Putri'])) }}" 
               class="tab-btn tab-btn-putri whitespace-nowrap shrink-0 text-center {{ strtolower($kategori) === 'putri' ? 'active' : '' }}"
               style="white-space: nowrap;">
                Putri
            </a>
        </div>

        <!-- Search Bar -->
        <div class="relative w-full sm:max-w-md" style="position: relative;">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400 flex items-center"
                  style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); pointer-events: none; z-index: 10;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </span>
            <input type="text" id="publicTeamSearchInput" value="{{ $search ?? '' }}"
                   placeholder="Cari nama pemain atau nama sekolah..." 
                   class="w-full pl-10 pr-9 py-2.5 rounded-2xl border border-slate-200/90 text-xs sm:text-sm font-medium text-slate-800 bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition shadow-sm"
                   style="padding-left: 2.5rem; padding-right: 2.25rem;">
            <button type="button" id="publicTeamSearchClear" 
                    class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center text-slate-400 hover:text-slate-600 {{ empty($search) ? 'hidden' : '' }}"
                    style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); z-index: 10;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Grid Tim & Pemain -->
    <div id="publicTeamGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($teams as $team)
            @php
                $playerNames = $team->players->pluck('nama')->implode(' ');
                $searchData = strtolower($team->nama_tim . ' ' . $team->kategori . ' ' . $playerNames);
            @endphp
            <div class="public-team-card bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-orange-200 transition duration-200 flex flex-col justify-between group"
                 data-team-name="{{ strtolower($team->nama_tim) }}"
                 data-players="{{ strtolower($playerNames) }}"
                 data-search="{{ $searchData }}">
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <img src="{{ $team->logo_url }}" alt="{{ $team->nama_tim }}" class="w-16 h-16 rounded-2xl object-contain group-hover:scale-105 transition duration-200 shrink-0">
                        <div>
                            <h3 class="font-black text-lg text-[#0B132B] group-hover:text-orange-600 transition leading-snug">
                                {{ $team->nama_tim }}
                            </h3>
                            <div class="flex items-center gap-1.5 mt-1.5 flex-wrap">
                                @if($team->kategori === 'Putri')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-black bg-pink-50 text-pink-700 border border-pink-200">
                                        Putri
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-black bg-blue-50 text-blue-700 border border-blue-200">
                                        Putra
                                    </span>
                                @endif
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">
                                    {{ $team->players_count }} Pemain
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-400 font-semibold">Roster & Profil</span>
                    <a href="{{ route('team.show', $team->id_team) }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-[#0B132B] group-hover:bg-[#FF5722] transition shadow-sm">
                        Lihat Tim
                        <svg class="w-3.5 h-3.5 ml-1.5 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-1 sm:col-span-2 lg:col-span-3 bg-white rounded-3xl p-12 text-center border border-slate-200 text-slate-500 shadow-sm">
                Belum ada data tim yang terdaftar.
            </div>
        @endforelse

        <!-- Pesan Real-time: Data Tidak Ditemukan -->
        <div id="publicTeamNoResults" class="hidden col-span-1 sm:col-span-2 lg:col-span-3 bg-white rounded-3xl p-12 text-center border border-slate-200 text-slate-500 shadow-sm">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 text-slate-400 mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <p class="font-bold text-slate-800 text-base">Data tidak ditemukan</p>
            <p class="text-xs text-slate-500 mt-1">Tidak ada tim atau pemain yang cocok dengan kata kunci "<span id="publicTeamSearchKeyword" class="font-semibold text-slate-700"></span>"</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('publicTeamSearchInput');
    const searchClear = document.getElementById('publicTeamSearchClear');
    const cards = document.querySelectorAll('.public-team-card');
    const noResults = document.getElementById('publicTeamNoResults');
    const keywordSpan = document.getElementById('publicTeamSearchKeyword');

    function filterTeams() {
        const query = searchInput.value.toLowerCase().trim();

        if (query.length > 0) {
            searchClear.classList.remove('hidden');
        } else {
            searchClear.classList.add('hidden');
        }

        let visibleCount = 0;
        cards.forEach(card => {
            const teamName = card.getAttribute('data-team-name') || '';
            const players = card.getAttribute('data-players') || '';
            const searchData = card.getAttribute('data-search') || '';

            if (teamName.includes(query) || players.includes(query) || searchData.includes(query)) {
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
        searchInput.addEventListener('input', filterTeams);
        // Jalankan initial filter jika ada search value dari request query
        if (searchInput.value.trim().length > 0) {
            filterTeams();
        }
    }

    if (searchClear) {
        searchClear.addEventListener('click', function() {
            searchInput.value = '';
            filterTeams();
            searchInput.focus();
        });
    }
});
</script>
@endpush
@endsection

