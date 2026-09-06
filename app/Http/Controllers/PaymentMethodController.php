<?php

namespace App\Http\Controllers;

use App\Http\Resources\PaymentMethodCollection;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function show(Request $request): PaymentMethodCollection
    {
        $user = $request->user()->loadMissing('paymentMethods');

        return PaymentMethodCollection::make($user->paymentMethods)
            ->additional(['user_id' => $user->id]);
    }
}
