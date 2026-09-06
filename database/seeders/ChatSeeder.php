<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChatSeeder extends Seeder
{
    public function run(): void
    {
        $botReplies = [
            'Hi! How can I help you today?',
            'Let me check that for you.',
            'Your order status has been updated.',
            'Is there anything else I can help with?',
        ];
        $userMessages = [
            'Where is my order?',
            'I want to cancel my order.',
            'Can I change my delivery address?',
            'The product I received is damaged.',
            'How do I apply a coupon code?',
        ];

        $userIds = DB::table('users')->inRandomOrder()->pluck('id')
            ->take((int) (DB::table('users')->count() * 0.3));

        foreach ($userIds as $userId) {
            $startedAt = Carbon::now()->subDays(fake()->numberBetween(0, 30));
            $handedToHuman = fake()->boolean(30);

            $chatId = DB::table('chats')->insertGetId([
                'user_id' => $userId,
                'handed_to_human' => $handedToHuman,
                'started_at' => $startedAt,
                'ended_at' => fake()->boolean(80) ? $startedAt->copy()->addMinutes(fake()->numberBetween(2, 30)) : null,
            ]);

            $messageCount = fake()->numberBetween(2, 8);
            $createdAt = $startedAt->copy();

            for ($i = 0; $i < $messageCount; $i++) {
                $isUserTurn = $i % 2 === 0;
                $senderType = $isUserTurn ? 'user' : ($handedToHuman && $i > 3 ? 'agent' : 'bot');

                DB::table('chat_messages')->insert([
                    'chat_id' => $chatId,
                    'sender_type' => $senderType,
                    'message' => $isUserTurn ? fake()->randomElement($userMessages) : fake()->randomElement($botReplies),
                    'created_at' => $createdAt->copy()->addMinutes($i * 2),
                ]);
            }
        }
    }
}
