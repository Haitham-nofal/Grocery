<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Models\Address;
use App\Models\Coupon;
use App\Models\Order;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    use ApiResponse ;


    public function store(StoreCheckoutRequest $request)
    {
        $data = $request->validated();
        $cart = $request->user()->cart;

        if (!$cart) {
            return $this->error("no cart", 404);
        }
        if ($cart->items->isEmpty()) {
            return $this->error("no cart items", 404);
        }

        $address = Address::where('id', $data['address_id'])->where('user_id', $request->user()->id)->first();
        if (!$address) {
            return $this->error("invalid credintials", 404);
        }

        return DB::transaction(function () use ($request, $data, $cart) {
            $subTotal = 0;
            $discount = 0;
            $delivery_fee = 0;
            $scheduled_delivery_fee = 0;
            $priority_delivery_fee = 0;

            foreach ($cart->items as $item) {
                if (!$item->product) {
                    return $this->error("product not found", 404);
                }
                $price = $item->product->price;

                $subTotal += $price * $item->quantity;
            }
            $total = $subTotal;
            $tax = $total * config('checkout.tax_rate') / 100;

            $total += $tax;
            $coupon = null;

            if (!empty($data['coupon_id'])) {
                $coupon = Coupon::find($data['coupon_id']);

                if (!$coupon) {
                    return $this->error('invalid coupon', 422);
                }

                if ($coupon->expires_at && $coupon->expires_at->isPast()) {
                    return $this->error('coupon expired', 422);
                }

                
                            
                                if($coupon->discount_type === 'percentage'){
                                    $discount = ($total * $coupon->discount_value) / 100 ;
                                }else{
                                    $discount = $coupon->discount_value;
                                }
                                $discount = min($discount,$total);
                            $total -= $discount;
                        
            }


            
            

           

           

            if ($data['fulfillment_type'] === 'delivery') {
                $delivery_fee = config('checkout.delivery_fee');
                $total += $delivery_fee ;
            }

            if ($data['schedule_delivery'] === 'deliver_later') {
                $scheduled_delivery_fee = config('checkout.scheduled_delivery_fee');
                $total += $scheduled_delivery_fee;
            }
            if ($data['delivery_speed'] === 'priority') {
                $priority_delivery_fee = config('checkout.priority_delivery_fee');
                $total += $priority_delivery_fee;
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

            return $this->success(new OrderResource($order),'checkout made successfully' );
        });
    }
}
