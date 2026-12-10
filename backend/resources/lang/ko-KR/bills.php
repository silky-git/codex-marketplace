<?php

return [

    'bill_number'           => '영수증 번호',
    'bill_date'             => '영수일자',
    'bill_amount'           => '거래액수',
    'total_price'           => '총가격',
    'due_date'              => '거래일',
    'order_number'          => '주문번호',
    'bill_from'             => '청구서 출처',

    'quantity'              => '수량',
    'price'                 => '가격',
    'sub_total'             => '총금액',
    'discount'              => '할인',
    'item_discount'         => '항목 할인',
    'tax_total'             => '세금합계',
    'total'                 => '합계',

    'item_name'             => '항목 이름|항목 이름',

    'show_discount'         => ':할인률%',
    'add_discount'          => '추가할인',
    'discount_desc'         => '소계',

    'payment_due'           => '결제기간',
    'amount_due'            => '결제액',
    'paid'                  => '지불하다',
    'histories'             => '이전내역',
    'payments'              => '결제',
    'add_payment'           => '추가결제',
    'mark_paid'             => '지불 내역',
    'mark_received'         => '입금 내역',
    'mark_cancelled'        => '취소 내역',
    'download_pdf'          => 'PDF 다운로드',
    'send_mail'             => '이메일 보내기',
    'create_bill'           => '청구서 생성',
    'receive_bill'          => '청구서 받기',
    'make_payment'          => '결제하기',

    'messages' => [
        'draft'             => '이것은 <b>DRAFT</b> 청구서이며 수신된 후 차트에 반영됩니다.',

        'status' => [
            'created'       => '만든 날짜 :date',
            'receive' => [
                'draft'     => '받지못했다',
                'received'  => '받은 날짜 :date',
            ],
            'paid' => [
                'await'     => '결제 대기 중',
            ],
        ],
    ],

];
