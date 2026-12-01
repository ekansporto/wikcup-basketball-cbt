@extends('layouts.admin')

@section('title', 'Kelola Jadwal & Hasil — WIKCUP Admin')
@section('header_title', 'Kelola Jadwal & Hasil Pertandingan')

@section('content')
<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Jadwal & Hasil Pertandingan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola tanggal, jam, venue, serta update skor hasil pertandingan</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.matches.export.excel') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl px-4 py-2.5 text-xs font-semibold inline-flex items-center gap-2 shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export Excel
            </a>
            <a href="{{ route('admin.matches.create') }}" class="px-4 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-500 text-white font-bold text-xs shadow-sm transition">
                + Tambah Jadwal Baru
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-xs tracking-wider border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 min-w-[150px] whitespace-nowrap">Waktu & Tanggal</th>
                    <th class="px-6 py-4 min-w-[180px] lg:min-w-[200px]">Tim A</th>
                    <th class="px-6 py-4 text-center min-w-[115px] whitespace-nowrap">Skor Akhir</th>
                    <th class="px-6 py-4 min-w-[180px] lg:min-w-[200px]">Tim B</th>
                    <th class="px-6 py-4 whitespace-nowrap">Lokasi</th>
                    <th class="px-6 py-4 text-center whitespace-nowrap">Status</th>
                    <th class="px-6 py-4 text-right whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium text-slate-800">
                @forelse($matches as $m)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-xs text-slate-500 min-w-[150px] whitespace-nowrap">
                            {{ $m->formatted_date }} <br>
                            <span class="font-bold text-slate-700">{{ $m->formatted_time }}</span>
                            <div class="mt-1">
                                @if(($m->teamA->kategori ?? 'Putra') === 'Putri')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-pink-50 text-pink-700 border border-pink-200">
                                        Putri
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-black bg-blue-50 text-blue-700 border border-blue-200">
                                        Putra
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-900 min-w-[180px] lg:min-w-[200px]">
                            <div class="flex items-center gap-2">
                                <img src="{{ $m->teamA->logo_url }}" alt="" class="w-7 h-7 rounded-lg object-contain shrink-0">
                                <span class="whitespace-nowrap">{{ $m->teamA->nama_tim }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center font-black text-base min-w-[115px] whitespace-nowrap">
                            @if($m->is_finished)
                                <span class="px-3 py-1 rounded-xl bg-slate-900 text-orange-400 border border-slate-800 whitespace-nowrap inline-block">{{ $m->skor_tim_a }} - {{ $m->skor_tim_b }}</span>
                            @else
                                <span class="text-xs text-slate-400 font-normal whitespace-nowrap">Belum ada skor</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-900 min-w-[180px] lg:min-w-[200px]">
                            <div class="flex items-center gap-2">
                                <img src="{{ $m->teamB->logo_url }}" alt="" class="w-7 h-7 rounded-lg object-contain shrink-0">
                                <span class="whitespace-nowrap">{{ $m->teamB->nama_tim }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-600 whitespace-nowrap">
                            {{ $m->lokasi }}
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            @if($m->is_finished)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">Selesai</span>
                            @elseif($m->is_today)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 border border-rose-200 whitespace-nowrap">Hari Ini</span>
                            @elseif($m->tanggal && $m->tanggal->lt(\Carbon\Carbon::today()))
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200 whitespace-nowrap">Pending</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-orange-50 text-orange-700 border border-orange-200 whitespace-nowrap">Mendatang</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-3 whitespace-nowrap">
                                <a href="{{ route('admin.matches.edit', $m->id_match) }}" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                    Edit
                                </a>
                                <form action="{{ route('admin.matches.destroy', $m->id_match) }}" method="POST" class="inline m-0" onsubmit="return confirm('Yakin ingin menghapus pertandingan ini? Seluruh statistik box score pertandingan ini juga akan dihapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-700">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-slate-400">Belum ada jadwal pertandingan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t border-slate-100">
        {{ $matches->links() }}
    </div>
</div>
@endsection
