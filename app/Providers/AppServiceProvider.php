<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Message;
use App\Models\Notification;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $userId = Auth::id();

                try {
                    $unreadChatCount = Message::where('sender_id', '!=', $userId)
                        ->whereNull('read_at')
                        ->whereHas('chat', function ($q) use ($userId) {
                            $q->where('client_id', $userId)->orWhere('freelancer_id', $userId);
                        })
                        ->count();

                    $unreadNotificationCount = Notification::where('user_id', $userId)
                        ->where('is_read', false)
                        ->count();

                    $recentNotifications = Notification::where('user_id', $userId)
                        ->orderBy('created_at', 'desc')
                        ->limit(6)
                        ->get();
                } catch (\Throwable $e) {
                    $unreadChatCount = 0;
                    $unreadNotificationCount = 0;
                    $recentNotifications = collect();
                }

                $view->with([
                    'unreadChatCount' => $unreadChatCount,
                    'unreadNotificationCount' => $unreadNotificationCount,
                    'recentNotifications' => $recentNotifications,
                ]);
            } else {
                $view->with([
                    'unreadChatCount' => 0,
                    'unreadNotificationCount' => 0,
                    'recentNotifications' => collect(),
                ]);
            }
        });
    }
}
