<?php

namespace App\Listeners;

use App\Events\ProductAddedToFavorite;
use App\Jobs\SendFavoriteProductEmail;

class QueueFavoriteProductEmail
{
    public function handle(ProductAddedToFavorite $event): void
    {
        SendFavoriteProductEmail::dispatch(
            $event->favorite->id
        );
    }
}
