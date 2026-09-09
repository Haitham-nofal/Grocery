<?php

namespace App\Services\Admin;

class StoreSettingService
{
    public function getGeneralSettings(): array
    {
        return [
            'store_name' => 'Grocery+ Supermarket',
            'store_tagline' => 'Smart Grocery, Delivered Fast',
            'store_email' => 'help@groceryplus.com',
            'store_phone' => '+20 100 000 0000',
            'store_address' => '5th Settlement, New Cairo, Cairo, Egypt',
            'currency' => 'USD ($)',
            'timezone' => 'Africa/Cairo (UTC+3)',
        ];
    }

    public function getStoreSettings(): array
    {
        return [
            'branches' => [
                ['name' => '5th Settlement Main Hub', 'address' => 'Road 90, New Cairo', 'pickup_enabled' => true],
                ['name' => 'Maadi Express Branch', 'address' => 'Degla, Maadi', 'pickup_enabled' => true],
                ['name' => 'Rehab City Hub', 'address' => 'Gate 6, Rehab City', 'pickup_enabled' => false],
            ],
            'operating_hours' => '08:00 AM - 12:00 AM Daily',
            'minimum_order_amount' => 15.00,
        ];
    }

    public function getDeliverySettings(): array
    {
        return [
            'standard_delivery_fee' => 5.00,
            'priority_delivery_fee' => 12.00,
            'free_delivery_threshold' => 50.00,
            'priority_max_minutes' => 30,
            'standard_max_minutes' => 60,
            'auto_dispatch' => true,
        ];
    }

    public function getTaxSettings(): array
    {
        return [
            'vat_enabled' => true,
            'tax_percentage' => 14.0,
            'prices_include_tax' => false,
            'tax_registration_number' => 'EG-TAX-984712901',
        ];
    }

    public function getNotificationSettings(): array
    {
        return [
            'order_confirmation' => true,
            'order_shipped' => true,
            'delivery_updates' => true,
            'out_of_stock_alerts' => true,
            'sla_warning_alerts' => true,
            'email_notifications' => true,
            'sms_notifications' => true,
            'push_notifications' => true,
        ];
    }

    public function getSecuritySettings(): array
    {
        return [
            'mfa_required' => true,
            'min_password_length' => 12,
            'session_timeout_minutes' => 60,
            'max_login_attempts' => 5,
            'lockout_minutes' => 15,
        ];
    }

    public function getMfaSettings(): array
    {
        return [
            'otp_digits' => 4,
            'otp_expiry_minutes' => 3,
            'channels' => ['Email', 'SMS', 'Google Authenticator'],
            'fallback_enabled' => true,
        ];
    }

    public function getEmailSettings(): array
    {
        return [
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.mailtrap.io',
            'mail_port' => '2525',
            'mail_from_address' => 'noreply@groceryplus.com',
            'mail_from_name' => 'Grocery+ Platform',
        ];
    }

    public function getSmsSettings(): array
    {
        return [
            'sms_provider' => 'Twilio / Vodafone SMS Gateway',
            'sender_id' => 'GROCERYPLUS',
            'otp_template' => 'Your Grocery+ verification code is: {otp}. Valid for 3 minutes.',
        ];
    }

    public function updateStoreSettings(array $data): bool
    {
        return true;
    }

    public function updateSecuritySettings(array $data): bool
    {
        return true;
    }

    public function updateNotificationSettings(array $data): bool
    {
        return true;
    }
}
