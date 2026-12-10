<?php

return [

    'invoice_number'        => '송장 번호',
    'invoice_date'          => '송장 날짜',
    'invoice_amount'        => '송장 금액',
    'total_price'           => '총 가격',
    'due_date'              => '마감일',
    'order_number'          => '주문 번호',
    'bill_to'               => '청구처',

    'quantity'              => '수량',
    'price'                 => '가격',
    'sub_total'             => '소계',
    'discount'              => '할인',
    'item_discount'         => '라인 할인',
    'tax_total'             => '세금 합계',
    'total'                 => '총',
    'total_line_discount'   => '총 라인 할인',

    'item_name'             => '항목 이름|항목 이름',

    'show_discount'         => ':discount% 할인',
    'add_discount'          => '할인 추가',
    'discount_desc'         => '소계의',
    'discount_fixed_desc'         => '소계에서',

    'payment_due'           => '지불 기한',
    'paid'                  => '유급의',
    'histories'             => '이전내역',
    'payments'              => '결제',
    'add_payment'           => '결제 추가',
    'mark_paid'             => '지불 표시',
    'mark_sent'             => '마크 센트',
    'mark_viewed'           => '본 것으로 표시',
    'mark_cancelled'        => '취소된 것으로 표시',
    'download_pdf'          => 'PDF 다운로드',
    'send_mail'             => '이메일을 보내',
    'all_invoices'          => '모든 인보이스를 보려면 로그인하세요.',
    'create_invoice'        => '송장 생성',
    'send_invoice'          => '송장을 보내다',
    'get_paid'              => '지불',
    'accept_payments'       => '온라인 결제 수락',

    'messages' => [
        'email_required'    => '이 고객의 이메일 주소가 없습니다!',
        'draft'             => '이것은 <b>DRAFT</b> 인보이스이며 전송된 후 차트에 반영됩니다.',

        'status' => [
            'created'       => '만든 날짜 :date',
            'viewed'        => '본 것',
            'send' => [
                'draft'     => '전송되지 않음',
                'sent'      => '보낸 날짜 :date',
            ],
            'paid' => [
                'await'     => '결제 대기 중',
            ],
        ],
    ],

];
