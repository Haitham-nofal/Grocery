<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationPreference extends Model
{
  protected $fillable=  ['user_id', 'order_confirmation', 'order_shipped', 'delivery_updates', 'push_notifications', 'account_security_alerts', 'payment_billing_notifications', 'cart_reminders', 'out_of_stock_alerts', 'sms_notifications', 'email_notifications'];
    protected $table = 'notification_preference';

    protected function casts(): array
    {
        return [
            'order_confirmation' => 'boolean',
            'order_shipped' => 'boolean',
            'delivery_updates' => 'boolean',
            'push_notifications' => 'boolean',
            'account_security_alerts' => 'boolean',
            'payment_billing_notifications' => 'boolean',
            'cart_reminders' => 'boolean',
            'out_of_stock_alerts' => 'boolean',
            'sms_notifications' => 'boolean',
            'email_notifications' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
