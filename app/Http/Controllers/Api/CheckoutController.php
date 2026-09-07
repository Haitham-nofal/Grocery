<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Models\Address;
use App\Models\Coupon;
use App\Models\Order;
use App\Traits\ApiJsonTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    use ApiJsonTrait;


    public function store(Request $request, StoreCheckoutRequest $storeForm)
    {
        $data = $storeForm->validated();
        $cart = $request->user()->cart;

        if (!$cart) {
            return $this->errorApiTrait("no cart", null, 404);
        }
        if ($cart->items->isEmpty()) {
            return $this->errorApiTrait("no cart items", null, 404);
        }

        $address = Address::where('id', $data['address_id'])->where('user_id', $request->user()->id)->first();
        if (!$address) {
            return $this->errorApiTrait("invalid credintials", null, 404);
        }

        return DB::transaction(function () use ($request, $data, $cart) {
            $subTotal = 0;

            foreach ($cart->items as $item) {
                if (!$item->product) {
                    return $this->errorApiTrait("product not found", null, 404);
                }
                $price = $item->product->price;

                $subTotal += $price * $item->quantity;
            }
            $total = $subTotal;
            $tax = $total * 10 / 100;

            $total += $tax;
            $coupon = null;
            $coupon = Coupon::where('id', $data['coupon_id'])->first();

            if ($coupon) {
                $total -= $coupon->discount_value;
            }
            $delivery_fee = 0;
            if ($data['fulfillment_type'] === 'delivery') {
                $delivery_fee = 50;
                $total += $delivery_fee;
            }

            if ($data['schedule_delivery'] === 'deliver_later') {
                $total += 20;
            }
            if ($data['delivery_speed'] === 'priority') {
                $total += 20;
            }


            $order = Order::create(
                [
                    'user_id' => $request->user()->id,
                    'address_id' => $data['address_id'],
                    'coupon_id' => $data['coupon_id'] ?? null,
                    'subtotal' => $subTotal,
                    'tax' => $tax,
                    'delivery_fee' => $delivery_fee ?? null,
                    'total' => $total,
                    'status' => 'pending',
                    'fulfillment_type' => $data['fulfillment_type'] ?? null,
                    'schedule_delivery' => $data['schedule_delivery'] ?? null,
                    'delivery_speed' => $data['delivery_speed'] ?? null

                ]
            );






            foreach ($cart->items as $cartItem) {
                $order->items()->create([
                    'order_id' => $order->id,
                    'product_id' =>  $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $cartItem->product->price
                ]);
            }





            $cart->items()->delete();

            return $this->successApiTrait('checkout made successfully', new OrderResource($order));
        });
    }
}
