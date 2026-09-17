<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('returns order history for the authenticated user only', function () {
    $role = Role::query()->create(['name' => 'customer']);
    $user = User::factory()->create(['role_id' => $role->id]);
    $otherUser = User::factory()->create(['role_id' => $role->id]);
    $categoryId = DB::table('categories')->insertGetId([
        'name_en' => 'Fruit',
        'name_ar' => 'Fruit',
    ]);
    $couponId = DB::table('coupons')->insertGetId([
        'code' => 'TEST10',
        'discount_type' => 'percentage',
        'discount_value' => 10,
        'expires_at' => now()->addDay(),
    ]);

    $addressId = DB::table('addresses')->insertGetId([
        'user_id' => $user->id,
        'label' => 'Home',
        'address' => '1 Main Street',
        'city' => 'Cairo',
        'provenance' => 'Giza',
        'postal_code' => '12345',
    ]);
    $otherAddressId = DB::table('addresses')->insertGetId([
        'user_id' => $otherUser->id,
        'label' => 'Home',
        'address' => '2 Main Street',
        'city' => 'Cairo',
        'provenance' => 'Giza',
        'postal_code' => '12345',
    ]);
    $productId = DB::table('products')->insertGetId([
        'category_id' => $categoryId,
        'name' => 'Authenticated Product',
        'descreption' => 'Product description',
        'image' => 'product.jpg',
    ]);
    $otherProductId = DB::table('products')->insertGetId([
        'category_id' => $categoryId,
        'name' => 'Other Product',
        'descreption' => 'Product description',
        'image' => 'product.jpg',
    ]);
    $orderId = DB::table('order')->insertGetId([
        'user_id' => $user->id,
        'address_id' => $addressId,
        'coupon_id' => $couponId,
        'subtotal' => 10,
        'delivery_fee' => 2,
        'total' => 12,
    ]);
    $otherOrderId = DB::table('order')->insertGetId([
        'user_id' => $otherUser->id,
        'address_id' => $otherAddressId,
        'coupon_id' => $couponId,
        'subtotal' => 10,
        'delivery_fee' => 2,
        'total' => 12,
    ]);
    DB::table('order_items')->insert([
        [
            'order_id' => $orderId,
            'product_id' => $productId,
            'unit_price' => 10,
        ],
        [
            'order_id' => $otherOrderId,
            'product_id' => $otherProductId,
            'unit_price' => 10,
        ],
    ]);

    Sanctum::actingAs($user);

    $this->getJson('/api/user/orders')
        ->assertOk()
        ->assertExactJson([
            'data' => [[
                'status' => 'pending',
                'items' => ['Authenticated Product'],
            ]],
            'user_id' => $user->id,
        ]);

    $this->getJson('/api/orders/history')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $orderId)
        ->assertJsonPath('data.0.items.0.product.name', 'Authenticated Product');
});

it('returns 401 when unauthenticated', function () {
    $this->getJson('/api/user/orders')
        ->assertUnauthorized();
});
