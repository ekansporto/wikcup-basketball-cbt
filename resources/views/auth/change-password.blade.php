@extends('layouts.app')

@section('title', 'Ganti Password — WIKCUP')

@section('content')
<div class="min-h-[65vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-3xl p-7 sm:p-9 border border-slate-200 shadow-xl">
        <div class="mb-6">
            <h1 class="text-2xl font-black text-slate-900">Buat Password Baru</h1>
            <p class="text-sm text-slate-600 mt-2">Password sementara harus diganti sebelum Anda melanjutkan menggunakan akun.</p>
        </div>

        <form action="{{ route('player.password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Password Baru</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required autofocus
                           class="w-full px-4 pr-11 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm bg-slate-50/50 focus:bg-white outline-none transition">
                    <button type="button" onclick="togglePasswordVisibility('password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" aria-label="Tampilkan password">
                        <svg class="eye-open w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg class="eye-closed w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.58 10.59A2 2 0 0012 14a2 2 0 001.42-.59M9.88 5.09A10.4 10.4 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.79 9.79 0 01-2.1 3.48M6.61 6.61C4.62 7.77 3.06 9.65 2.458 12A9.79 9.79 0 006.2 17.37 10.4 10.4 0 0012 19"/></svg>
                    </button>
                </div>
                @error('password')
                    <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                           class="w-full px-4 pr-11 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-sm bg-slate-50/50 focus:bg-white outline-none transition">
                    <button type="button" onclick="togglePasswordVisibility('password_confirmation')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" aria-label="Tampilkan konfirmasi password">
                        <svg class="eye-open w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg class="eye-closed w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.58 10.59A2 2 0 0012 14a2 2 0 001.42-.59M9.88 5.09A10.4 10.4 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.79 9.79 0 01-2.1 3.48M6.61 6.61C4.62 7.77 3.06 9.65 2.458 12A9.79 9.79 0 006.2 17.37 10.4 10.4 0 0012 19"/></svg>
                    </button>
                </div>
            </div>

            <p class="text-xs text-slate-500">Gunakan minimal 8 karakter, huruf besar dan kecil, angka, serta simbol.</p>

            <button type="submit" class="w-full py-3 rounded-xl bg-orange-600 hover:bg-orange-500 text-white font-bold text-sm transition">
                Simpan Password Baru
            </button>
        </form>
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
