<?php

namespace Modules\Marketplace\Helpers;

use App\Utilities\Money;
use Modules\Marketplace\Http\Traits\OrderTrait;

class Cart
{
    use OrderTrait;

protected $user;

public function __construct($user)
{
    $this->user = $user;
}

public function cart() {
    $this->user->load(['cart', 'cart.inventoryAllCompanies']);
    return $this->user->cart;
}

public function add(array $products)
{
    return $this->user->cart()->syncWithoutDetaching(
        $this->getStorePayload($products)
    );
}

public function update($productId, $quantity) {
    return $this->itemExists($productId) && $this->user->cart()->updateExistingPivot($productId, [
        'quantity' => $quantity,
    ]);
}

public function delete($productId) {
    return $this->itemExists($productId) && $this->user->cart()->detach($productId);
}

public function empty() {
    return $this->user->cart()->detach();
}

public function isEmpty() {
    return $this->user->cart->sum('pivot.quantity') === 0;
}

public function subtotal() {
    $subtotal = $this->user->cart->sum(function($product) {
        return $product->price * $product->pivot->quantity;
    });






    return $subtotal;
}

private function getStorePayload($products)
{
    return collect($products)->keyBy('id')->map(function ($product) {
        return [
            'quantity' => $product['quantity'] + $this->getCurrentQuantity($product['id']),
        ];
    })
    ->toArray();
}

public function getCurrentQuantity($productId)
{
    if ($product = $this->user->cart->where('id', $productId)->first()) {
        return $product->pivot->quantity;
    }
    return 0;
}

public function itemExists($productId) {
    return $product = $this->user->cart()
        ->where('item_id', $productId)
        ->firstOrFail();
}

public function total()
{
    $subtotal = filter_var($this->subtotal(), FILTER_SANITIZE_NUMBER_INT);
    $shipping = 0;
    $total = (int) $subtotal + $shipping;

    return $total + $this->tax();
}

    public function tax()
    {
        $taxes = $this->user->cart->sum(function ($product) {
           $tax = 0;
            foreach($product->mtaxesData as $single){
                $tax+=(int)((($product->price*$single->rate)/100) * $product->pivot->quantity);
            }
                return $tax;
        });
        return $taxes;
    }

    public function EmptyCartBasedOnMinOrderPrice(){
      $items=$this->getItemsIdForVendorsThatWillBeDeleteFromCart();
      foreach ($items as $single){
          $this->delete($single['item_id']);
      }
    }

    public function checkBundle($productId) {
        return $product = \Modules\Marketplace\Models\Cart::where('item_id',$productId)
            ->where('user_id',$this->user->id)
            ->where('item_id',$productId)
            ->where('bundle_id','!=',null)
            ->first();
    }
    public function deleteAllItemRelatedToBundle($bundle_id)
    {
        return $product = \Modules\Marketplace\Models\Cart::
        where('user_id', $this->user->id)
            ->where('bundle_id', $bundle_id)
            ->delete();
    }
}
