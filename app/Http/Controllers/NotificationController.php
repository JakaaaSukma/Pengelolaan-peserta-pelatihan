<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAsRead(Request $request, Notification $notification): JsonResponse|RedirectResponse
    {
        if ((int) $notification->user_id !== (int) Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (! $notification->is_read) {
            $notification->is_read = true;
            $notification->save();
        }

        $unreadCount = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'notification_id' => $notification->id,
                'unread_count' => $unreadCount,
            ]);
        }

        return back();
    }

    public function markAllAsRead(Request $request): JsonResponse|RedirectResponse
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'unread_count' => 0,
            ]);
        }

        return back();
    }
}
