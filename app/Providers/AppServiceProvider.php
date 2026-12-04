<?php

namespace App\Providers;

use App\Models\ProductChatMessage;
use App\Observers\ModelObservers;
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
        ModelObservers::register();

        View::composer('layouts.partials.seller-navbar', function ($view) {
            $user = Auth::user();

            $unreadChatMessages = collect();
            $unreadChatCount = 0;

            if ($user && $user->isSeller()) {
                $sellerProfile = $user->sellerProfile;

                if ($sellerProfile) {
                    $query = ProductChatMessage::query()
                        ->whereNull('read_at')
                        ->where('sender_id', '!=', $user->id)
                        ->whereHas('chat', function ($chatQuery) use ($sellerProfile) {
                            $chatQuery->where(
                                'seller_profile_id',
                                $sellerProfile->id
                            );
                        });

                    $unreadChatCount = (clone $query)->count();

                    $unreadChatMessages = $query
                        ->with([
                            'sender',
                            'chat.product',
                        ])
                        ->latest()
                        ->limit(5)
                        ->get();
                }
            }

            $view->with([
                'unreadChatMessages' => $unreadChatMessages,
                'unreadChatCount' => $unreadChatCount,
            ]);
        });
    }
}