@extends('layouts.app')

@section('title', 'Notifikasi Saya — WIKCUP')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900">Notifikasi Saya</h1>
            <p class="text-sm text-slate-500 mt-1">Pertandingan dan penghargaan MVP Anda</p>
        </div>
        @if($notifications->where('read_at', null)->count() > 0)
            <form method="POST" action="{{ route('player.notifications.read-all') }}">
                @csrf
                <button type="submit" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        @forelse($notifications as $notification)
            @php
                $data = $notification->data;
                $unread = is_null($notification->read_at);
                $category = ($data['category'] ?? '') === 'mvp'
                    ? (($data['event'] ?? '') === 'match_mvp' ? 'MVP PERTANDINGAN' : 'MVP RACE')
                    : 'PERTANDINGAN';
            @endphp
            <article class="border-b border-slate-100 px-5 py-4 last:border-b-0 {{ $unread ? 'bg-orange-50/70' : 'bg-white' }}">
                <div class="flex items-start justify-between gap-3">
                    <a href="{{ route('player.notifications.open', $notification->id) }}" class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            @if($unread)
                                <span class="w-2 h-2 rounded-full bg-orange-500 shrink-0"></span>
                            @endif
                            <span class="text-[9px] font-extrabold tracking-wider text-orange-700">{{ $category }}</span>
                        </div>
                        <h2 class="mt-1 text-sm font-extrabold text-slate-800">{{ $data['title'] ?? 'Notifikasi WIKCUP' }}</h2>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">{{ $data['body'] ?? '' }}</p>
                    </a>
                    <time class="shrink-0 text-[10px] font-medium text-slate-400">{{ $notification->created_at->diffForHumans() }}</time>
                </div>
                @if($unread)
                    <form method="POST" action="{{ route('player.notifications.read', $notification->id) }}" class="mt-3">
                        @csrf
                        <button type="submit" class="text-[10px] font-bold text-orange-700 hover:text-orange-800">
                            Tandai Sudah Dibaca
                        </button>
                    </form>
                @endif
            </article>
        @empty
            <p class="px-5 py-12 text-center text-sm text-slate-500">Belum ada notifikasi.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
