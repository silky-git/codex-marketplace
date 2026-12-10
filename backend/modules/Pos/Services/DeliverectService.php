<?php

namespace Modules\Pos\Services;

use App\Models\Common\Item;
use App\Traits\Modules;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Models\Bundle;
use Modules\Inventory\Models\BundleItem;
use Modules\Inventory\Models\ItemModifier;
use Modules\Inventory\Models\Modifier;
use Modules\Inventory\Models\ModifierGroup;
use Modules\Pos\Models\Deliverect;
use Modules\Pos\Models\Order as Document;

class DeliverectService
{
  /**
   * Insert products to deliverect.
   * @param $companyID
   */
  public function insertProductsToDeliverect($companyID)
  {
    try {

      $accessToken = $this->getAccessToken($companyID)['access_token'];
      $credentials = Deliverect::where('company_id', $companyID)->first();
      $client = new \GuzzleHttp\Client();
      $endpoint = 'https://api.staging.deliverect.com/productAndCategories';
      $headers = [
        'accept' => 'application/json',
        'content-Type' => 'application/json',
        'Authorization' => 'Bearer ' . $accessToken,
      ];

      $body = [
        "accountId" => $credentials->account_id,
        "locationId" => $credentials->location_id,
        "products" => $this->formatPosProductsForDeliverect($companyID),

      ];
      $client->request('POST', $endpoint, [
        'headers' => $headers,
        'body' => json_encode($body),
      ]);
    } catch (\Exception $e) {
      throw $e;
    }
  }

  /**
   * Obtain the access token from deliverect.
   * @param $companyID
   */
  public function getAccessToken($companyID)
  {
    try {
      $client = new \GuzzleHttp\Client();
      $endpoint = "https://api.staging.deliverect.com/oauth/token";
      $credentials = Deliverect::where('company_id', $companyID)->first();
      $bodyParams = [
        'audience' => 'https://api.staging.deliverect.com',
        'grant_type' => 'token',
        'client_id' => $credentials->client_id,
        'client_secret' => $credentials->client_secret,
      ];

      $response = $client->request('POST', $endpoint, [
        'headers' => [
          'accept' => 'application/json',
          'content-Type' => 'application/json',
        ],
        'body' => json_encode($bodyParams),
      ]);
      return json_decode($response->getBody(), true);
    } catch (\Exception $e) {
      throw $e;
    }
  }

  /**
   * format pos products to sync it for deliverect.
   * @param $companyID
   */
  public function formatPosProductsForDeliverect($companyID)
  {
    try {
      $items = Item::where('company_id', $companyID)->select('id', 'name', 'description', 'sku', 'sale_price', 'category_id')->get();
      $modifires = Modifier::where('company_id', $companyID)->select('id', 'name', 'price')->get();
      $modifierGroups = ModifierGroup::where('company_id', $companyID)->with('modifiers')->get();
      $bundles = Bundle::where('company_id', $companyID)->get();
      $products = [];
      $company = company($companyID);
      $company->makeCurrent();
      foreach ($modifires as $modifire) {
        $products[] = [
          'productType' => 2,
          'plu' => "m-" . "$modifire->id",
          'price' => intval($modifire->sale_price_with_tax * 100),
          'name' => $modifire->name,
        ];
      }
      foreach ($modifierGroups as $modifierGroup) {
        $products[] = [
          'productType' => 3,
          'plu' => "mg-" . "$modifierGroup->id",
          'name' => $modifierGroup->name,
          'subProducts' =>
          $modifierGroup->modifiers->pluck('modifier_id')
            ->map(function ($item) {
              return 'm-' . $item;
            }),
          'min' => $modifierGroup->min,
          'max' => $modifierGroup->max,
        ];
      }
      foreach ($items as $item) {
        $itemModifierGroups = ItemModifier::where('company_id', $companyID)->where('item_id', $item->id)
          ->pluck('modifier_group_id')
          ->unique()
          ->map(function ($item) {
            return 'mg-' . $item;
          });

        $products[] = [
          'productType' => 1,
          'plu' => "$item->id",
          'price' => intval($item->sale_price_with_tax * 100),
          'name' => $item->name,
          'description' => $item->description,
          'imageUrl' => $item->img,
          'deliveryTax' => intval($item->tax_percentage * 1000),
          'takeawayTax' => intval($item->tax_percentage * 1000),
          'eatInTax' => intval($item->tax_percentage * 1000),
          'subProducts' => $itemModifierGroups,
        ];
      }
      foreach ($bundles as $bundle) {
        $bundleItems = BundleItem::where('bundle_id', $bundle->id)->pluck('item_id');
        $products[] = [
          'productType' => 4,
          'plu' => "b-" . "$bundle->id",
          'price' => intval($bundle->price * 100),
          'name' => $bundle->name,
          'subProducts' => $bundleItems,
        ];
      }
      $company->forgetCurrent();
      return $products;
    } catch (\Exception $e) {
      throw $e;
    }
  }

  public function registerPos($companyID)
  {
    try {
      $request = request()->all();
      $decryptedCompanyID = decrypt($companyID);
      $alias = 'pos.general';
      $fields = ['deliverect_account_id' => $request['accountId'], 'deliverect_location_id' => $request['locationId'], 'deliverect_external_location_id' => $request['externalLocationId']];
      foreach ($fields as $key => $value) {
        setting()->set($alias . '.' . $key, $value);
      }
      setting()->save();
      $deliverect = Deliverect::where('company_id', $decryptedCompanyID)->updateOrCreate(
        ['company_id' => $decryptedCompanyID],
        [
          'account_id' => $request['accountId'],
          'location_id' => $request['locationId'],
          'external_location_id' => $request['externalLocationId'],
          'company_id' => $decryptedCompanyID,
        ]
      );
      if ($deliverect) {
        return response()->json([
          'syncProductsURL' => route('deliverect-sync-products', ['ENCRYPTED_TENANT_ID' => $companyID]),
          'ordersWebhookURL' => route('deliverect-order', ['ENCRYPTED_TENANT_ID' => $companyID]),
        ]);
      }
    } catch (\Exception $e) {
      throw $e;
    }
  }

  /**
   * Map Delieverect Order Types Using Hash Table
   * @param int orderTypeID 
   * @return string orderType
   */
  function mapDeliverectOrderTypes($orderTypeID)
  {
    try {
      $orderTypesMap = [
        '1' => 'Pickup',
        '2' => 'Delivery',
        '3' => 'Eat in',
      ];
      return $orderTypesMap[$orderTypeID];
    } catch (\Exception $e) {
      throw $e;
    }
  }

  /**
   * Format Delieverct Delivery Address 
   * @param array $addressArray
   * @return string $deliveryAddress
   */
  function formatDeliveryAddress($addressArray)
  {
    try {
      $addressComponents = [];

      if (!empty($addressArray['street'])) {
        $addressComponents[] = $addressArray['street'];
      }

      if (!empty($addressArray['area'])) {
        $addressComponents[] = $addressArray['area'];
      }

      if (!empty($addressArray['city'])) {
        $addressComponents[] = $addressArray['city'];
      }

      if (!empty($addressArray['country'])) {
        $addressComponents[] = $addressArray['country'];
      }

      if (!empty($addressArray['postalCode'])) {
        $addressComponents[] = $addressArray['postalCode'];
      }

      if (!empty($addressArray['extraAddressInfo'])) {
        $addressComponents[] = $addressArray['extraAddressInfo'];
      }

      $deliveryAddress = implode(', ', $addressComponents);

      return $deliveryAddress;
    } catch (\Exception $e) {
      throw $e;
    }
  }

  /**
   * Update Delieverct Order Status
   * @param object $order
   */
  function updateDelieverctOrderStatus($order)
  {
    try {
      $this->validateOrderForDeliverect($order);
      $accessToken = $this->getAccessToken($order->company_id)['access_token'];
      info($accessToken);
      $client = new \GuzzleHttp\Client();
      $endpoint = 'https://api.staging.deliverect.com/orderStatus/' . $order->key_value_options['deliverect_order_id'];
      $headers = [
        'accept' => 'application/json',
        'content-Type' => 'application/json',
        'Authorization' => 'Bearer ' . $accessToken,
      ];

      $body = [
        "orderId" => $order->key_value_options['deliverect_order_id'],
        "status" => $this->mapOrderStatusForDeliverect($order->key_value_options['preperation_status']),
        "receiptId" => $order->document_number,
      ];
      $res = $client->request('POST', $endpoint, [
        'headers' => $headers,
        'body' => json_encode($body),
      ]);
    } catch (\Exception $e) {
      flash($e->getMessage())->error()->important();
    }
  }

  /**
   * Map Order Status For Deliverect (convert status name to deliverect status id)
   * @param string statusName 
   * @return int deliverectStatusID
   */
  function mapOrderStatusForDeliverect($statusName)
  {
    try {
      $statusMap = [
        'accepted' => 20,
        'finalized' => 90,
        'new' => 10,
        'cancelled' => 110,
      ];
      return $statusMap[$statusName];
    } catch (\Exception $e) {
      throw $e;
    }
  }

  /**
   * Validate That The Order Contains the required options before sending the update status request to Delieverct
   * @param object $order
   * @return void if the order is valid - OtherWise throw exception
   */
  function validateOrderForDeliverect($order)
  {
    try {
      if (
        !isset($order->key_value_options) ||
        !isset($order->key_value_options['deliverect_order_id']) ||
        !isset($order->key_value_options['preperation_status'])
      ) {
        throw new \Exception(trans('general.OrderOptionsDontMatchDelieverct'));
      }
    } catch (\Exception $e) {
      throw $e;
    }
  }

  /**
   * Get modifiers IDS from the request sent from delieverct
   * @param array $item that contain subItems
   * @return array $modifiersIDS
   */
  function formatModifiersIdsForCreateOrder($item)
  {
    try {
      $modifiersIDs = [];
      if (isset($item['subItems']) && count($item['subItems']) > 0) {
        foreach ($item['subItems'] as $subItem) {
          if (strpos($subItem['plu'], 'm-') !== false) {
            $modID = str_replace('m-', '', $subItem['plu']);
            $modifier = Modifier::where('id', $modID)->first();
            if (!$modifier) {
              return response()->json(array(
                'order_status'      =>  120,
                'message_code'   =>  'Unkown PLU',
                'message' => 'the modifier (' . $subItem['name'] . ') is not exist in the pos',
              ), 404);
            }
            $modifierPrice = $subItem['price'] / 100; // price is including taxes
            $taxIds =  [];
            $modifiersIDs[] = [
              'id' => $modID,
              'name' => $subItem['name'],
              'price' => $modifierPrice,
              'quantity' => $item['quantity'],
              'tax_ids' => $taxIds,
              'type' => $modifier->type,
            ];
          }
        }
      }
      return $modifiersIDs;
    } catch (\Exception $e) {
      throw $e;
    }
  }


  /**
   * Map Delieverect Channels Using Hash Table
   * @param int channelID
   * @return string Channel
   */
  function mapDeliverectChannels($channelID)
  {
    try {
      $channelsMap = '
            [
                {
                  "name": "BEYOND_KITCHEN",
                  "channelId": 10184
                },
                {
                  "name": "PEDIRECT",
                  "channelId": 10233
                },
                {
                  "name": "ORDERING",
                  "channelId": 10187
                },
                {
                  "name": "QUIQU",
                  "channelId": 10072
                },
                {
                  "name": "ARCH2ORDER",
                  "channelId": 10006
                },
                {
                  "name": "WABI",
                  "channelId": 52
                },
                {
                  "name": "UPMENU",
                  "channelId": 10014
                },
                {
                  "name": "ZOMATO",
                  "channelId": 14
                },
                {
                  "name": "TO_YOU",
                  "channelId": 46
                },
                {
                  "name": "ORDABLE",
                  "channelId": 10088
                },
                {
                  "name": "ORDERTABLE",
                  "channelId": 10241
                },
                {
                  "name": "PIKAPOINT",
                  "channelId": 10213
                },
                {
                  "name": "CURBSIDENINJA",
                  "channelId": 10044
                },
                {
                  "name": "CURBFOOD_APP",
                  "channelId": 10045
                },
                {
                  "name": "ORDERUP",
                  "channelId": 10215
                },
                {
                  "name": "QLUB",
                  "channelId": 10256
                },
                {
                  "name": "EMBARGO",
                  "channelId": 10225
                },
                {
                  "name": "SERVEDUP",
                  "channelId": 10106
                },
                {
                  "name": "LESLIE",
                  "channelId": 10122
                },
                {
                  "name": "DELIVERECT",
                  "channelId": 1
                },
                {
                  "name": "UBER_EATS",
                  "channelId": 7
                },
                {
                  "name": "WHATSAPP",
                  "channelId": 10239
                },
                {
                  "name": "LOKE",
                  "channelId": 10094
                },
                {
                  "name": "TABLEVIBE",
                  "channelId": 10154
                },
                {
                  "name": "MOCK_CHANNEL",
                  "channelId": 141
                },
                {
                  "name": "SMOOTHR",
                  "channelId": 10064
                },
                {
                  "name": "CHATMYORDER",
                  "channelId": 10260
                },
                {
                  "name": "LUGMETY",
                  "channelId": 43
                },
                {
                  "name": "DELIVERY_HERO",
                  "channelId": 4
                },
                {
                  "name": "DELIVEROO",
                  "channelId": 2
                },
                {
                  "name": "PREPITAPP",
                  "channelId": 10188
                },
                {
                  "name": "ORDEO",
                  "channelId": 10013
                },
                {
                  "name": "RINGNBRING",
                  "channelId": 10104
                },
                {
                  "name": "SHAWERMER",
                  "channelId": 10151
                },
                {
                  "name": "FUTUREORDERING",
                  "channelId": 10244
                },
                {
                  "name": "STOREKIT",
                  "channelId": 10010
                },
                {
                  "name": "SELF_SERVE",
                  "channelId": 10180
                },
                {
                  "name": "GETCARI",
                  "channelId": 10251
                },
                {
                  "name": "GOPUFF",
                  "channelId": 10196
                },
                {
                  "name": "COMMUNITYCOMM",
                  "channelId": 10226
                },
                {
                  "name": "DELETETESTNOPARTNERLOGO",
                  "channelId": 10210
                },
                {
                  "name": "PEPPERHQ",
                  "channelId": 10090
                },
                {
                  "name": "QROMO",
                  "channelId": 10130
                },
                {
                  "name": "CHECK",
                  "channelId": 10178
                },
                {
                  "name": "SHGARDICHANNEL",
                  "channelId": 10242
                },
                {
                  "name": "PECOLLECTION",
                  "channelId": 10252
                },
                {
                  "name": "PWBMENU",
                  "channelId": 10262
                },
                {
                  "name": "EAT_IN_TIME",
                  "channelId": 10065
                },
                {
                  "name": "YOYO_WALLET",
                  "channelId": 10092
                },
                {
                  "name": "STICKY_CONNECTIONS",
                  "channelId": 10174
                },
                {
                  "name": "HUNGRRR",
                  "channelId": 10007
                },
                {
                  "name": "CATCH1",
                  "channelId": 10246
                },
                {
                  "name": "TRATTI_UNICI",
                  "channelId": 10110
                },
                {
                  "name": "FOODLUS",
                  "channelId": 10166
                },
                {
                  "name": "WATSON",
                  "channelId": 10099
                },
                {
                  "name": "GENERIC_CHANNEL_NESTED",
                  "channelId": 10057
                },
                {
                  "name": "HUNGRY_DK",
                  "channelId": 28
                },
                {
                  "name": "TAKEAWAY_LITE",
                  "channelId": 48
                },
                {
                  "name": "AI_MENU",
                  "channelId": 10173
                },
                {
                  "name": "FOREVERMORE",
                  "channelId": 10236
                },
                {
                  "name": "_5LOYALTY",
                  "channelId": 10018
                },
                {
                  "name": "GRAB",
                  "channelId": 19
                },
                {
                  "name": "MOJAA",
                  "channelId": 10203
                },
                {
                  "name": "MRNOOW",
                  "channelId": 10004
                },
                {
                  "name": "SERVY",
                  "channelId": 10040
                },
                {
                  "name": "MY_DIGI_MENU",
                  "channelId": 10143
                },
                {
                  "name": "DELIVEROO_V2",
                  "channelId": 50
                },
                {
                  "name": "SMOOTHCOMMERCE",
                  "channelId": 10195
                },
                {
                  "name": "BLINKCO",
                  "channelId": 10206
                },
                {
                  "name": "GREENSTREAT",
                  "channelId": 10115
                },
                {
                  "name": "MENUU",
                  "channelId": 10029
                },
                {
                  "name": "CHANNEL",
                  "channelId": 10146
                },
                {
                  "name": "INNOVORDER",
                  "channelId": 33
                },
                {
                  "name": "JUSTO",
                  "channelId": 36
                },
                {
                  "name": "PAYO",
                  "channelId": 10128
                },
                {
                  "name": "TABESTO",
                  "channelId": 10165
                },
                {
                  "name": "MRSOOL",
                  "channelId": 10245
                },
                {
                  "name": "SANA_SANA",
                  "channelId": 10139
                },
                {
                  "name": "ANALOG_APP",
                  "channelId": 10039
                },
                {
                  "name": "FANTUAN",
                  "channelId": 10152
                },
                {
                  "name": "TAKEAWAY_V2",
                  "channelId": 45
                },
                {
                  "name": "DESPAANSEMOEDER",
                  "channelId": 10201
                },
                {
                  "name": "DELIVERBEE",
                  "channelId": 10135
                },
                {
                  "name": "SELISE",
                  "channelId": 10230
                },
                {
                  "name": "CHEERFY",
                  "channelId": 10021
                },
                {
                  "name": "FOODCOLLECT",
                  "channelId": 10205
                },
                {
                  "name": "IZIFOOD",
                  "channelId": 10043
                },
                {
                  "name": "VITAMOJO",
                  "channelId": 10011
                },
                {
                  "name": "EASI",
                  "channelId": 47
                },
                {
                  "name": "OBYPAY",
                  "channelId": 10108
                },
                {
                  "name": "TALABAT",
                  "channelId": 20
                },
                {
                  "name": "MENULOG",
                  "channelId": 26
                },
                {
                  "name": "MY_MENU",
                  "channelId": 10111
                },
                {
                  "name": "LIVE_PEPPER",
                  "channelId": 10102
                },
                {
                  "name": "SEAMLESS",
                  "channelId": 100
                },
                {
                  "name": "DOOD",
                  "channelId": 10050
                },
                {
                  "name": "FOODORA",
                  "channelId": 3
                },
                {
                  "name": "XMENU",
                  "channelId": 10199
                },
                {
                  "name": "EATAMIGO",
                  "channelId": 10229
                },
                {
                  "name": "EMPAY",
                  "channelId": 10113
                },
                {
                  "name": "JUST_EAT_TAKEAWAY_COM",
                  "channelId": 27
                },
                {
                  "name": "POSTMATES",
                  "channelId": 18
                },
                {
                  "name": "VTHRU",
                  "channelId": 10177
                },
                {
                  "name": "TAKER",
                  "channelId": 51
                },
                {
                  "name": "FOODKARMA",
                  "channelId": 10259
                },
                {
                  "name": "ORDERB4",
                  "channelId": 10089
                },
                {
                  "name": "DAME_JIDLO",
                  "channelId": 41
                },
                {
                  "name": "INSTASHOP",
                  "channelId": 10214
                },
                {
                  "name": "SKEAT",
                  "channelId": 10015
                },
                {
                  "name": "HEY_YOU",
                  "channelId": 10062
                },
                {
                  "name": "DELIVERECT_OO",
                  "channelId": 32
                },
                {
                  "name": "CRUNCH",
                  "channelId": 10172
                },
                {
                  "name": "MOBILEMENU",
                  "channelId": 10042
                },
                {
                  "name": "FOOD_PANDA",
                  "channelId": 5
                },
                {
                  "name": "SOCIAVORE",
                  "channelId": 10063
                },
                {
                  "name": "ROOM_SERVICE",
                  "channelId": 10103
                },
                {
                  "name": "APP4_DEVELOPMENTS",
                  "channelId": 10127
                },
                {
                  "name": "WHATSAPP_OO_ADD_ON",
                  "channelId": 10190
                },
                {
                  "name": "UBER_POSTMATES",
                  "channelId": 35
                },
                {
                  "name": "IFOOD",
                  "channelId": 39
                },
                {
                  "name": "CAREEM",
                  "channelId": 34
                },
                {
                  "name": "KARMA",
                  "channelId": 10002
                },
                {
                  "name": "POCKET_MENU",
                  "channelId": 10080
                },
                {
                  "name": "ZYDA",
                  "channelId": 10163
                },
                {
                  "name": "GLOVO",
                  "channelId": 6
                },
                {
                  "name": "DELIVER_EASY",
                  "channelId": 10148
                },
                {
                  "name": "JAHEZ",
                  "channelId": 24
                },
                {
                  "name": "DIGINNCHANNEL",
                  "channelId": 10261
                },
                {
                  "name": "CLICK_AND_COLLECT",
                  "channelId": 30
                },
                {
                  "name": "INTERDELIVERYSOLUCIONES",
                  "channelId": 10194
                },
                {
                  "name": "KALEPLUS",
                  "channelId": 10202
                },
                {
                  "name": "HUNGRY_PANDA",
                  "channelId": 10141
                },
                {
                  "name": "EATINTIME",
                  "channelId": 10116
                },
                {
                  "name": "OUTDARE",
                  "channelId": 10263
                },
                {
                  "name": "RESTEC",
                  "channelId": 10179
                },
                {
                  "name": "APPETIZR",
                  "channelId": 10117
                },
                {
                  "name": "KIOSKGOURMET",
                  "channelId": 10193
                },
                {
                  "name": "BABELIC",
                  "channelId": 10114
                },
                {
                  "name": "PLUGANDPOS",
                  "channelId": 10060
                },
                {
                  "name": "DCG",
                  "channelId": 10026
                },
                {
                  "name": "SNAPPYSHOPPER",
                  "channelId": 10249
                },
                {
                  "name": "GLASSCO",
                  "channelId": 10220
                },
                {
                  "name": "WAITRY",
                  "channelId": 10101
                },
                {
                  "name": "BARTAPP",
                  "channelId": 10079
                },
                {
                  "name": "GOTABOO",
                  "channelId": 10258
                },
                {
                  "name": "TIGER_TMS",
                  "channelId": 10126
                },
                {
                  "name": "YUMMIN",
                  "channelId": 10247
                },
                {
                  "name": "FOODZINGA",
                  "channelId": 10049
                },
                {
                  "name": "THE_ANY_THING_BV",
                  "channelId": 10185
                },
                {
                  "name": "HUNGRYPANDAUK",
                  "channelId": 10191
                },
                {
                  "name": "FOOD_PANDA_LITE",
                  "channelId": 121
                },
                {
                  "name": "DUMMY",
                  "channelId": 999
                },
                {
                  "name": "BBOT",
                  "channelId": 10161
                },
                {
                  "name": "POPMENU",
                  "channelId": 10222
                },
                {
                  "name": "PRET_COMMERCETOOLS",
                  "channelId": 10005
                },
                {
                  "name": "ORDERING360",
                  "channelId": 10081
                },
                {
                  "name": "GIREEB",
                  "channelId": 10257
                },
                {
                  "name": "RAFEEQ",
                  "channelId": 10162
                },
                {
                  "name": "KONNECTED",
                  "channelId": 10183
                },
                {
                  "name": "_6XPOS",
                  "channelId": 10170
                },
                {
                  "name": "CHATFOOD",
                  "channelId": 10051
                },
                {
                  "name": "SACRE_ARMAND",
                  "channelId": 10131
                },
                {
                  "name": "SEE_YOU_FOOD",
                  "channelId": 10098
                },
                {
                  "name": "ARCHIICO",
                  "channelId": 10086
                },
                {
                  "name": "MY_MENU_HELPER",
                  "channelId": 10132
                },
                {
                  "name": "_123BEZORGD",
                  "channelId": 10019
                },
                {
                  "name": "RITUAL",
                  "channelId": 13
                },
                {
                  "name": "PRIOR",
                  "channelId": 10048
                },
                {
                  "name": "INSTAGRAM",
                  "channelId": 10238
                },
                {
                  "name": "BEETSROOTS",
                  "channelId": 10243
                },
                {
                  "name": "TALABAT_LITE",
                  "channelId": 49
                },
                {
                  "name": "PREODAY",
                  "channelId": 10085
                },
                {
                  "name": "DIDIFOOD",
                  "channelId": 29
                },
                {
                  "name": "ENABLE_TECH",
                  "channelId": 10075
                },
                {
                  "name": "BYTE2BITE",
                  "channelId": 10133
                },
                {
                  "name": "MENUDELITE",
                  "channelId": 10176
                },
                {
                  "name": "PIE_DIGITAL",
                  "channelId": 10138
                },
                {
                  "name": "CHANNELKITCH",
                  "channelId": 10228
                },
                {
                  "name": "BELORDER",
                  "channelId": 10034
                },
                {
                  "name": "VEGAFOODIES",
                  "channelId": 10008
                },
                {
                  "name": "TOBYSESTATE",
                  "channelId": 10254
                },
                {
                  "name": "EMENU_NOW",
                  "channelId": 10160
                },
                {
                  "name": "SHOPIFY",
                  "channelId": 21
                },
                {
                  "name": "ORDER_24",
                  "channelId": 10121
                },
                {
                  "name": "KREAMX",
                  "channelId": 10264
                },
                {
                  "name": "YELP",
                  "channelId": 101
                },
                {
                  "name": "FOODICS_ONLINE",
                  "channelId": 10149
                },
                {
                  "name": "HEAPS",
                  "channelId": 10124
                },
                {
                  "name": "DORST_APP",
                  "channelId": 10118
                },
                {
                  "name": "DELIVERABL",
                  "channelId": 10052
                },
                {
                  "name": "RADYES",
                  "channelId": 10035
                },
                {
                  "name": "YALUTEC",
                  "channelId": 10150
                },
                {
                  "name": "TANGO",
                  "channelId": 10012
                },
                {
                  "name": "SWYPE_2_GO",
                  "channelId": 10137
                },
                {
                  "name": "PEASY",
                  "channelId": 10208
                },
                {
                  "name": "ADOMICILIO",
                  "channelId": 10056
                },
                {
                  "name": "TAKEAWAY_COM",
                  "channelId": 8
                },
                {
                  "name": "AIGENS",
                  "channelId": 10144
                },
                {
                  "name": "ORDER_IN",
                  "channelId": 10157
                },
                {
                  "name": "NAPOLI_GANG_APP",
                  "channelId": 10028
                },
                {
                  "name": "SMILEIN",
                  "channelId": 10164
                },
                {
                  "name": "HOTELMANAGER",
                  "channelId": 10219
                },
                {
                  "name": "KURVEKIOSKS",
                  "channelId": 10232
                },
                {
                  "name": "PLENTO",
                  "channelId": 10197
                },
                {
                  "name": "ZENORDER",
                  "channelId": 10218
                },
                {
                  "name": "CAPTAIN",
                  "channelId": 10091
                },
                {
                  "name": "IGNITE",
                  "channelId": 10266
                },
                {
                  "name": "BOLT",
                  "channelId": 10027
                },
                {
                  "name": "RETTER",
                  "channelId": 10200
                },
                {
                  "name": "SUPPER_LONDON",
                  "channelId": 10100
                },
                {
                  "name": "CHOWNOW",
                  "channelId": 37
                },
                {
                  "name": "SUPPLI",
                  "channelId": 10093
                },
                {
                  "name": "SUNDAYAPP",
                  "channelId": 10109
                },
                {
                  "name": "ONSHIP",
                  "channelId": 10076
                },
                {
                  "name": "GRUBHUB",
                  "channelId": 42
                },
                {
                  "name": "MY_LEMONADE",
                  "channelId": 10053
                },
                {
                  "name": "JUST_EAT",
                  "channelId": 9
                },
                {
                  "name": "LA_ANTIGUA_CHURRERIA",
                  "channelId": 10037
                },
                {
                  "name": "TATBEEQI",
                  "channelId": 10181
                },
                {
                  "name": "YOELLO",
                  "channelId": 10158
                },
                {
                  "name": "BAKERONLINE",
                  "channelId": 10147
                },
                {
                  "name": "PRET_OUTPOSTS",
                  "channelId": 10020
                },
                {
                  "name": "SITBACK",
                  "channelId": 10069
                },
                {
                  "name": "SAUCECAPITALCHANNEL",
                  "channelId": 10255
                },
                {
                  "name": "THUISBEZORGD",
                  "channelId": 102
                },
                {
                  "name": "HORAGO",
                  "channelId": 10171
                },
                {
                  "name": "FAVOURITETABLE",
                  "channelId": 10140
                },
                {
                  "name": "WHATSAPPCF",
                  "channelId": 10239
                },
                {
                  "name": "TAKEOUTGROUP",
                  "channelId": 10105
                },
                {
                  "name": "COJEANCUSTOMCHANNEL",
                  "channelId": 10267
                },
                {
                  "name": "ASK_PEPPER",
                  "channelId": 10120
                },
                {
                  "name": "PULP",
                  "channelId": 10123
                },
                {
                  "name": "CLEVERLYNK",
                  "channelId": 10095
                },
                {
                  "name": "EXQU",
                  "channelId": 10234
                },
                {
                  "name": "MJAM",
                  "channelId": 44
                },
                {
                  "name": "EASYORDER",
                  "channelId": 10030
                },
                {
                  "name": "DELITEBEE",
                  "channelId": 10134
                },
                {
                  "name": "MIAP",
                  "channelId": 10066
                },
                {
                  "name": "FUDEAT",
                  "channelId": 10224
                },
                {
                  "name": "HUNGRYPANDAAU",
                  "channelId": 10192
                },
                {
                  "name": "PEDIDOSYA",
                  "channelId": 38
                },
                {
                  "name": "LOUNGEUP",
                  "channelId": 10136
                },
                {
                  "name": "TIKTOK",
                  "channelId": 10240
                },
                {
                  "name": "ROCKET_APP",
                  "channelId": 10068
                },
                {
                  "name": "FLYT",
                  "channelId": 11
                },
                {
                  "name": "PERKHERO",
                  "channelId": 10169
                },
                {
                  "name": "THE_BARCODE",
                  "channelId": 10022
                },
                {
                  "name": "EATIC",
                  "channelId": 10061
                },
                {
                  "name": "SMARTENDR",
                  "channelId": 10041
                },
                {
                  "name": "KITCHASS",
                  "channelId": 10096
                },
                {
                  "name": "EASYFOOD",
                  "channelId": 10217
                },
                {
                  "name": "FRESHFILLSTORES",
                  "channelId": 10221
                },
                {
                  "name": "NXT_LVL_PZA",
                  "channelId": 10189
                },
                {
                  "name": "BRAMMIBALDONUT",
                  "channelId": 10231
                },
                {
                  "name": "TRYORDER",
                  "channelId": 10198
                },
                {
                  "name": "BELUGA",
                  "channelId": 10036
                },
                {
                  "name": "FACEBOOK",
                  "channelId": 31
                },
                {
                  "name": "COVER_MANAGER",
                  "channelId": 10032
                },
                {
                  "name": "GO_GETTERS",
                  "channelId": 10125
                },
                {
                  "name": "PYSZNE",
                  "channelId": 104
                },
                {
                  "name": "GOXO",
                  "channelId": 10078
                },
                {
                  "name": "CHATFOOD_FACEBOOK",
                  "channelId": 10250
                },
                {
                  "name": "SKIP_THE_DISHES",
                  "channelId": 10
                },
                {
                  "name": "MYEATPAL",
                  "channelId": 10253
                },
                {
                  "name": "SITEDISH",
                  "channelId": 10001
                },
                {
                  "name": "HUNGRY_HUNGRY_AUS",
                  "channelId": 10153
                },
                {
                  "name": "DISHCOVERY_SRL",
                  "channelId": 10168
                },
                {
                  "name": "OPENTABLE",
                  "channelId": 10265
                },
                {
                  "name": "GODYSH",
                  "channelId": 10186
                },
                {
                  "name": "TRIBU_EMPRENDEDORES",
                  "channelId": 10077
                },
                {
                  "name": "СHUZEAT",
                  "channelId": 10159
                },
                {
                  "name": "MEALEO",
                  "channelId": 10047
                },
                {
                  "name": "FLIPDISH",
                  "channelId": 17
                },
                {
                  "name": "ORDERPAY",
                  "channelId": 10107
                },
                {
                  "name": "EATCH",
                  "channelId": 15
                },
                {
                  "name": "BOWO",
                  "channelId": 10156
                },
                {
                  "name": "ENTERTAINER",
                  "channelId": 10175
                },
                {
                  "name": "YALLANOW",
                  "channelId": 10223
                },
                {
                  "name": "CRAVE",
                  "channelId": 10054
                },
                {
                  "name": "KITCHCHANNEL",
                  "channelId": 10227
                },
                {
                  "name": "SLERP",
                  "channelId": 10003
                },
                {
                  "name": "TESTINTEGRATIONQ",
                  "channelId": 10209
                },
                {
                  "name": "RESTOLABS",
                  "channelId": 10059
                },
                {
                  "name": "MENIUM",
                  "channelId": 10087
                },
                {
                  "name": "WEEVI",
                  "channelId": 10235
                },
                {
                  "name": "EAT_EASY",
                  "channelId": 10084
                },
                {
                  "name": "TYPO_00",
                  "channelId": 10071
                },
                {
                  "name": "MY_PIZZA_SHOP",
                  "channelId": 10142
                },
                {
                  "name": "RNAPPS_SOFTWARE",
                  "channelId": 10155
                },
                {
                  "name": "MEANDU",
                  "channelId": 10067
                },
                {
                  "name": "SAYL_RESTO",
                  "channelId": 10082
                },
                {
                  "name": "ORDER_BILLY",
                  "channelId": 10073
                },
                {
                  "name": "WOLT",
                  "channelId": 16
                },
                {
                  "name": "MR_YUM",
                  "channelId": 10038
                },
                {
                  "name": "HEAPSGO",
                  "channelId": 10207
                },
                {
                  "name": "LIEFERANDO",
                  "channelId": 103
                },
                {
                  "name": "TASTYCLOUD",
                  "channelId": 10016
                },
                {
                  "name": "SEVENROOMS",
                  "channelId": 10024
                },
                {
                  "name": "NOON_FOOD",
                  "channelId": 10070
                },
                {
                  "name": "CRAVEABLE_OO",
                  "channelId": 10145
                },
                {
                  "name": "LUNCHBOX",
                  "channelId": 10058
                },
                {
                  "name": "SMOOD",
                  "channelId": 10009
                },
                {
                  "name": "SPEEDLE",
                  "channelId": 10119
                },
                {
                  "name": "ORDERSWIFT",
                  "channelId": 10083
                },
                {
                  "name": "MYORDERS",
                  "channelId": 10046
                },
                {
                  "name": "THEBTENETWORK",
                  "channelId": 10211
                },
                {
                  "name": "GOOGLE",
                  "channelId": 23
                },
                {
                  "name": "WAITRR",
                  "channelId": 10033
                },
                {
                  "name": "RAPPI",
                  "channelId": 25
                },
                {
                  "name": "SPLITAPP",
                  "channelId": 10204
                },
                {
                  "name": "TAZZ",
                  "channelId": 10074
                },
                {
                  "name": "ORDIT",
                  "channelId": 10112
                },
                {
                  "name": "HUNGER_STATION",
                  "channelId": 40
                },
                {
                  "name": "DI_DEVELOP",
                  "channelId": 10025
                },
                {
                  "name": "WISDOM_ONLINE_ORDERING",
                  "channelId": 10023
                },
                {
                  "name": "CLICKEAT",
                  "channelId": 10017
                },
                {
                  "name": "TUTTI_DELIVERY",
                  "channelId": 10097
                },
                {
                  "name": "ACRELECKIOSK",
                  "channelId": 10237
                },
                {
                  "name": "FB",
                  "channelId": 10250
                },
                {
                  "name": "WOOCOMMERCE",
                  "channelId": 22
                },
                {
                  "name": "DOORDASH",
                  "channelId": 12
                },
                {
                  "name": "CHEFZ",
                  "channelId": 10167
                },
                {
                  "name": "FIRSTI",
                  "channelId": 10031
                },
                {
                  "name": "MNASATI",
                  "channelId": 10182
                },
                {
                  "name": "GOIKO",
                  "channelId": 10129
                },
                {
                  "name": "WHATTHEFORK",
                  "channelId": 10248
                },
                {
                  "name": "WILBBY",
                  "channelId": 10055
                }
              ]
            ';
      $data = json_decode($channelsMap);

      // Create an empty array to store the key-value pairs
      $keyValueArray = [];

      // Iterate over each object and extract the desired values
      foreach ($data as $object) {
        $name = $object->name;
        $channelId = $object->channelId;
        $keyValueArray[$channelId] = $name;
      }
      return $keyValueArray[$channelID];
    } catch (\Exception $e) {
      throw $e;
    }
  }
}
