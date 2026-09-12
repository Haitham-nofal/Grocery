<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    use ApiResponse;

    public function show(Request $request)
    {
        $cart = Cart::with('items.product')->where('user_id', $request->user()->id)->first();
        if (!$cart) {
            return $this->error("no cart for the user", 404);
        };

        return $this->success( $cart,'cart showed successfully');
    }

    

    public function store(StoreCartRequest $request)
    {
        $data = $request->validated();

        $cart = $request->user()->cart;


        return  DB::transaction(function () use ($request, $cart, $data) {
            if (!$cart) {
                $cart = Cart::create(['user_id' => $request->user()->id]);
            }
            foreach ($cart->items as $item) {
                if ($item->product_id == $data['product_id']) {
                    $item->quantity += $data['quantity'];
                    $item->save();
                    return $this->success($item,'item increamented successfully',  200);
                
                }
            }

            $item = $cart->items()->create($data);
            return $this->success($item,'item stored successfully',  200);
            

        });
    }

    public function update(UpdateCartRequest $request, CartItem $item)
    {
        $data = $request->validated();
        $cart = $request->user()->cart;
        
        
        if (!$cart || $item->cart_id != $cart->id) {

            return $this->error("no cart for the user", 404);
        }

        $item->update(['quantity' => $data['quantity']]);
        return $this->success($item,'item updated successfully' );
    }
    public function destroy(Request $request, CartItem $item)
    {
        $cart = $request->user()->cart;
        if (!$cart) {
            return $this->error("no cart for the user", 404);
        }
        if ($item->cart_id != $cart->id) {
            return $this->error("cannot delete", 404);
        }
        $item->delete();
        return $this->success('item deleted successfully', 200);
    }

    public function clear(Request $request)
    {
        $cart = $request->user()->cart;
        if (!$cart) {
            return $this->error("no cart for the user", 404);
        };

        $cart->items()->delete();
        return $this->success('cart cleared successfully');
    }
}




/*****
 app/Console/Commands/SendDailySalesReport.php
 app/Events/ProductAddedToFavorite.php
 app/Http/Requests/Address/StoreAddressRequest.php
 app/Http/Resources/CouponResource.php
 app/Jobs/SendFavoriteProductEmail.php
 app/Listeners/QueueFavoriteProductEmail.php
 app/Mail/DailySalesReportMail.php
 app/Mail/FavoriteProductMail.php
 app/Models/Address.php
 app/Http/Controllers/Api/AddressController.php
 app/Http/Controllers/Api/CouponController.php
 app/Http/Controllers/Api/SettingController.php  
 app/Http/Controllers/Api/SettingController.php  
 app/Http/Controllers/Api/SmartItemController.php 
 app/Http/Controllers/Api/SmartListController.php
 app/Http/Controllers/CategoryController.php  
 app/Http/Controllers/FavoriteController.php  
 app/Http/Controllers/ProductsController.php

 app/Models/Favorite.php
 app/Models/Product.php
 app/Models/User.php
 app/Services/Report/DailySalesReportService.php
 bootstrap/app.php
 composer.lock
 config/mail.php
 database/migrations/2026_09_09_173347_create_favorites_table.php
 package-lock.json
 */