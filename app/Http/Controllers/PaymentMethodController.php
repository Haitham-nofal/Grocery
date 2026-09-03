<?php

namespace App\Http\Controllers;

use App\Http\Resources\PaymentMethodCollection;
use App\Models\User;

class PaymentMethodController extends Controller
{
    public function show(): PaymentMethodCollection
    {
        $user = User::query()
            ->with('paymentMethods')
            ->findOrFail(1);

        return PaymentMethodCollection::make($user->paymentMethods)
            ->additional(['user_id' => $user->id]);
    }
}
