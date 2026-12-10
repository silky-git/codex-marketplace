<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Abstracts\Http\Controller;
use Modules\Inventory\Models\Bundle;
use Modules\Marketplace\Helpers\Cart;
use Modules\Marketplace\Http\Requests\CartRequest;
use Modules\Marketplace\Http\Requests\CartUpdateProducts;
use Modules\Marketplace\Http\Resources\Api\V2\CategoryResource;
use Modules\Marketplace\Http\Resources\Items\MarketPlaceItemsResource;
use Modules\Marketplace\Http\Resources\UserCartItemResource;

class CartController extends Controller
{

    public function cart()
    {
        $cart = (new Cart(user()))?->cart();

        return response()->json([
            "success" => true,
            "code" => 200,
            "message" => "success",
            'data' => [
                'item_count'    =>      $cart->count(),
                'items'         =>      UserCartItemResource::collection($cart),
                'subtotal'      =>      $this->sumTotal(),
                'discount'      =>      0,
                'shipping'      =>      $this->getShippingFees(),
                'tax'           =>      $this->tax(),
                'total'         =>      $this->sumTotal(),
            ]
        ]);
    }

    public function addProducts(CartRequest $request)
    {
        $cart = $this->checkProductExistence($request->item_id);
        if ($cart) {
            $this->incremectProductQuantity($request->item_id);
            if ($request->has('address_id')) {
                $this->updateAddressId($request->item_id, $request->address_id);
            }
        } else {
            $cart = \Modules\Marketplace\Models\Cart::updateOrInsert([
                'item_id'   => $request->item_id,
                'user_id'   => user()->id,
            ], ['quantity' => $request->item_quantity, 'address_id' => $request->address_id]);
            return $this->cart();
        }
        return $this->cart();
    }

    public function checkProductExistence($item_id)
    {
        return $cart = \Modules\Marketplace\Models\Cart::where('item_id', $item_id)->where('user_id', user()->id)->first();
    }

    public function incremectProductQuantity($item_id)
    {
        $cart = \Modules\Marketplace\Models\Cart::where('item_id', $item_id)->where('user_id', user()->id)->increment('quantity');
    }

    public function updateAddressId($item_id, $address_id)
    {
        $cart = \Modules\Marketplace\Models\Cart::where('item_id', $item_id)->where('user_id', user()->id)->update(['address_id' => $address_id]);
    }


    public function updateProduct(CartRequest $request)
    {
        $cart = \Modules\Marketplace\Models\Cart::where('item_id', $request->item_id)->update([
            'quantity' => $request->item_quantity,
        ]);
        return $this->cart();
    }
    public function updateProducts(CartUpdateProducts $request)
    {

        // $data=json_decode($request['items'][0],true);
        foreach ($request->items as $single) {
            $cart = \Modules\Marketplace\Models\Cart::where('item_id', $single['item_id'])->update([
                'quantity' => $single['item_quantity'],
            ]);
        };
        return $this->cart();
    }

    public function deleteProduct($id)
    {
        (new Cart(user()))?->delete($id);
        return $this->cart();
    }

    public function emptyCart()
    {
        return (new Cart(user()))?->empty();
    }

    public function sumTotal()
    {
        $cartTotals = user()->cart->map(function ($product) {
            $quantity = $product->pivot->quantity;
            $price = $product->price * $quantity;
            return [
                'item_id' => $product->item_id,
                'billing_price' => $price,
                'quantity' => $quantity,
            ];
        });
        $total = 0;
        foreach ($cartTotals as $tot) {
            $total += $tot['billing_price'];
        }

        return collect([
            'total' => $total,
            'shipping' => $this->getShippingFees(),
        ])->sum();
    }
    public function tax()
    {
        $taxes = user()->cart->sum(function ($product) {
            $tax = 0;
            foreach ($product->mtaxesData as $single) {
                $tax += (int)((($product->price * $single->rate) / 100) * $product->pivot->quantity);
            }
            return $tax;
        });
        return $taxes;
    }
    public function addBundle($id)
    {
        $bundle = Bundle::withoutGlobalScope('App\Scopes\Company')->findOrFail($id);
        $bundle_items = $bundle->items()->allcompanies()->get();
        foreach ($bundle_items as $one) {
            $cart = $this->checkProductExistence($one->id);
            if ($cart) {
                $this->incremectProductQuantity($one->id);
            } else {
                $cart = \Modules\Marketplace\Models\Cart::updateOrInsert([
                    'item_id'   => $one->id,
                    'user_id'   => user()->id,
                    'bundle_id'   => $id,
                ], ['quantity' => 1]);
            }
        }
        return $this->cart();
    }

    public function getShippingFees()
    {

        $cart = user()->cart;

        $itemIds = $cart->pluck('item_id')->unique()->values();

        // Load items once (avoid querying inside loop)
        $items = \App\Models\Common\Item::allCompanies()
            ->whereIn('id', $itemIds)
            ->whereNull('deleted_at')
            ->with('company') // make sure Item has company() relation
            ->get();

        // Unique vendor/company IDs from items
        $companyIds = $items->pluck('company_id')->unique();

        $sumShippingFees = 0;

        foreach ($companyIds as $companyId) {
            $company = $items->firstWhere('company_id', $companyId)?->company;

            $vendorShippingFee = collect($company?->settings ?? [])
                ->firstWhere('key', 'company.shipping_fees')
                ?->value ?? 0;

            $sumShippingFees += (float) $vendorShippingFee;
        }

        return $sumShippingFees;
    }
}
