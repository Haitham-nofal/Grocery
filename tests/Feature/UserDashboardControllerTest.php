<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('returns dashboard data for the authenticated user only', function () {
    $role = Role::query()->create(['name' => 'customer']);
    $user = User::factory()->create(['role_id' => $role->id]);
    $otherUser = User::factory()->create(['role_id' => $role->id]);
    $categoryId = DB::table('categories')->insertGetId([
        'name_en' => 'Fruit',
        'name_ar' => 'Fruit',
    ]);
    $couponId = DB::table('coupons')->insertGetId([
        'code' => 'DASHBOARD10',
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
    $pendingProductId = DB::table('products')->insertGetId([
        'category_id' => $categoryId,
        'name' => 'Pending Product',
        'descreption' => 'Product description',
        'image' => 'product.jpg',
    ]);
    $shippedProductId = DB::table('products')->insertGetId([
        'category_id' => $categoryId,
        'name' => 'Shipped Product',
        'descreption' => 'Product description',
        'image' => 'product.jpg',
    ]);
    $otherProductId = DB::table('products')->insertGetId([
        'category_id' => $categoryId,
        'name' => 'Other Product',
        'descreption' => 'Product description',
        'image' => 'product.jpg',
    ]);
    $createOrder = function (int $userId, int $addressId, string $status, int $total) use ($couponId): int {
        return DB::table('order')->insertGetId([
            'user_id' => $userId,
            'address_id' => $addressId,
            'coupon_id' => $couponId,
            'subtotal' => $total,
            'delivery_fee' => 0,
            'total' => $total,
            'status' => $status,
        ]);
    };
    $pendingOrderId = $createOrder($user->id, $addressId, 'pending', 12);
    $shippedOrderId = $createOrder($user->id, $addressId, 'shipped', 20);
    $createOrder($user->id, $addressId, 'canceled', 100);
    $otherShippedOrderId = $createOrder($otherUser->id, $otherAddressId, 'shipped', 50);
    DB::table('order_items')->insert([
        [
            'order_id' => $pendingOrderId,
            'product_id' => $pendingProductId,
            'unit_price' => 12,
        ],
        [
            'order_id' => $shippedOrderId,
            'product_id' => $shippedProductId,
            'unit_price' => 20,
        ],
        [
            'order_id' => $otherShippedOrderId,
            'product_id' => $otherProductId,
            'unit_price' => 50,
        ],
    ]);

    Sanctum::actingAs($user);

    $this->getJson('/api/user/dashboard')
        ->assertOk()
        ->assertExactJson([
            'data' => [
                'user_id' => $user->id,
                'current_cart' => [[
                    'id' => $pendingOrderId,
                    'status' => 'pending',
                    'total' => '12.00',
                    'items' => ['Pending Product'],
                ]],
                'active_orders' => [[
                    'id' => $shippedOrderId,
                    'status' => 'shipped',
                    'total' => '20.00',
                    'items' => ['Shipped Product'],
                ]],
                'credits' => 20,
            ],
        ]);
});

it('returns 401 when unauthenticated', function () {
    $this->getJson('/api/user/dashboard')
        ->assertUnauthorized();
});
