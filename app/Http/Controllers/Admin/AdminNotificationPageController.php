<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminNotificationPageController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        $status = $request->validate([
            'status' => ['nullable', 'in:all,unread,read'],
        ])['status'] ?? 'all';

        $user = $request->user();

        $query = $user->notifications();

        if ($status === 'unread') {
            $query->whereNull('read_at');
        } elseif ($status === 'read') {
            $query->whereNotNull('read_at');
        }

        $notifications = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.notifications.daftar-notifikasi', [
            'notifications' => $notifications,
            'status' => $status,
            'totalNotifications' => $user->notifications()->count(),
            'unreadNotifications' => $user->unreadNotifications()->count(),
            'readNotifications' => $user->readNotifications()->count(),
        ]);
    }

    public function markRead(Request $request, string $id): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        return back()->with('success', 'Notifikasi berhasil ditandai sudah dibaca.');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $request->user()
            ->unreadNotifications
            ->markAsRead();

        return back()->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail()
            ->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }
}
