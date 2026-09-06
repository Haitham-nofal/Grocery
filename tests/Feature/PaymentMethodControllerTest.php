<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('returns payment methods for the authenticated user only', function () {
    $role = Role::query()->create(['name' => 'customer']);
    $user = User::factory()->create(['role_id' => $role->id]);
    $otherUser = User::factory()->create(['role_id' => $role->id]);

    DB::table('payment_methods')->insert([
        'user_id' => $user->id,
        'type' => 'visa',
        'stripe_token' => 'pm_authenticated',
        'last_four' => '4242',
        'is_default' => true,
    ]);
    DB::table('payment_methods')->insert([
        'user_id' => $otherUser->id,
        'type' => 'mastercard',
        'stripe_token' => 'pm_other',
        'last_four' => '4444',
        'is_default' => false,
    ]);

    Sanctum::actingAs($user);

    $this->getJson('/api/user/payment-methods')
        ->assertOk()
        ->assertExactJson([
            'data' => [[
                'type' => 'visa',
                'last_four' => '4242',
                'is_default' => true,
            ]],
            'user_id' => $user->id,
        ]);
});

it('returns 401 when unauthenticated', function () {
    $this->getJson('/api/user/payment-methods')
        ->assertUnauthorized();
});
