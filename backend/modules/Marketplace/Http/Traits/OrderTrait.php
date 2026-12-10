<?php
namespace Modules\Marketplace\Http\Traits;

use App\Models\Common\Contact;
use App\Models\Common\Item;
use App\Models\Setting\Category;
use App\Models\Setting\Setting;
use Modules\Inventory\Models\Item as InventoryItem;
use Modules\Inventory\Models\Warehouse;

trait OrderTrait {
    public function getVendorsIds(){//get all items vendor id with distinct
        $vendorIDs=[];
        $items = user()->cart->map(function ($product) {
            return [
                'item_id'           => $product->item_id,
                'company_id'        => $product->company_id,
            ];
        });

        foreach ($items as $single){
            $check_minimum=$this->checkIfCartTotalEqualMinimumOrderPrice($single['company_id']);
            $item=Item::withoutGlobalScope('App\Scopes\Company')->find($single['item_id']);
            if (!in_array($item->company_id,$vendorIDs,true) && $check_minimum==false){
                array_push($vendorIDs,$item->company_id);
            }
        }

        return $vendorIDs;
    }//end getVendorsIds

    public function checkIfCartTotalEqualMinimumOrderPrice($id){
        $total=0;
        $items = user()->cart->map(function ($product) {
            $quantity = $product->pivot->quantity;
            $total = $product->price * $quantity;
            return [
                'item_id'           => $product->item_id,
                'company_id'        => $product->company_id,
                'total'             => $total,
            ];
        });
        foreach ($items as $key=>$single){
           if ($single['company_id']==$id){
               $total+=$single['total'];
           }
        }


        //get company total
        $settings=Setting::withoutGlobalScope('App\Scopes\Company')->where('company_id',$id)->where('key','company.minimum_order_amount')->first();

        if ($settings){
            if ($settings->value==null){
                return false;
            }else if($total < $settings['value']){
                return true;
            }else{
                return false;
            }
        }else{
            return  false;
        }
    }

    public function getItemsIdForVendorsThatWillBeDeleteFromCart(){
        $vendor_ids=$this->getVendorsIds();
        $items = user()->cart->map(function ($product) {
            $quantity = $product->pivot->quantity;
            $total = $product->price * $quantity;
            return [
                'item_id'           => $product->item_id,
                'company_id'        => $product->company_id,
            ];
        });
        foreach ($vendor_ids as $id){
            foreach ($items as $key=>$single){
                if ($single['company_id']!=$id){
                    unset($items[$key]);
                }
            }
        }
        return $items;
    }

    public function getItems($id,$order_address_id){
        if(count(user()->cart)==0){
            abort(404,'User Cart Is Empty');
        }else{
            $items = user()->cart->map(function ($product) use ($order_address_id) {
                $quantity = $product->pivot->quantity;
                $total = $product->price * $quantity;
                $address_id = $product->pivot->address_id;
                return [
                    'item_id'           => $product->item_id,
                    'name'              => $product->name,
                    'company_id'        => $product->company_id,
                    'description'       => $product->description,
                    'quantity'          => $quantity,
                    'price'             => $product->price,
                    'total'             => $total,
                    'discount_type'     => null,
                    'discount_amount'   => 0,
                    'discount'          => 0,
                    'grand_total'       => $total,
                    'address_id'        => $address_id ?? $order_address_id,
                ];
            });
            foreach ($items as $key=>$single){
                if ($single['company_id']!=$id){
                    unset($items[$key]);
                }
            }
            return $items;
        }
    }

    public function createContact($vendor_id){//create contact(from current company) with type customer for each vendor
        $contact= Contact::withoutGlobalScope('App\Scopes\Company')->updateOrCreate([
            'type'          => 'customer',
            'name'          =>  company()->name ?? null,
            'email'         =>  company()->email ?? null,
            'currency_code' => 'SAR',
            'company_id'    => $vendor_id,
            'enabled'       =>  1,
        ]);
        return $contact;
    }//end create contact

    public function createOrIncrementItemQuantity($items){
        $new_order_items=[];
        foreach ($items as $item){

            if ($this->checkItemExists($item['item_id'])==null){//check if the item exists if not create else update $quantity
                $new_item=$this->itemReplicate($item['item_id'],$item['quantity']);
            }else{
                $new_item=Item::find($this->checkItemExists($item['item_id']));
            }


            $item_d=[
                'item_id'           => $new_item->id,
                'name'              => $new_item->name,
                'company_id'        => company_id(),
                'description'       => $new_item->description,
                'quantity'          => $item['quantity'],
                'price'             => $item['price'],
                'total'             => $item['total'],
                'discount_type'     => null,
                'discount_amount'   => 0,
                'discount'          => 0,
                'grand_total'       => $item['total'],
            ];
            array_push($new_order_items,$item_d);
        }

        return $new_order_items;
    }



    public function checkItemExists($id){
        $current_item=Item::withoutGlobalScope('App\Scopes\Company')->find($id);
        $check=Item::name($current_item->name)->where('company_id',company_id())->first();
        if ($check){
            return $check->id;
        }else{
            return false;
        }
    }



    public function itemReplicate($id,$quantity){
        //create  item
        $current_item=Item::withoutGlobalScope('App\Scopes\Company')->find($id);
        $new_item=$current_item->replicate();
        $new_item->company_id=company_id();
        $new_item->category_id=Category::item()->first()->id;
        $new_item->marketplace_category_id=null;
        $new_item->save();//end create new item

        //create inventory item
        $inventory_item=InventoryItem::withoutGlobalScope('App\Scopes\Company')->where('item_id',$id)->where('company_id',$current_item->company_id)->first();
        $inventory_item_new=$inventory_item->replicate();
        $inventory_item_new->company_id=company_id();
        $inventory_item_new->item_id=$new_item->id;
        $inventory_item_new->opening_stock=0;
        $inventory_item_new->opening_stock_value=0;
        $inventory_item_new->reorder_level=1;
        $inventory_item_new->warehouse_id= $inventory_item->warehouse_id ?? optional(Warehouse::where('company_id',$current_item->company_id)->first())->id;
        $inventory_item_new->default_warehouse=1;
        $inventory_item_new->save();//end inventory item create

        return $new_item;
    }




}
