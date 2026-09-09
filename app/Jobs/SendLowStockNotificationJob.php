<?php
namespace App\Jobs;

use App\Mail\LowStockAlertMail;
use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendLowStockNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public $tries = 3;

    public function __construct(public Product $product)
    {
    }

    public function handle(): void
    {

    $adminEmail = config('mail.admin_address', 'haithamnofal049@gmail.com');

    Mail::to($adminEmail)->send(new LowStockAlertMail($this->product));
    }
}
