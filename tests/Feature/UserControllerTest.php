<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(LazilyRefreshDatabase::class);

it('returns the authenticated user', function () {
    $role = Role::query()->create(['name' => 'admin']);
    $user = User::factory()->create([
        'name' => 'Authenticated User',
        'email' => 'authenticated@example.com',
        'phone' => '01012345678',
        'role_id' => $role->id,
    ]);

    Sanctum::actingAs($user);

    $this->getJson('/api/user')
        ->assertOk()
        ->assertExactJson([
            'data' => [
                'id' => $user->id,
                'name' => 'Authenticated User',
                'email' => 'authenticated@example.com',
                'phone' => '01012345678',
                'role' => 'admin',
                'created_at' => $user->created_at->toIso8601String(),
            ],
        ]);
});

it('returns 401 when unauthenticated', function () {
    $this->getJson('/api/user')
        ->assertUnauthorized();
});
