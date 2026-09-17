<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    // Meta verification route
    public function verify(Request $request)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if ($mode && $token) {
            if ($mode === 'subscribe' && $token === config('services.whatsapp.verify_token')) {
                return response($challenge, 200);
            }
        }

        return response('Unauthorized', 403);
    }

    // Handle incoming messages
    public function handle(Request $request)
    {
        $data = $request->all();

        // Process message payload safely inside a log or database
        Log::info('Incoming WhatsApp Payload:', $data);

        // Access the actual message content if it exists
        if (isset($data['entry'][0]['changes'][0]['value']['messages'][0])) {
            $message = $data['entry'][0]['changes'][0]['value']['messages'][0];
            $from = $message['from']; // Sender's phone number
            $text = $message['text']['body'] ?? ''; // Message content

            // Your logic here (e.g., auto-reply, save to DB, trigger jobs)
        }

        return response('EVENT_RECEIVED', 200);
    }
}
