@extends('layouts.app')

@section('title', 'Registrasi Pemain — WIKCUP Basketball')

@section('content')
<div class="min-h-[78vh] flex items-center py-10 lg:py-16 relative overflow-hidden bg-white">
    <!-- Abstract Blurred Circles Background (Samain persis design) -->
    <div class="absolute -top-20 left-10 w-[420px] h-[420px] rounded-full bg-orange-300/40 blur-[110px] pointer-events-none"></div>
    <div class="absolute top-1/3 right-1/4 w-[380px] h-[380px] rounded-full bg-cyan-200/45 blur-[100px] pointer-events-none"></div>
    <div class="absolute -bottom-20 left-1/4 w-[400px] h-[400px] rounded-full bg-amber-200/40 blur-[110px] pointer-events-none"></div>
    <div class="absolute bottom-10 right-10 w-[320px] h-[320px] rounded-full bg-emerald-200/35 blur-[90px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            
            <!-- LEFT COLUMN: Headline & 3 Feature Cards (Sesuai dengan Login) -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                
                <!-- Tag Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-orange-50 border border-orange-200/80 text-orange-600 text-xs font-bold uppercase tracking-wider shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                    PENDAFTARAN RESMI PEMAIN WIKCUP 2026
                </div>

                <!-- Main Heading -->
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-[#0B132B] leading-[1.15]">
                    Daftarkan Dirimu & Raih<br>
                    Prestasi di <span style="color: #00A7B5 !important;">Wikrama Cup</span>
                </h1>

                <!-- Subtitle Description -->
                <p class="text-sm sm:text-base text-slate-600 max-w-xl mx-auto lg:mx-0 leading-relaxed font-normal">
                    Daftarkan akun pemain Anda untuk mencatat profil atlet, rekap statistik pertandingan individu, dan pantau performa bersama tim terbaik SMK Wikrama Bogor.
                </p>

                <!-- 3 Feature Cards -->
                <div class="space-y-3.5 max-w-xl mx-auto lg:mx-0 pt-2">
                    
                    <!-- Card 1 -->
                    <div class="bg-white/90 backdrop-blur rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-sm flex items-start gap-4 hover:border-orange-300 transition text-left">
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-slate-900 text-sm sm:text-base">Profil & Jersey Eksklusif</h4>
                            <p class="text-xs text-slate-500 font-normal mt-0.5 leading-relaxed">
                                Pencatatan nomor punggung, posisi bermain, dan foto tim resmi turnamen.
                            </p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white/90 backdrop-blur rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-sm flex items-start gap-4 hover:border-cyan-300 transition text-left">
                        <div class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-slate-900 text-sm sm:text-base">Tracking Statistik Lengkap</h4>
                            <p class="text-xs text-slate-500 font-normal mt-0.5 leading-relaxed">
                                Rekap data poin, assist, rebound, dan akurasi tembakan secara real-time.
                            </p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white/90 backdrop-blur rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-sm flex items-start gap-4 hover:border-emerald-300 transition text-left">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-slate-900 text-sm sm:text-base">Verifikasi Cepat & Aman</h4>
                            <p class="text-xs text-slate-500 font-normal mt-0.5 leading-relaxed">
                                Terdaftar resmi di bawah naungan Panitia & Wasit Wikrama Basketball Championship.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- Bottom Verification Note -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-50/80 border border-emerald-200/80 text-emerald-800 text-xs font-semibold shadow-sm">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Data pemain diverifikasi otomatis untuk validitas pertandingan resmi.</span>
                </div>

            </div>

            <!-- RIGHT COLUMN: Registration Form Card -->
            <div class="lg:col-span-5 flex justify-center lg:justify-end">
                <div class="w-full max-w-md bg-white rounded-3xl p-7 sm:p-9 border border-slate-200/90 shadow-2xl relative overflow-hidden">
                    
                    <!-- Decorative Glow Background -->
                    <div class="absolute -top-12 -right-12 w-36 h-36 rounded-full bg-orange-400/10 blur-2xl pointer-events-none"></div>
                    <div class="absolute -bottom-12 -left-12 w-36 h-36 rounded-full bg-cyan-400/10 blur-2xl pointer-events-none"></div>

                    <!-- Header Logo Icon -->
                    <div class="text-center pb-5 mb-5 border-b border-slate-100">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white mx-auto shadow-md shadow-orange-500/25 mb-3"
                             style="background: linear-gradient(135deg, #F97316, #EA580C) !important; color: #FFFFFF !important;">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Registrasi Pemain</h2>
                        <p class="text-xs text-slate-500 mt-1 font-normal">Daftarkan akun Anda untuk mencatat profil dan statistik turnamen</p>
                    </div>

                    <!-- Register Form -->
                    <form action="{{ route('register') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Nama Lengkap -->
                        <div>
                            <label for="name" class="block text-[11px] font-black uppercase tracking-wider text-slate-700 mb-1.5">
                                NAMA LENGKAP
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-xs sm:text-sm font-medium bg-slate-50/50 focus:bg-white outline-none transition shadow-sm"
                                   placeholder="Contoh: Rizky Pratama">
                            @error('name')
                                <p class="text-xs text-rose-600 mt-1 font-semibold flex items-center gap-1"><svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg> {{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-[11px] font-black uppercase tracking-wider text-slate-700 mb-1.5">
                                EMAIL
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-xs sm:text-sm font-medium bg-slate-50/50 focus:bg-white outline-none transition shadow-sm"
                                   placeholder="nama@email.com">
                            @error('email')
                                <p class="text-xs text-rose-600 mt-1 font-semibold flex items-center gap-1"><svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg> {{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-[11px] font-black uppercase tracking-wider text-slate-700 mb-1.5">
                                PASSWORD
                            </label>
                            <div class="relative">
                                <input type="password" name="password" id="password" required
                                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-xs sm:text-sm font-medium bg-slate-50/50 focus:bg-white outline-none transition shadow-sm pr-10"
                                       placeholder="Minimal 8 karakter (kombinasi)">
                                <button type="button" onclick="togglePasswordVisibility('password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                    <svg class="eye-open w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg class="eye-closed w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.58 10.59A2 2 0 0012 14a2 2 0 001.42-.59M9.88 5.09A10.4 10.4 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.79 9.79 0 01-2.1 3.48M6.61 6.61C4.62 7.77 3.06 9.65 2.458 12A9.79 9.79 0 006.2 17.37 10.4 10.4 0 0012 19"/></svg>
                                </button>
                            </div>
                            <!-- Password Strength Criteria Hint -->
                            <div class="mt-2 p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-[11px] text-slate-600 space-y-1">
                                <p class="font-bold text-slate-700 text-[11px]">Syarat Keamanan Password:</p>
                                <div class="grid grid-cols-2 gap-1 text-[10px]">
                                    <span class="flex items-center gap-1 text-slate-500">✔ Min. 8 Karakter</span>
                                    <span class="flex items-center gap-1 text-slate-500">✔ Huruf Besar (A-Z)</span>
                                    <span class="flex items-center gap-1 text-slate-500">✔ Huruf Kecil (a-z)</span>
                                    <span class="flex items-center gap-1 text-slate-500">✔ Angka & Simbol (!@#$)</span>
                                </div>
                            </div>
                            @error('password')
                                <p class="text-xs text-rose-600 mt-1.5 font-semibold flex items-center gap-1"><svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg> {{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Konfirmasi Password -->
                        <div>
                            <label for="password_confirmation" class="block text-[11px] font-black uppercase tracking-wider text-slate-700 mb-1.5">
                                KONFIRMASI PASSWORD
                            </label>
                            <div class="relative">
                                <input type="password" name="password_confirmation" id="password_confirmation" required
                                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-xs sm:text-sm font-medium bg-slate-50/50 focus:bg-white outline-none transition shadow-sm pr-10"
                                       placeholder="Ulangi password di atas">
                                <button type="button" onclick="togglePasswordVisibility('password_confirmation')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                    <svg class="eye-open w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg class="eye-closed w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.58 10.59A2 2 0 0012 14a2 2 0 001.42-.59M9.88 5.09A10.4 10.4 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.79 9.79 0 01-2.1 3.48M6.61 6.61C4.62 7.77 3.06 9.65 2.458 12A9.79 9.79 0 006.2 17.37 10.4 10.4 0 0012 19"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Role Info Notice -->
                        <div class="p-3 rounded-xl bg-orange-50/80 border border-orange-200/80 text-[11px] text-orange-900 flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-orange-200/70 text-orange-700 flex items-center justify-center font-bold shrink-0 text-[10px]">ℹ</span>
                            <span>Akun yang didaftarkan otomatis berstatus sebagai <strong>Pemain</strong>.</span>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full py-3.5 px-4 rounded-xl font-extrabold text-xs sm:text-sm text-white shadow-lg shadow-orange-600/30 transition duration-200 transform hover:-translate-y-0.5 hover:opacity-95 mt-2"
                                style="background: linear-gradient(135deg, #EA580C, #F97316) !important; color: #FFFFFF !important;">
                            Daftar Akun Pemain →
                        </button>
                    </form>

                    <!-- Bottom Link to Login -->
                    <div class="pt-5 mt-5 border-t border-slate-100 text-center text-xs text-slate-500">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}" class="font-extrabold text-orange-600 hover:text-orange-700 hover:underline ml-1">
                            Login Sekarang
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    function togglePasswordVisibility(fieldId) {
        const input = document.getElementById(fieldId);
        const button = input?.nextElementSibling;
        if (!input || !button) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.querySelector('.eye-open')?.classList.toggle('hidden', show);
        button.querySelector('.eye-closed')?.classList.toggle('hidden', !show);
        button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    }
</script>
@endpush
@endsection
