<?php

namespace App\Http\Controllers;

use App\Constants\AppConst;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function loadmoreNotifications(Request $request)
    {
        $page = $request->get('page', 1); // Get page number, default 1
        $perPage = AppConst::PAGE; // Number of notifications per page
        $offset = ($page - 1) * $perPage; // Calculate offset
        $notifications = auth()->user()->notifications()->latest()
            ->offset($offset)
            ->limit($perPage)
            ->get();

        $html = view('partials.notification-item', compact('notifications'))->render();

        return response()->json([
            'html' => $html,
            'hasMore' => auth()->user()->notifications()->count() > ($offset + $notifications->count()),
        ]);
    }

    public function markNotificationAsRead(Request $request)
    {
        $notification = auth()->user()->notifications()->find($request->id);
        if ($notification) {
            $notification->markAsRead();
            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'error'], 404);
    }

    public function markAllNotificationsAsRead(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            $user->unreadNotifications->markAsRead();

            return response()->json([
                'status' => 'success',
                'message' => 'All notifications marked as read.'
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'User not authenticated.'
        ], 401);
    }
}
