<?php

namespace App\Providers;

use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.navigation', function ($view) {
            $unreadCount = 0;
            if (Auth::check()) {
                $unreadCount = Message::whereNull('read_at')
                    ->where('user_id', '!=', Auth::id())
                    ->whereHas('conversation', function ($q) {
                        $q->where('buyer_id', Auth::id())
                            ->orWhereIn('ticket_id', Auth::user()->tickets()->pluck('id'));
                    })
                    ->count();
            }
            $view->with('unreadMessagesCount', $unreadCount);
        });
    }
}
