<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use App\Models\Setting;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateDefaultSetting
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        
    }

    /**
     * Handle the event.
     */
    public function handle(UserRegistered $event): void
    {
     Setting::create([
            'user_id' => $event->user->id,
            'language' => 'en',
            'mode' => 'light',
            'order_updated' => true,
            'promotional_email' => true,
            'nutrition_insights' => true,
            'price_alerts' => true,
        ]);
    }
}
