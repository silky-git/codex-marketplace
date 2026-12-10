<?php

return [

    'company' => [
        'description'                => '회사명, 이메일, 주소, 세금번호 등 변경',
        'name'                       => '이름',
        'email'                      => '이메일',
        'phone'                      => '핸드폰',
        'address'                    => '주소',
        'edit_your_business_address' => '사업장 주소 수정',
        'logo'                       => '심벌 마크',
    ],

    'localisation' => [
        'description'       => '회계 연도, 시간대, 날짜 형식 및 기타 지역 설정',
        'financial_start'   => '회계 연도 시작',
        'timezone'          => '시간대',
        'financial_denote' => [
            'title'         => '회계 연도 표시',
            'begins'        => '시작되는 해까지',
            'ends'          => '종료되는 해까지',
        ],
        'date' => [
            'format'        => '날짜 형식',
            'separator'     => '날짜 구분자',
            'dash'          => '대시(-)',
            'dot'           => '점(.)',
            'comma'         => '반점 (,)',
            'slash'         => '슬래시(/)',
            'space'         => '공간 ( )',
        ],
        'percent' => [
            'title'         => '백분율(%) 위치',
            'before'        => '숫자 앞',
            'after'         => '숫자 뒤',
        ],
        'discount_location' => [
            'name'          => '할인 장소',
            'item'          => '라인',
            'total'         => '합계',
            'both'          => '라인과 합계 모두',
        ],
    ],

    'invoice' => [
        'description'       => '송장 접두사, 번호, 용어, 바닥글 등 사용자 정의',
        'prefix'            => '숫자 접두사',
        'digit'             => '숫자 자릿수',
        'next'              => '다음 번호',
        'logo'              => '심벌 마크',
        'custom'            => '사용자지정',
        'item_name'         => '상품명',
        'item'              => '아이템',
        'product'           => '제품',
        'service'           => '서비스',
        'price_name'        => '가격 이름',
        'price'             => '가격',
        'rate'              => '평가하다',
        'quantity_name'     => '수량 이름',
        'quantity'          => '수량',
        'payment_terms'     => '지불 조건',
        'title'             => '제목',
        'subheading'        => '부제목',
        'due_receipt'       => '수령 시 만기',
        'due_days'          => '마감일 :days',
        'choose_template'   => '송장 템플릿 선택',
        'default'           => '체납',
        'classic'           => '대표적인',
        'modern'            => '최신의',
        'hide'              => [
            'item_name'         => '항목 이름 숨기기',
            'item_description'  => '항목 설명 숨기기',
            'quantity'          => '수량 숨기기',
            'price'             => '가격 숨기기',
            'amount'            => '금액 숨기기',
        ],
    ],

    'transfer' => [
        'choose_template'   => '전송 템플릿 선택',
        'second'            => '둘',
        'third'             => '셋',
    ],

    'purchase-order' => [
        'item'      => '아이템',
        'product'   => '제품',
        'service'   => '서비스',
        'price'     => '가격',
        'rate'      => '평가하다',
        'quantity'  => '수량',
    ],

    'default' => [
        'description'       => '회사의 기본 계정, 통화, 언어',
        'list_limit'        => '페이지당 레코드',
        'use_gravatar'      => '그라바타사용',
        'income_category'   => '소득 범주',
        'expense_category'  => '비용 범주',
    ],

    'email' => [
        'description'       => '전송 프로토콜 및 이메일 템플릿 변경',
        'protocol'          => '규약',
        'php'               => 'PHP 메일',
        'smtp' => [
            'name'          => 'SMTP',
            'host'          => 'SMTP 호스트',
            'port'          => 'SMTP 포트',
            'username'      => 'SMTP 사용자 이름',
            'password'      => 'SMTP 비밀번호',
            'encryption'    => 'SMTP 보안',
            'none'          => '없음',
        ],
        'sendmail'          => '메일을 보내다',
        'sendmail_path'     => '보내기 메일 경로',
        'log'               => '이메일 기록',

        'templates' => [
            'subject'                   => '제목',
            'body'                      => 'Body',
            'tags'                      => '<strong>사용 가능한 태그:</strong> :tag_list',
            'invoice_new_customer'      => '새 송장 템플릿(고객에게 전송)',
            'invoice_remind_customer'   => '송장 미리 알림 템플릿(고객에게 전송)',
            'invoice_remind_admin'      => '인보이스 알림 템플릿(관리자에게 전송)',
            'invoice_recur_customer'    => '송장 반복 템플릿(고객에게 전송)',
            'invoice_recur_admin'       => '인보이스 반복 템플릿(관리자에게 전송)',
            'invoice_payment_customer'  => '결제 수신 템플릿(고객에게 전송)',
            'invoice_payment_admin'     => '지불 수신 템플릿(관리자에게 전송)',
            'bill_remind_admin'         => '청구서 알림 템플릿(관리자에게 전송)',
            'bill_recur_admin'          => '청구서 반복 템플릿(관리자에게 전송)',
            'revenue_new_customer'      => '수익 수령 템플릿(고객에게 발송)',
        ],
    ],

    'scheduling' => [
        'name'              => '일정',
        'description'       => '자동 알림 및 반복 명령',
        'send_invoice'      => '송장 미리 알림 보내기',
        'invoice_days'      => '마감일 이후에 보내기',
        'send_bill'         => '청구서 알림 보내기',
        'bill_days'         => '마감일 전에 보내기',
        'cron_command'      => '크론 명령',
        'schedule_time'     => '실행 시간',
    ],

    'categories' => [
        'description'       => '수입, 지출 및 항목에 대한 무제한 카테고리',
    ],

    'currencies' => [
        'description'       => '통화 생성 및 관리, 환율 설정',
    ],

    'taxes' => [
        'description'       => '고정세율, 일반세율, 포괄세율 및 복합세율',
    ],

];
