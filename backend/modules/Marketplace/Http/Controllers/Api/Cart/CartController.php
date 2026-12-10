<?php

namespace Modules\Marketplace\Http\Controllers\Api\Cart;

use App\Abstracts\Http\Controller;
use Modules\Marketplace\Helpers\Cart as HelpersCart;
use Modules\Marketplace\Http\Resources\CartItemsResource;
use Modules\Marketplace\Models\Cart;

class CartController extends Controller
{
    public function current()
    {
        $cartItems = Cart::where('user_id', user_id())->with('item')->get();
        return ['sub_total' => (new HelpersCart(user()))->subtotal(), 'items' => CartItemsResource::collection($cartItems)];
    }

}
