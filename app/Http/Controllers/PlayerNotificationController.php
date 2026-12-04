<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class PlayerNotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->isPlayer(), 403);

        $notifications = $user->notifications()->latest()->paginate(20);

        return view('player.notifikasi', compact('notifications'));
    }

    public function open(Request $request, string $notificationId): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->isPlayer(), 403);

        $notification = $user->notifications()->whereKey($notificationId)->firstOrFail();
        $notification->markAsRead();
        $data = $notification->data;
        $matchId = $data['match_id'] ?? $notification->related_match_id;

        if ($matchId) {
            return redirect()->route('result.show', ['id' => $matchId]);
        }

        return redirect()->route('player.profile');
    }

    public function markRead(Request $request, string $notificationId): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->isPlayer(), 403);

        $notification = $user->notifications()->whereKey($notificationId)->firstOrFail();
        $notification->markAsRead();

        return back();
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->isPlayer(), 403);

        $user->unreadNotifications()->update(['read_at' => now()]);

        return back();
    }
}
