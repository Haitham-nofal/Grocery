<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use App\Traits\ApiJsonTrait;
use Illuminate\Support\Facades\DB;
class CartController extends Controller
{
    use ApiJsonTrait;
    public function show(Request $request){
        $cart = Cart::with('items.product.price')->where('user_id',$request->user()->id)->first();
        if(!$cart){
            return $this->errorApiTrait("no cart for the user",null,404);
        };

        return $this->successApiTrait('cart showed successfully',$cart);
        
    }
    
    public function store(Request $request , StoreCartRequest $cartRequest){
        $data = $cartRequest->validated();
        $cart = $request->user()->cart;
      

       DB::transaction(function()use($request,$cart,$data){
          if(!$cart){
            $cart = Cart::create(['user_id'=>$request->user()->id]);
        }
         foreach($cart->items as $item){
        if($item->product_id === $data['product_id']){
            $item->quantity += $data['quantity'];
            $item->save();
            return $this->successApiTrait('item increamented successfully',$item,200);
        }

        }

       $item= $cart->items()->create($data);
            return $this->successApiTrait('item stored successfully',$item,200);

       });


       
 
       


    }

    public function update(Request $request,UpdateCartRequest $update,CartItem $item){
        $data = $update->validated();
        $cart= $request->user()->cart;
        if(!$cart || $item->cart_id !== $cart->id){

            return $this->errorApiTrait("no cart for the user",null,404);

        }

        $item->update(['quantity'=>$data['quantity']]);
        return $this->successApiTrait('item updated successfully',$item);
        

    }
    public function destroy(Request $request,CartItem $item){
        $cart = $request->user()->cart;
        if(!$cart){
            return $this->errorApiTrait("no cart for the user",null,404);
            
        }
        if($item->cart_id !== $cart->id){
            return $this->errorApiTrait("cannot delete",null,404);

        }
        $item->delete();
        return $this->successApiTrait('item deleted successfully',null,200);

        


    }

    public function clear(Request $request){
        $cart = $request->user()->cart;
        if(!$cart){
            return $this->errorApiTrait("no cart for the user",null,404);
        };

        $cart->items->delete();
       return $this->successApiTrait('cart cleared successfully',null);
    }
}
