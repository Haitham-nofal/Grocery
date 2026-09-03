<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['question' => 'How do I place an order?', 'answer' => 'Browse products, add them to your cart, and proceed to checkout.'],
            ['question' => 'What payment methods are accepted?', 'answer' => 'We accept cards, digital wallets, and cash on delivery.'],
            ['question' => 'How long does delivery take?', 'answer' => 'Standard delivery takes 30-90 minutes depending on your area.'],
            ['question' => 'Can I cancel my order?', 'answer' => 'Yes, you can cancel your order before it is confirmed by the store.'],
            ['question' => 'How do I use a coupon code?', 'answer' => 'Enter your coupon code at checkout before completing your order.'],
            ['question' => 'What is your return policy?', 'answer' => 'If an item arrives damaged or incorrect, contact support within 24 hours.'],
        ];

        foreach ($faqs as $faq) {
            DB::table('frequently_asked_questions')->insert([
                'question' => $faq['question'],
                'answer'   => $faq['answer'],
            ]);
        }
    }
}
