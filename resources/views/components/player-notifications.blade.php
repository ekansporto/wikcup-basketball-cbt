@php
    \Illuminate\Support\Facades\Cache::remember(
        'wikcup_due_match_reminders_tick',
        60,
        fn () => app(\App\Services\PlayerNotificationService::class)->sendDueMatchReminders()
    );
    $notificationUser = Auth::user();
    $unreadNotificationCount = $notificationUser->unreadNotifications()->count();
    $playerNotifications = $notificationUser->notifications()->latest()->limit(8)->get();
    $latestUnreadToast = $playerNotifications->whereNull('read_at')->first();
    $justLoggedIn = (bool) session('just_logged_in', false);
@endphp

<div id="player-notifications" class="relative">
    <button
        id="player-notifications-toggle"
        type="button"
        class="relative inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-orange-300 hover:text-orange-600"
        aria-label="Notifikasi pemain"
        aria-controls="player-notifications-panel"
        aria-expanded="false"
    >
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-4.5-5.8V4a1.5 1.5 0 0 0-3 0v1.2A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0m6 0H9"/>
        </svg>
        @if($unreadNotificationCount > 0)
            <span class="absolute -right-1 -top-1 min-w-4 rounded-full bg-orange-600 px-1 text-center text-[10px] font-extrabold leading-4 text-white">
                {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
            </span>
        @endif
    </button>

    <div
        id="player-notifications-panel"
        class="absolute right-0 top-full z-[60] mt-2 hidden w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl"
    >
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Notifikasi</h2>
                <p class="text-[11px] font-medium text-slate-500">Pertandingan & MVP Race</p>
            </div>
            @if($unreadNotificationCount > 0)
                <form method="POST" action="{{ route('player.notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="text-[11px] font-bold text-orange-600 hover:text-orange-700">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto">
            @forelse($playerNotifications as $notification)
                @php
                    $notificationData = $notification->data;
                    $isUnread = is_null($notification->read_at);
                    $category = $notificationData['category'] ?? 'match';
                    $categoryLabel = $category === 'mvp'
                        ? (($notificationData['event'] ?? '') === 'match_mvp' ? 'MVP PERTANDINGAN' : 'MVP RACE')
                        : 'PERTANDINGAN';
                @endphp
                <article class="border-b border-slate-100 px-4 py-3 last:border-b-0 {{ $isUnread ? 'bg-orange-50/70' : 'bg-white' }}">
                    <div class="mb-1 flex items-center justify-between gap-2">
                        <span class="text-[9px] font-extrabold tracking-wider text-orange-700">{{ $categoryLabel }}</span>
                        <time class="shrink-0 text-[10px] font-medium text-slate-400">{{ $notification->created_at->diffForHumans() }}</time>
                    </div>
                    <a href="{{ route('player.notifications.open', $notification->id) }}" class="block">
                        <h3 class="text-xs font-extrabold text-slate-800">{{ $notificationData['title'] ?? 'Notifikasi WIKCUP' }}</h3>
                        <p class="mt-1 text-[11px] leading-relaxed text-slate-600">{{ $notificationData['body'] ?? '' }}</p>
                    </a>
                    @if($isUnread)
                        <form method="POST" action="{{ route('player.notifications.read', $notification->id) }}" class="mt-2">
                            @csrf
                            <button type="submit" class="text-[10px] font-bold text-orange-700 hover:text-orange-800">
                                Tandai sudah dibaca
                            </button>
                        </form>
                    @endif
                </article>
            @empty
                <p class="px-4 py-7 text-center text-xs font-medium text-slate-500">Belum ada notifikasi.</p>
            @endforelse
        </div>
        <div class="border-t border-slate-100 px-4 py-3 text-center">
            <a href="{{ route('player.notifications.index') }}" class="text-[11px] font-bold text-orange-600 hover:text-orange-700">
                Lihat Semua Notifikasi
            </a>
        </div>
    </div>
</div>

@if($latestUnreadToast)
    @php
        $toastData = $latestUnreadToast->data;
        $isMvpToast = ($toastData['category'] ?? 'match') === 'mvp';
        $toastTitle = $toastData['title'] ?? 'Notifikasi WIKCUP';
        $toastBody = \Illuminate\Support\Str::limit($toastData['body'] ?? '', 75);
    @endphp
    <div
        id="player-notification-toasts"
        data-just-logged-in="{{ $justLoggedIn ? '1' : '0' }}"
        style="position: fixed; bottom: 1.25rem; right: 1.25rem; z-index: 9999; width: min(22rem, calc(100vw - 2rem)); pointer-events: none;"
    >
        <div
            data-notif-toast-id="{{ $latestUnreadToast->id }}"
            class="player-notif-toast hidden"
            style="pointer-events: auto; background: #FFFFFF; border: 1px solid #E2E8F0; border-left: 4px solid {{ $isMvpToast ? '#F59E0B' : '#EA580C' }}; border-radius: 1rem; padding: 0.875rem 1rem; box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14); transition: opacity 0.25s ease, transform 0.25s ease;"
        >
            <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                <div style="width: 2rem; height: 2rem; border-radius: 0.625rem; background: {{ $isMvpToast ? '#FEF3C7' : '#FFF7ED' }}; color: {{ $isMvpToast ? '#D97706' : '#EA580C' }}; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.95rem;">
                    {{ $isMvpToast ? '🏆' : '🏀' }}
                </div>
                <div style="flex: 1; min-width: 0;">
                    <div style="font-size: 0.78rem; font-weight: 800; color: #0F172A; line-height: 1.3;">
                        {{ $toastTitle }}
                    </div>
                    <p style="margin: 0.2rem 0 0; font-size: 0.72rem; color: #475569; line-height: 1.4;">
                        {{ $toastBody }}
                    </p>
                    <a href="{{ route('player.notifications.open', $latestUnreadToast->id) }}"
                       style="display: inline-block; margin-top: 0.45rem; font-size: 0.72rem; font-weight: 700; color: #EA580C; text-decoration: none;">
                        Lihat Detail &rarr;
                    </a>
                </div>
                <button
                    type="button"
                    data-dismiss-toast="{{ $latestUnreadToast->id }}"
                    aria-label="Tutup notifikasi"
                    style="background: transparent; border: none; color: #94A3B8; font-size: 1.15rem; line-height: 1; cursor: pointer; padding: 0 0.15rem; flex-shrink: 0;"
                >&times;</button>
            </div>
        </div>
    </div>
@endif

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const wrapper = document.getElementById('player-notifications');
            const toggle = document.getElementById('player-notifications-toggle');
            const panel = document.getElementById('player-notifications-panel');

            if (!wrapper || !toggle || !panel) {
                return;
            }

            const closePanel = function () {
                panel.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
            };

            toggle.addEventListener('click', function () {
                const isOpen = !panel.classList.contains('hidden');
                panel.classList.toggle('hidden', isOpen);
                toggle.setAttribute('aria-expanded', String(!isOpen));
            });

            document.addEventListener('click', function (event) {
                if (!wrapper.contains(event.target)) {
                    closePanel();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closePanel();
                }
            });

            // Toast notification for latest unread player alert (moved to body so it stays fixed at bottom-right)
            const toastContainer = document.getElementById('player-notification-toasts');
            if (toastContainer) {
                document.body.appendChild(toastContainer);

                const storageKey = 'wikcup_seen_notif_toasts';
                if (toastContainer.dataset.justLoggedIn === '1') {
                    sessionStorage.removeItem(storageKey);
                }

                let seenIds = [];
                try {
                    seenIds = JSON.parse(sessionStorage.getItem(storageKey) || '[]');
                } catch (e) {
                    seenIds = [];
                }

                const markSeen = function (id) {
                    if (!seenIds.includes(id)) {
                        seenIds.push(id);
                        sessionStorage.setItem(storageKey, JSON.stringify(seenIds));
                    }
                };

                toastContainer.querySelectorAll('[data-notif-toast-id]').forEach(function (toastEl, index) {
                    const notifId = toastEl.dataset.notifToastId;
                    if (seenIds.includes(notifId)) {
                        toastEl.remove();
                        return;
                    }

                    toastEl.classList.remove('hidden');

                    const dismissToast = function () {
                        markSeen(notifId);
                        toastEl.style.opacity = '0';
                        toastEl.style.transform = 'translateY(8px)';
                        setTimeout(function () {
                            toastEl.remove();
                        }, 280);
                    };

                    const closeBtn = toastEl.querySelector('[data-dismiss-toast]');
                    if (closeBtn) {
                        closeBtn.addEventListener('click', dismissToast);
                    }

                    setTimeout(dismissToast, 9000 + (index * 1500));
                });
            }
        });
    </script>
@endpush
