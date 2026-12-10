<?php


$array = [
  "_token" => "8nU6Rbqf5LS0OoMsEy76ouJZha0heZQWTRi9Ecxf",
  "_method" => "POST",
  "setting" => array:2 [
    "title" => "Voluptatem in conseq",
    "subheading" => "Optio officia dolor"
  ],
  "document_number" => "828",
  "due_at" => "2023-01-18 07:46:51",
  "order_number" => "600",
  "items" => array:2 [
    0 => array:10 [
      "item_id" => "179"
      "name" => "Accusantium."
      "description" => "Nisi est dolores ut. Doloremque assumenda atque harum ipsum ipsam ullam tempore voluptatum."
      "quantity" => "1"
      "price" => "12.28"
      "discount" => "0"
      "total" => "12.28"
      "discount_type" => "undefined"
      "discount_amount" => "0"
      "grand_total" => "12.28"
    ]
    1 => array:10 [
      "item_id" => "284"
      "name" => "Aliquam omnis."
      "description" => "Natus et nulla ut sequi facere rem et. Consequatur dicta aut beatae temporibus."
      "quantity" => "1"
      "price" => "19.58"
      "discount" => "0"
      "total" => "19.58"
      "discount_type" => "undefined"
      "discount_amount" => "0"
      "grand_total" => "19.58"
    ]
  ]
  "item_backup" => array:1 [
    0 => array:4 [
      "name" => null
      "quantity" => null
      "discount" => null
      "description" => null
    ]
  ]
  "discount_amount" => "__"
  "pre_discount" => null
  "discount" => null
  "currency_rate" => "1"
  "type" => "sales-order"
  "status" => "draft"
  "amount" => 0
  "notes" => "Quis tempore quis i"
  "footer" => "Quia ea et doloribus"
  "currency_code" => "SAR"
  "issued_at" => "2023-01-18 07:46:51"
  "expected_shipment_date" => "2023-01-18"
  "category_id" => "322"
  "discount_type" => "percentage"
  "contact_id" => "169"
  "contact_name" => "Astrid Gaylord"
  "contact_email" => "johnson.tara@yahoo.com"
  "contact_tax_number" => "345143294"
  "contact_phone" => "+1.419.806.9855"
  "contact_address" => """
    56877 Theodora Expressway
    Port Alfonsoshire, NY 58257-1939
    """
  "contact_country" => "BL"
  "contact_state" => null
  "contact_zip_code" => null
  "contact_city" => null
  "company_id" => 1
];




{
    "event":"order.created",
    "merchant":38247687,
    "created_at":"Tue Jan 17 2023 16:34:41 GMT+0300",
    "data":{
       "id":1168654995,
       "reference_id":56950072,
       "urls":{
          "customer":"https://salla.sa/dev-1xdlmvsuqe4pwryj/order/kDXv9mr2bGzYaeegAexaKoPexnAwyl0O",
          "admin":"https://s.salla.sa/orders/order/kDXv9mr2bGzYaeegAexaKoPexnAwyl0O"
       },
       "date":{
          "date":"2023-01-17 16:34:40.000000",
          "timezone_type":3,
          "timezone":"Asia/Riyadh"
       },
       "source":"dashboard",
       "source_device":"desktop",
       "source_details":{
          "type":"dashboard",
          "value":null,
          "device":"desktop",
          "user-agent":"PostmanRuntime/7.30.0",
          "ip":null
       },
       "first_complete_at":null,
       "status":{
          "id":566146469,
          "name":"بإنتظار المراجعة",
          "slug":"under_review"
       },
       "payment_method":"credit_card",
       "currency":"SAR",
       "amounts":{
          "sub_total":{
             "amount":43,
             "currency":"SAR"
          },
          "shipping_cost":{
             "amount":0,
             "currency":"SAR"
          },
          "cash_on_delivery":{
             "amount":0,
             "currency":"SAR"
          },
          "tax":{
             "percent":"0.00",
             "amount":{
                "amount":0,
                "currency":"SAR"
             }
          },
          "discounts":[

          ],
          "total":{
             "amount":43,
             "currency":"SAR"
          }
       },
       "shipping":null,
       "shipments":{
          "shipment_reference":null,
          "created_at":null,
          "type":"shipment",
          "id":"0",
          "tracking_number":"0",
          "courier_id":null,
          "courier_name":"",
          "courier_logo":"",
          "pickup_id":null,
          "trackable":false,
          "tracking_link":"0",
          "label":[

          ],
          "ship_to":{
             "name":"Mahmoud Abdel Wahab",
             "email":"mahmoudabdelwahab9696@gmail.com",
             "phone":"201002092604",
             "country":"SA",
             "country_code":"SA",
             "city":"أبو ظبي",
             "address_line":" شارع jmoh El 8912749823764، الحي Om El 9823489237 23874982374،, building 124234324, floor 212423,, أبو ظبي, السعودية",
             "street_number":"jmoh El 8912749823764",
             "block":"Om El 9823489237",
             "postal_code":"23874982374",
             "latitude":21.4283792,
             "longitude":21.4283792
          },
          "ship_from":{
             "name":"الفرع الرئيسي",
             "company_name":"متجر تجريبي",
             "email":"",
             "phone":"966920034002",
             "country":"السعودية",
             "city":"مكة",
             "address_line":"مكة,السعودية",
             "street_number":null,
             "block":null,
             "postal_code":null,
             "latitude":21.3825905096851,
             "longitude":39.77319103068542
          },
          "total_weight":{
             "value":12,
             "units":"kg"
          },
          "packages":[
             {
                "weight":{
                   "value":12,
                   "units":"kg"
                }
             }
          ],
          "is_international":false,
          "meta":{
             "app_id":null,
             "branch_id":null,
             "policy_options":[

             ]
          }
       },
       "can_cancel":false,
       "show_weight":false,
       "can_reorder":false,
       "is_pending_payment":false,
       "pending_payment_ends_at":172798,
       "total_weight":"١٢ كجم",
       "rating_link":null,
       "shipment_branch":[

       ],
       "customer":{
          "id":1068730260,
          "first_name":"Mahmoud",
          "last_name":"Abdel Wahab",
          "mobile":1002092604,
          "mobile_code":"+20",
          "email":"mahmoudabdelwahab9696@gmail.com",
          "urls":{
             "customer":"https://salla.sa/dev-1xdlmvsuqe4pwryj/profile",
             "admin":"https://s.salla.sa/customers/OwGx84mPdYXLMVYGERdWA0K52g3bQEjJ"
          },
          "avatar":"https://cdn.assets.salla.network/dash/cp/assets/images/avatar_male.png",
          "gender":"male",
          "birthday":null,
          "city":"",
          "country":"مصر",
          "country_code":"EG",
          "currency":"SAR",
          "location":"",
          "updated_at":{
             "date":"2023-01-16 14:34:26.000000",
             "timezone_type":3,
             "timezone":"Asia/Riyadh"
          }
       },
       "items":[
          {
             "id":1443279880,
             "name":"T-Shirt Blue 45",
             "sku":"23-432443221",
             "quantity":1,
             "currency":"SAR",
             "weight":12,
             "weight_label":"١٢ كجم",
             "amounts":{
                "price_without_tax":{
                   "amount":43,
                   "currency":"SAR"
                },
                "total_discount":{
                   "amount":0,
                   "currency":"SAR"
                },
                "tax":{
                   "percent":"0.00",
                   "amount":{
                      "amount":0,
                      "currency":"SAR"
                   }
                },
                "total":{
                   "amount":43,
                   "currency":"SAR"
                }
             },
             "notes":"",
             "product":{
                "id":502419095,
                "type":"product",
                "promotion":{
                   "title":"New",
                   "sub_title":"Collection 2020"
                },
                "quantity":4944,
                "status":"sale",
                "is_available":true,
                "sku":"23-432443221",
                "name":"T-Shirt Blue 45",
                "price":{
                   "amount":43,
                   "currency":"SAR"
                },
                "sale_price":{
                   "amount":43,
                   "currency":"SAR"
                },
                "currency":"SAR",
                "url":"https://salla.sa/dev-1xdlmvsuqe4pwryj/t-shirt-blue-collection-2020/p502419095",
                "thumbnail":"https://salla-dev.s3.eu-central-1.amazonaws.com/nWzD/2E0Z2t6Q8FG3ca620rwqcTY2CC2j2PAGrqqeDROY.jpg",
                "has_special_price":true,
                "regular_price":{
                   "amount":96.33,
                   "currency":"SAR"
                },
                "calories":null,
                "mpn":"45344432323",
                "gtin":"58636834",
                "description":"textophonious",
                "favorite":null,
                "features":{
                   "availability_notify":null
                }
             },
             "options":[

             ],
             "images":[

             ],
             "codes":[

             ],
             "files":[

             ]
          }
       ],
       "bank":null,
       "tags":[

       ]
    }
 }
