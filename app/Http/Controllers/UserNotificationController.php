<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use BackedEnum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserNotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $query = $user->notifications();

        if ($request->string('filter')->toString() === 'unread') {
            $query->whereNull('read_at');
        }

        return view($this->UserNotifyView('inbox'), [
            'notifications' => $query->latest()->paginateForIndex(15),
            'unreadCount' => $user->unreadNotifications()->count(),

        ]);
    }

    public function markRead(string $id): RedirectResponse
    {
        // Only the signed-in user's own notifications can be found here
        auth()->user()->notifications()->findOrFail($id)->markAsRead();

        return back();
    }

    public function read(string $id): RedirectResponse
    {
        return $this->markRead($id);
    }

    public function destroy(string $id): RedirectResponse
    {
        auth()->user()->notifications()->findOrFail($id)->delete();

        return back()->with('success', 'Notification deleted successfully.');
    }

    public function markAllRead(): RedirectResponse
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read.');
    }

    public function readAll(): RedirectResponse
    {
        return $this->markAllRead();
    }

    private function currentRole(): string
    {
        $role = auth()->user()?->role;

        return $role instanceof BackedEnum ? (string) $role->value : (string) $role;
    }

    public function show(string $id): View
    {
        $user = auth()->user();

        // Only retrieve notifications belonging to the signed-in user.
        $notification = $user->notifications()->findOrFail($id);

        // Mark as read when the user opens the notification.
        if ($notification->read_at === null) {
            $notification->forceFill([
                'read_at' => now(),
            ])->save();
        }

        $role = $this->currentRole();

        return view($this->UserNotifyView('show'), [
            'notification' => $notification,

        ]);
    }

    private function UserNotifyView(string $page): string
    {
        $area = match (true) {
            request()->routeIs('teacher.*') => 'teacher',
            request()->routeIs('accountant.*') => 'accountant',
            request()->routeIs('staff.*') => 'staff',
            request()->routeIs('parent.*') => 'parent',
            request()->routeIs('admin.*') => 'admin',
            default => 'student',
        };

        return "{$area}.notify.{$page}";
    }

    private function UserNotifyRoute(string $action): string
    {
        $area = match (true) {
            request()->routeIs('teacher.*') => 'teacher',
            request()->routeIs('accountant.*') => 'accountant',
            request()->routeIs('staff.*') => 'staff',
            request()->routeIs('parent.*') => 'parent',
            request()->routeIs('admin.*') => 'admin',
            default => 'student',
        };

        return "{$area}.notify.{$action}";
    }
}
