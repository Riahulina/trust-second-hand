<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /** Filter: ?unread=1 */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = $request->boolean('unread') ? $user->unreadNotifications() : $user->notifications();

        $notifications = $query->paginate(15)->through(fn ($n) => [
            'id' => $n->id,
            'event' => $n->data['event'] ?? null,
            'title' => $n->data['title'] ?? null,
            'message' => $n->data['message'] ?? null,
            'data' => $n->data['data'] ?? [],
            'read_at' => $n->read_at,
            'created_at' => $n->created_at,
        ]);

        return response()->json($notifications);
    }

    public function unreadCount(Request $request): JsonResponse
    {
        return response()->json(['unread' => $request->user()->unreadNotifications()->count()]);
    }

    public function markRead(Request $request, string $id): JsonResponse
    {
        $request->user()->notifications()->where('id', $id)->firstOrFail()->markAsRead();

        return response()->json(['message' => 'Ditandai sudah dibaca.']);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json(['message' => 'Semua notifikasi ditandai sudah dibaca.']);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $request->user()->notifications()->where('id', $id)->firstOrFail()->delete();

        return response()->json(['message' => 'Notifikasi dihapus.']);
    }
}
