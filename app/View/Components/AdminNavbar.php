<?php

namespace App\View\Components;

use App\Models\AdminNotification;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AdminNavbar extends Component
{
    public function render(): View|Closure|string
    {
        $unreadNotifications = AdminNotification::unread()->latest()->take(10)->get();
        $unreadCount = AdminNotification::unread()->count();

        return view('components.admin-navbar', compact('unreadNotifications', 'unreadCount'));
    }
}
