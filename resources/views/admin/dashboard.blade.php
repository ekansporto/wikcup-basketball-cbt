@extends('layouts.admin')

@section('title', 'Admin Dashboard — WIKCUP')
@section('header_title', 'Ringkasan Turnamen')

@section('content')
<div class="space-y-8">
    <!-- METRICS CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Tim -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-slate-300 transition-all duration-200 flex items-center justify-between group">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Tim</div>
                <div class="text-3xl font-black text-slate-900 mt-1">{{ $totalTeams }}</div>
                <a href="{{ route('admin.teams.index') }}" class="text-xs font-bold text-orange-600 hover:text-orange-700 mt-2 inline-block">Kelola Tim →</a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>

        <!-- Total Pemain -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-slate-300 transition-all duration-200 flex items-center justify-between group">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Pemain</div>
                <div class="text-3xl font-black text-slate-900 mt-1">{{ $totalPlayers }}</div>
                <a href="{{ route('admin.teams.index') }}" class="text-xs font-bold text-orange-600 hover:text-orange-700 mt-2 inline-block">Kelola Pemain →</a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
        </div>

        <!-- Total Pertandingan -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-slate-300 transition-all duration-200 flex items-center justify-between group">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Pertandingan</div>
                <div class="text-3xl font-black text-slate-900 mt-1">{{ $totalMatches }}</div>
                <a href="{{ route('admin.matches.index') }}" class="text-xs font-bold text-orange-600 hover:text-orange-700 mt-2 inline-block">Kelola Jadwal →</a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 border border-orange-100 flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>

        <!-- Total Foto Galeri -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-slate-300 transition-all duration-200 flex items-center justify-between group">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Foto Galeri</div>
                <div class="text-3xl font-black text-slate-900 mt-1">{{ $totalGalleries }}</div>
                <a href="{{ route('admin.galleries.index') }}" class="text-xs font-bold text-orange-600 hover:text-orange-700 mt-2 inline-block">Kelola Galeri →</a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 border border-purple-100 flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- RECENT MATCHES TABLE -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900">Pertandingan Terbaru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Daftar pertandingan terkini yang telah dicatat panitia</p>
            </div>
            <a href="{{ route('admin.matches.create') }}" class="px-4 py-2 rounded-xl bg-orange-600 hover:bg-orange-500 text-white font-bold text-xs shadow-sm transition">
                + Tambah Pertandingan
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-xs tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3.5">Tanggal & Waktu</th>
                        <th class="px-6 py-3.5">Tim A</th>
                        <th class="px-6 py-3.5 text-center">Skor</th>
                        <th class="px-6 py-3.5">Tim B</th>
                        <th class="px-6 py-3.5">Lokasi</th>
                        <th class="px-6 py-3.5 text-center">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-800">
                    @forelse($recentMatches as $m)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 text-xs text-slate-500">
                                {{ $m->formatted_date }} <br>
                                <span class="font-bold text-slate-700">{{ $m->formatted_time }}</span>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">
                                {{ $m->teamA->nama_tim }}
                            </td>
                            <td class="px-6 py-4 text-center font-extrabold text-base">
                                @if($m->is_finished)
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-900">{{ $m->skor_tim_a }} - {{ $m->skor_tim_b }}</span>
                                @else
                                    <span class="text-slate-400 font-normal text-xs">Belum ada skor</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">
                                {{ $m->teamB->nama_tim }}
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600">
                                {{ $m->lokasi }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($m->is_finished)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Selesai</span>
                                @elseif($m->is_today)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 border border-rose-200">Hari Ini</span>
                                @elseif($m->tanggal && $m->tanggal->lt(\Carbon\Carbon::today()))
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">Pending</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-orange-50 text-orange-700 border border-orange-200">Mendatang</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.matches.edit', $m->id_match) }}" class="text-xs font-bold text-slate-600 hover:text-slate-900">Edit</a>
                                <a href="{{ route('admin.statistics.index', ['match_id' => $m->id_match]) }}" class="text-xs font-bold text-orange-600 hover:text-orange-700 whitespace-nowrap">Box Score →</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-400">Belum ada data pertandingan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
