<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    public function markAsRead(string $id): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! Schema::hasTable('notifications')) {
            return back();
        }

        $notification = $user->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        $targetUrl = $notification->data['url'] ?? null;

        if (is_string($targetUrl) && $targetUrl !== '' && $targetUrl !== '#') {
            $appHost = parse_url(config('app.url'), PHP_URL_HOST);
            $targetHost = parse_url($targetUrl, PHP_URL_HOST);

            if (str_starts_with($targetUrl, '/') || $targetHost === null || $targetHost === $appHost || $targetHost === request()->getHost()) {
                return redirect()->to($targetUrl);
            }
        }

        return back();
    }

    public function markAllAsRead(): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (Schema::hasTable('notifications')) {
            $user->unreadNotifications->markAsRead();
        }

        return back();
    }
}
