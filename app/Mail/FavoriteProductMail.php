<?php

namespace App\Mail;

use App\Models\Product;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class FavoriteProductMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public Product $product,
        public Collection $similarProducts
    ) {}

    public function build()
    {
        return $this
            ->subject('Product Added to Your Favorites')
            ->view('emails.favorite-product');
    }
}
