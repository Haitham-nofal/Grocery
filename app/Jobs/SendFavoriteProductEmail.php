<?php

namespace App\Jobs;

use App\Mail\FavoriteProductMail;
use App\Models\Favorite;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendFavoriteProductEmail implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $favoriteId
    ) {}

    public function handle(): void
    {
        $favorite = Favorite::with([
            'user',
            'product.category',
        ])->find($this->favoriteId);

        if (! $favorite || ! $favorite->user?->email || ! $favorite->product) {
            return;
        }

        $similarProducts = $favorite->product
            ->newQuery()
            ->where('category_id', $favorite->product->category_id)
            ->where('id', '!=', $favorite->product->id)
            ->latest()
            ->take(4)
            ->get();

        Mail::to($favorite->user->email)
            ->send(
                new FavoriteProductMail(
                    $favorite->user,
                    $favorite->product,
                    $similarProducts
                )
            );
    }
}
