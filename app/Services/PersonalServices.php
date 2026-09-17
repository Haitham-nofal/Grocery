<?php
namespace App\Services;

use Illuminate\Support\Facades\Auth;

class PersonalServices{
public function updateProfile(array $data): array
{
    $user = Auth::user();

    $userData = [];

    if (array_key_exists('name', $data)) {
        $userData['name'] = $data['name'];
    }

    if (array_key_exists('phone', $data)) {
        $userData['phone'] = $data['phone'];
    }

    if (array_key_exists('email', $data)) {
        $userData['email'] = $data['email'];
    }

    if (!empty($userData)) {
        $user->update($userData);
    }

    if (array_key_exists('language', $data)) {
        $user->setting()->updateOrCreate(
            [
                'user_id' => $user->id,
            ],
            [
                'language' => $data['language'],
            ]
        );
    }

    return [
        'user' => $user->fresh(),
        'setting' => $user->setting()->first(),
    ];
}
}