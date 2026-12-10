<?php

return [

    'bank_card_payment_method' => [
        'name'        => 'Банківська картка',
        'description' => 'Оплата банківською карткою. Це спосіб оплати використовується в додатку PoS.',
    ],

    'categories' => [
        'pos_sale'   => 'Розпродаж PoS',
        'pos_change' => 'Зміна PoS',
    ],

    'accounts' => [
        'cash' => 'Готівка',
        'bank' => 'Банк',
    ],

    'order' => [
        'order_numbering' => 'Нумерація замовлення',
        'prefix'          => 'Префікс числа',
        'digit'           => 'Кількість цифр',
        'next'            => 'Наступний номер',
    ],

    'cash' => [
        'payments_by_cash' => 'Оплата готівкою',
    ],

    'card' => [
        'payments_by_card' => 'Оплата карткою',
    ],

    'general' => [
        'other'                        => 'Інше',
        'inventory_integration'        => 'Інтеграція інвентаризації',
        'guest_customer'               => 'Гостьовий клієнт',
        'sale_category'                => 'Категорія продажу',
        'change_category'              => 'Змінити категорію',
        'account'                      => 'Обліковий запис',
        'printer_paper_size'           => 'Розмір паперу для принтера',
        'use_paper_cutter'             => 'Використовувати різак для паперу',
        'show_logo_in_receipt'         => 'Показувати логотип компанії у квитанції',
        'use_barcode_scanner'          => 'Використовувати сканер штрих-коду',
        'enable_inventory_integration' => 'Увімкнути інтеграцію інвентаризації',
    ],

    'inventory' => [
        'assign_warehouses_to_salesclerks' => 'Призначати склади продавцям',
    ],

    'email' => [
        'templates' => [
            'order_receipt_customer' => 'Шаблон квитанції замовлення (надісланий клієнту)',
        ],
    ],

];
