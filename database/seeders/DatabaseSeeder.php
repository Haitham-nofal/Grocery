<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Order matters: parent tables (roles, users, categories, ...) must be
     * seeded before any table that references them via a foreign key.
     */
    public function run(): void
    {
        $this->call([
            // Independent / lookup tables
            RoleSeeder::class,
            SliderSeeder::class,
            IntroSeeder::class,
            FaqSeeder::class,
            // DeliveryPartnerSeeder::class,
            CouponSeeder::class,
            
            // Core entities
            UserSeeder::class,
            DeliveryPartnerProfileSeeder::class,
            SupportAgentProfileSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            ProductAttributeSeeder::class,
            
            // Depend on users
            TimeSlotsSeeder::class,
            AddressSeeder::class,
            PaymentMethodSeeder::class,
            NotificationPreferenceSeeder::class,
            PreferredDeliveryTimeSeeder::class,
            UserSessionSeeder::class,
            NotificationSeeder::class,
            ProductViewSeeder::class,
            RatingSeeder::class,

            // Cart / smart lists (depend on users + products)
            CartSeeder::class,
            SmartListSeeder::class,

            // Orders and everything that depends on an order
            OrderSeeder::class,
            PaymentSeeder::class,
            DeliverySeeder::class,
            SupportTicketSeeder::class,

            // Support chat
            ChatSeeder::class,
        ]);
    }
}
