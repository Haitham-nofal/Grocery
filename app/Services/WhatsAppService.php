<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    protected $token;

    protected $phoneId;

    protected $baseUrl;

    public function __construct()
    {
        $this->token = config('services.whatsapp.token');
        $this->phoneId = config('services.whatsapp.phone_number_id');
        $this->baseUrl = "https://facebook.com{$this->phoneId}/messages"; // Check Meta docs for latest API version
    }

    // Send a template message (Required by Meta to initiate a conversation)
    public function sendTemplate($to, $templateName, $languageCode = 'en_US')
    {
        return Http::withToken($this->token)->post($this->baseUrl, [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => ['code' => $languageCode],
            ],
        ]);
    }

    // Send a regular text message (Only works within a 24-hour customer service window)
    public function sendText($to, $message)
    {
        return Http::withToken($this->token)->post($this->baseUrl, [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $to,
            'type' => 'text',
            'text' => ['preview_url' => false, 'body' => $message],
        ]);
    }
}
