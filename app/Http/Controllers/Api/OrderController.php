<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Traits\ApiJsonTrait;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    use ApiJsonTrait;
    public function index(Request $request){
            $orders = $request->user()
    ->orders()
    ->with([
        'items:id,order_id,product_id,quantity',
        'items.product:id,name,price',
    ])
    ->latest()
    ->get();
        
        

        return $this->successApiTrait('orders indexed successfully',$orders);
        
    }
    public function show(Request $request, Order $order){
            if($request->user()->id !== $order->user_id){
                return $this->errorApiTrait('failed to show order',null,403);
            }
        return $this->successApiTrait('order showed successfully',$order->load(   'items:id,order_id,product_id,quantity',
        'items.product:id,name,price'));
    }
}
