@extends('layouts.admin')

@section('title', 'Tambah Jadwal Pertandingan — WIKCUP Admin')
@section('header_title', 'Tambah Jadwal Pertandingan')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
    <div class="border-b border-slate-100 pb-4 mb-6">
        <h2 class="text-xl font-extrabold text-slate-900">Form Tambah Jadwal Baru</h2>
        <p class="text-xs text-slate-500 mt-0.5">Pilih Tim A dan Tim B dari database, tentukan jadwal dan lokasi</p>
    </div>

    <form action="{{ route('admin.matches.store') }}" method="POST" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <!-- Tim A -->
            <div>
                <label for="team_a_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Tim A (Tuan Rumah / Tim 1) <span class="text-rose-500">*</span>
                </label>
                <select name="team_a_id" id="team_a_id" required onchange="handleTeamAChange(this)"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm transition outline-none bg-white font-medium">
                    <option value="" data-kategori="">-- Pilih Tim A --</option>
                    <optgroup label="DIVISI PUTRA (BOYS)">
                        @foreach($teams->where('kategori', 'Putra') as $t)
                            <option value="{{ $t->id_team }}" data-kategori="Putra" {{ old('team_a_id') == $t->id_team ? 'selected' : '' }}>
                                {{ $t->nama_tim }} (Putra)
                            </option>
                        @endforeach
                    </optgroup>
                    <optgroup label="DIVISI PUTRI (GIRLS)">
                        @foreach($teams->where('kategori', 'Putri') as $t)
                            <option value="{{ $t->id_team }}" data-kategori="Putri" {{ old('team_a_id') == $t->id_team ? 'selected' : '' }}>
                                {{ $t->nama_tim }} (Putri)
                            </option>
                        @endforeach
                    </optgroup>
                </select>
                <div id="category_hint_a" class="mt-1 text-[11px] font-bold text-slate-500 hidden"></div>
                @error('team_a_id')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tim B -->
            <div>
                <label for="team_b_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Tim B (Tamu / Tim 2) <span class="text-rose-500">*</span>
                </label>
                <select name="team_b_id" id="team_b_id" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm transition outline-none bg-white font-medium">
                    <option value="" data-kategori="">-- Pilih Tim B --</option>
                    <optgroup id="optgroup_putra_b" label="DIVISI PUTRA (BOYS)">
                        @foreach($teams->where('kategori', 'Putra') as $t)
                            <option value="{{ $t->id_team }}" data-kategori="Putra" class="team-b-opt team-b-putra" {{ old('team_b_id') == $t->id_team ? 'selected' : '' }}>
                                {{ $t->nama_tim }} (Putra)
                            </option>
                        @endforeach
                    </optgroup>
                    <optgroup id="optgroup_putri_b" label="DIVISI PUTRI (GIRLS)">
                        @foreach($teams->where('kategori', 'Putri') as $t)
                            <option value="{{ $t->id_team }}" data-kategori="Putri" class="team-b-opt team-b-putri" {{ old('team_b_id') == $t->id_team ? 'selected' : '' }}>
                                {{ $t->nama_tim }} (Putri)
                            </option>
                        @endforeach
                    </optgroup>
                </select>
                <div id="category_hint_b" class="mt-1 text-[11px] text-slate-500 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                    <span id="hint_b_text">Pilih Tim A terlebih dahulu untuk mencocokkan kategori.</span>
                </div>
                @error('team_b_id')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal -->
            <div>
                <label for="tanggal" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Tanggal Pertandingan</label>
                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm transition outline-none">
                @error('tanggal')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jam -->
            <div>
                <label for="jam" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Jam Pertandingan</label>
                <input type="time" name="jam" id="jam" value="{{ old('jam', '15:30') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm transition outline-none">
                @error('jam')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Lokasi -->
            <div class="sm:col-span-2">
                <label for="lokasi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Lokasi / Arena</label>
                <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi', 'Lapangan Utama SMK Wikrama') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm transition outline-none"
                       placeholder="Contoh: Lapangan Utama SMK Wikrama">
                @error('lokasi')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Optional Score Setup -->
        <div class="pt-4 border-t border-slate-100">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 mb-3">Skor Hasil (Isi jika pertandingan sudah selesai)</h3>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label for="skor_tim_a" class="block text-xs font-medium text-slate-700 mb-1">Skor Tim A</label>
                    <input type="number" name="skor_tim_a" id="skor_tim_a" min="0" value="{{ old('skor_tim_a') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm outline-none"
                           placeholder="Kosongkan jika belum selesai">
                </div>
                <div>
                    <label for="skor_tim_b" class="block text-xs font-medium text-slate-700 mb-1">Skor Tim B</label>
                    <input type="number" name="skor_tim_b" id="skor_tim_b" min="0" value="{{ old('skor_tim_b') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm outline-none"
                           placeholder="Kosongkan jika belum selesai">
                </div>
            </div>
        </div>

        <!-- Submit & Cancel -->
        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <a href="{{ route('admin.matches.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-orange-600 hover:bg-orange-500 shadow-md shadow-orange-600/30 transition">
                Simpan Jadwal
            </button>
        </div>
    </form>
</div>

<script>
function handleTeamAChange(selectEl) {
    const selectedOption = selectEl.options[selectEl.selectedIndex];
    const category = selectedOption.getAttribute('data-kategori');
    const teamAId = selectEl.value;

    const selectB = document.getElementById('team_b_id');
    const optgroupPutra = document.getElementById('optgroup_putra_b');
    const optgroupPutri = document.getElementById('optgroup_putri_b');
    const hintB = document.getElementById('hint_b_text');
    const hintA = document.getElementById('category_hint_a');

    if (!category) {
        if (optgroupPutra) optgroupPutra.style.display = '';
        if (optgroupPutri) optgroupPutri.style.display = '';
        hintB.textContent = 'Pilih Tim A terlebih dahulu untuk mencocokkan kategori.';
        hintA.classList.add('hidden');
        return;
    }

    // Show indicator on Tim A
    hintA.classList.remove('hidden');
    if (category === 'Putri') {
        hintA.innerHTML = '<span class="text-pink-600">Divisi Putri (Girls)</span>';
        if (optgroupPutra) optgroupPutra.style.display = 'none';
        if (optgroupPutri) optgroupPutri.style.display = '';
        hintB.innerHTML = '<span class="text-pink-700 font-bold">Hanya menampilkan tim divisi Putri</span> agar tidak bertanding silang kategori.';
    } else {
        hintA.innerHTML = '<span class="text-blue-600">Divisi Putra (Boys)</span>';
        if (optgroupPutra) optgroupPutra.style.display = '';
        if (optgroupPutri) optgroupPutri.style.display = 'none';
        hintB.innerHTML = '<span class="text-blue-700 font-bold">Hanya menampilkan tim divisi Putra</span> agar tidak bertanding silang kategori.';
    }

    // Disable same team option in Tim B and check if current selected Tim B is valid
    const currentBSelected = selectB.options[selectB.selectedIndex];
    if (currentBSelected && currentBSelected.value) {
        const currentBCat = currentBSelected.getAttribute('data-kategori');
        if (currentBCat !== category || currentBSelected.value === teamAId) {
            selectB.value = '';
        }
    }

    // Disable/Enable options in select B
    for (let i = 0; i < selectB.options.length; i++) {
        const opt = selectB.options[i];
        const optCat = opt.getAttribute('data-kategori');
        if (!optCat) continue; // default placeholder

        if (optCat !== category || opt.value === teamAId) {
            opt.disabled = true;
        } else {
            opt.disabled = false;
        }
    }
}

// Trigger once on page load if old value exists
document.addEventListener('DOMContentLoaded', function() {
    const selectA = document.getElementById('team_a_id');
    if (selectA && selectA.value) {
        handleTeamAChange(selectA);
    }
});
</script>
@endsection
