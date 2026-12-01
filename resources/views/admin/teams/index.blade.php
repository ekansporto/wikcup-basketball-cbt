@extends('layouts.admin')

@section('title', 'Kelola Tim — WIKCUP Admin')
@section('header_title', 'Kelola Data Tim')

@section('content')
<style>
    .admin-teams-chart-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    @media (max-width: 768px) {
        .admin-teams-chart-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<!-- Visualisasi Chart Tim & Pemain -->
<div class="admin-teams-chart-grid" style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <!-- Kartu Kiri: Bar Chart Jumlah Pemain per Tim -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm min-w-0 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-5 bg-orange-500 rounded-full inline-block"></span>
                    Jumlah Pemain per Tim
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Perbandingan jumlah pemain yang terdaftar pada masing-masing tim</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-50 px-3 py-1 rounded-full border border-slate-200 shrink-0">
                Total {{ $allTeams->sum('players_count') }} Pemain
            </span>
        </div>
        <div class="relative w-full overflow-hidden" style="height: 250px;">
            <canvas id="barPlayersChart"></canvas>
        </div>
    </div>

    <!-- Kartu Kanan: Doughnut Chart Proporsi Kategori Tim -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm min-w-0 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-5 bg-slate-900 rounded-full inline-block"></span>
                    Proporsi Kategori Tim
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Perbandingan jumlah tim kategori Putra (Boys) vs Putri (Girls)</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-50 px-3 py-1 rounded-full border border-slate-200 shrink-0">
                Total {{ $allTeams->count() }} Tim
            </span>
        </div>
        <div class="relative w-full flex items-center justify-center overflow-hidden" style="height: 250px;">
            <canvas id="doughnutCategoryChart"></canvas>
        </div>
    </div>
</div>

<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Daftar Tim Turnamen</h2>
            <p class="text-xs text-slate-500 mt-0.5">Admin membuat dan mengelola seluruh tim resmi yang bertanding</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.teams.export.excel') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl px-4 py-2.5 text-xs font-semibold inline-flex items-center gap-2 shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export Excel
            </a>
            <button type="button" onclick="openAddPlayerModal()" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition flex items-center gap-1.5">
                <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                + Tambah Pemain
            </button>
            <a href="{{ route('admin.teams.create') }}" class="px-4 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-500 text-white font-bold text-xs shadow-sm transition">
                + Tambah Tim Baru
            </a>
        </div>
    </div>

    <!-- Search Bar Admin Teams -->
    <div class="px-6 py-4 bg-slate-50/70 border-b border-slate-200/80">
        <div class="relative max-w-md" style="position: relative;">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400 flex items-center"
                  style="position: absolute; left: 0.875rem; top: 50%; transform: translateY(-50%); pointer-events: none; z-index: 10;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </span>
            <input type="text" id="adminTeamSearchInput" value="{{ $search ?? '' }}"
                   placeholder="Cari nama tim, kapten, atau nama pemain..." 
                   class="w-full pl-10 pr-9 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-medium text-slate-800 bg-white focus:ring-2 focus:ring-orange-500 focus:border-orange-500 outline-none transition shadow-sm"
                   style="padding-left: 2.5rem; padding-right: 2.25rem;">
            <button type="button" id="adminTeamSearchClear" 
                    class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center text-slate-400 hover:text-slate-600 {{ empty($search) ? 'hidden' : '' }}"
                    style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); z-index: 10;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-xs tracking-wider border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 w-16">Logo</th>
                    <th class="px-6 py-4">Nama Tim</th>
                    <th class="px-6 py-4 text-center">Kategori</th>
                    <th class="px-6 py-4 text-center">Jumlah Pemain</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium text-slate-800">
                @forelse($teams as $team)
                    @php $cap = $team->players->firstWhere('is_captain', true); @endphp
                    <tr class="admin-team-row hover:bg-slate-50 transition"
                        data-team-name="{{ strtolower($team->nama_tim) }}"
                        data-captain-name="{{ strtolower($cap ? $cap->nama : '') }}"
                        data-players="{{ strtolower($team->players->pluck('nama')->implode(' ')) }}">
                        <td class="px-6 py-4">
                            <img src="{{ $team->logo_url }}" alt="{{ $team->nama_tim }}" class="w-12 h-12 rounded-xl object-contain">
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-slate-900 text-base block">
                                {{ $team->nama_tim }}
                            </span>
                            @if($cap)
                                <div class="flex items-center gap-1.5 mt-1 text-xs">
                                    <span class="bg-amber-50 text-amber-700 border border-amber-200 px-1.5 py-0.5 rounded-full text-[10px] font-bold tracking-wider">CAPTAIN</span>
                                    <span class="font-medium text-slate-700">{{ $cap->nama }}</span>
                                    <span class="text-slate-400">#{{ $cap->no_punggung }}</span>
                                </div>
                            @else
                                <span class="text-[11px] text-slate-400 italic mt-0.5 block">Belum ada captain</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($team->kategori === 'Putri')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-pink-50 text-pink-700 border border-pink-200/80 shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-full bg-pink-500"></span> Putri (Girls)
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-blue-50 text-blue-700 border border-blue-200/80 shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Putra (Boys)
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/80">
                                <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span> {{ $team->players_count }} Pemain
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                            <button type="button" onclick="openAddPlayerModal({{ $team->id_team }}, '{{ addslashes($team->nama_tim) }}')" class="text-xs font-bold text-slate-700 hover:text-orange-600 transition">
                                + Pemain
                            </button>
                            <a href="{{ route('admin.teams.edit', $team->id_team) }}" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Edit
                            </a>
                            <form action="{{ route('admin.teams.destroy', $team->id_team) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus tim {{ $team->nama_tim }}? Seluruh pemain dan statistik terkait tim ini akan terhapus.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-700">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-400">Belum ada tim yang ditambahkan.</td>
                    </tr>
                @endforelse

                <!-- Real-time: Data Tidak Ditemukan -->
                <tr id="adminTeamNoResults" class="hidden">
                    <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 text-slate-400 mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <p class="font-bold text-slate-700 text-sm">Data tidak ditemukan</p>
                        <p class="text-xs text-slate-400 mt-1">Tidak ada tim, kapten, atau pemain yang cocok dengan kata kunci "<span id="adminTeamSearchKeyword" class="font-semibold text-slate-600"></span>"</p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t border-slate-100">
        {{ $teams->links() }}
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL: TAMBAH PEMAIN DARI HALAMAN TIM -->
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

            <!-- Pilih Tim / Sekolah -->
            <div>
                <label for="modal_id_team" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Sekolah / Tim <span class="text-rose-500">*</span></label>
                <select name="id_team" id="modal_id_team" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-semibold text-slate-800 bg-white focus:ring-2 focus:ring-orange-500 outline-none">
                    <option value="">-- Pilih Tim yang Sudah Ada --</option>
                    @foreach($allTeams as $t)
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

            <!-- Nama Pemain -->
            <div>
                <label for="modal_nama" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Nama Lengkap Pemain <span class="text-rose-500">*</span></label>
                <input type="text" name="nama" id="modal_nama" required 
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
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data dari Controller
    const teamLabels = {!! json_encode($allTeams->pluck('nama_tim')) !!};
    const playerCounts = {!! json_encode($allTeams->pluck('players_count')) !!};
    const putraCount = {{ $allTeams->where('kategori', 'Putra')->count() }};
    const putriCount = {{ $allTeams->where('kategori', 'Putri')->count() }};

    // 1. Bar Chart: Jumlah Pemain per Tim
    const barCanvas = document.getElementById('barPlayersChart');
    if (barCanvas) {
        new Chart(barCanvas, {
            type: 'bar',
            data: {
                labels: teamLabels,
                datasets: [{
                    label: 'Jumlah Pemain',
                    data: playerCounts,
                    backgroundColor: '#F97316',
                    hoverBackgroundColor: '#EA580C',
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 32,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        titleColor: '#FFFFFF',
                        bodyColor: '#F8FAFC',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return ` ${context.parsed.y} Pemain`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 11,
                                weight: '600'
                            },
                            color: '#64748B',
                            maxRotation: 40,
                            minRotation: 0,
                            callback: function(val, index) {
                                const label = this.getLabelForValue(val);
                                return label.length > 13 ? label.substring(0, 11) + '...' : label;
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 2,
                            font: {
                                size: 11,
                                weight: '600'
                            },
                            color: '#64748B'
                        },
                        grid: {
                            color: '#F1F5F9'
                        }
                    }
                }
            }
        });
    }

    // 2. Doughnut Chart: Proporsi Kategori Tim
    const doughnutCanvas = document.getElementById('doughnutCategoryChart');
    if (doughnutCanvas) {
        new Chart(doughnutCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Putra (Boys)', 'Putri (Girls)'],
                datasets: [{
                    data: [putraCount, putriCount],
                    backgroundColor: ['#0F172A', '#F97316'],
                    hoverBackgroundColor: ['#1E293B', '#EA580C'],
                    borderWidth: 3,
                    borderColor: '#FFFFFF',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            boxHeight: 12,
                            borderRadius: 6,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: {
                                size: 12,
                                weight: 'bold'
                            },
                            color: '#334155',
                            padding: 16
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        titleColor: '#FFFFFF',
                        bodyColor: '#F8FAFC',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const val = context.parsed;
                                const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                return ` ${context.label}: ${val} Tim (${pct}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
    // Data Mapping Kapten per Tim
    const teamCaptains = {
        @foreach($allTeams as $t)
            @php $cap = $t->players->firstWhere('is_captain', true); @endphp
            @if($cap)
                "{{ $t->id_team }}": {
                    id: {{ $cap->id_player }},
                    nama: "{{ addslashes($cap->nama) }}"
                },
            @endif
        @endforeach
    };

    window.updateCaptainVisibility = function(selectedTeamId, editingPlayerId = null) {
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
    };

    window.openAddPlayerModal = function(teamId = null, teamName = '') {
        const select = document.getElementById('modal_id_team');
        if (teamId) {
            select.value = teamId;
        } else {
            select.selectedIndex = 0;
        }

        const checkbox = document.getElementById('modal_is_captain');
        if (checkbox) checkbox.checked = false;

        const newTeamInput = document.getElementById('modal_nama_tim_baru');
        if (newTeamInput) newTeamInput.value = '';

        document.getElementById('modal_nama').value = '';
        document.getElementById('modal_no_punggung').value = '';
        document.getElementById('modal_kelas').value = '';

        updateCaptainVisibility(select.value, null);
        document.getElementById('addPlayerModal').classList.remove('hidden');
    };

    window.closeAddPlayerModal = function() {
        document.getElementById('addPlayerModal').classList.add('hidden');
    };

    const selectTeam = document.getElementById('modal_id_team');
    if (selectTeam) {
        selectTeam.addEventListener('change', function() {
            updateCaptainVisibility(this.value);
        });
    }

    const inputNewTeam = document.getElementById('modal_nama_tim_baru');
    if (inputNewTeam) {
        inputNewTeam.addEventListener('input', function() {
            if (this.value.trim().length > 0) {
                updateCaptainVisibility(null);
            } else if (selectTeam) {
                updateCaptainVisibility(selectTeam.value);
            }
        });
    }

    // Real-time Search Filter untuk Admin Daftar Tim
    const adminTeamSearchInput = document.getElementById('adminTeamSearchInput');
    const adminTeamSearchClear = document.getElementById('adminTeamSearchClear');
    const adminTeamRows = document.querySelectorAll('.admin-team-row');
    const adminTeamNoResults = document.getElementById('adminTeamNoResults');
    const adminTeamKeywordSpan = document.getElementById('adminTeamSearchKeyword');

    function filterAdminTeams() {
        if (!adminTeamSearchInput) return;
        const query = adminTeamSearchInput.value.toLowerCase().trim();

        if (query.length > 0) {
            if (adminTeamSearchClear) adminTeamSearchClear.classList.remove('hidden');
        } else {
            if (adminTeamSearchClear) adminTeamSearchClear.classList.add('hidden');
        }

        let matchCount = 0;
        adminTeamRows.forEach(row => {
            const teamName = row.getAttribute('data-team-name') || '';
            const capName = row.getAttribute('data-captain-name') || '';
            const players = row.getAttribute('data-players') || '';

            if (teamName.includes(query) || capName.includes(query) || players.includes(query)) {
                row.style.display = '';
                matchCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (matchCount === 0 && adminTeamRows.length > 0) {
            if (adminTeamKeywordSpan) adminTeamKeywordSpan.textContent = adminTeamSearchInput.value;
            if (adminTeamNoResults) adminTeamNoResults.classList.remove('hidden');
        } else {
            if (adminTeamNoResults) adminTeamNoResults.classList.add('hidden');
        }
    }

    if (adminTeamSearchInput) {
        adminTeamSearchInput.addEventListener('input', filterAdminTeams);
        if (adminTeamSearchInput.value.trim().length > 0) {
            filterAdminTeams();
        }
    }

    if (adminTeamSearchClear) {
        adminTeamSearchClear.addEventListener('click', function() {
            adminTeamSearchInput.value = '';
            filterAdminTeams();
            adminTeamSearchInput.focus();
        });
    }
});
</script>
@endpush
