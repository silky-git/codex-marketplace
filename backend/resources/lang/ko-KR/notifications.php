<?php

return [

    'whoops'              => '이런!',
    'hello'               => '안녕하세요!',
    'salutation'          => '감사합니다.<br> :company_name',
    'subcopy'             => ':text" 버튼을 클릭하는 데 문제가 있는 경우 아래 URL을 복사하여 웹 브라우저에 붙여넣습니다. [:url](:url)',
    'reads'               => '읽기|읽기',
    'read_all'            => '모두 읽기',
    'mark_read'           => '읽기 표시',
    'mark_read_all'       => '모두 읽기 표시',
    'new_apps'            => '새 앱|새 앱',
    'upcoming_bills'      => '다가오는 청구서',
    'recurring_invoices'  => '반복 송장',
    'recurring_bills'     => '반복 청구서',

    'update' => [

        'mail' => [

            'subject' => '⚠️ 업데이트 실패: 도메인',
            'message' => '다음 메시지와 함께 <strong>:step</strong> 단계에서 :current_version에서 :new_version으로의 :alias 업데이트가 실패했습니다: :error_message',

        ],

        'slack' => [

            'message' => '업데이트 실패:도메인',

        ],

    ],

    'import' => [

        'completed' => [

            'subject'           => '가져오기 완료',
            'description'       => '가져오기가 완료되었으며 패널에서 레코드를 사용할 수 있습니다.',

        ],

        'failed' => [

            'subject'           => '가져오기 실패',
            'description'       => '다음 문제로 인해 파일을 가져올 수 없습니다.',

        ],
    ],

    'export' => [

        'completed' => [

            'subject'           => '내보내기가 준비되었습니다',
            'description'       => '내보내기 파일은 다음 링크에서 다운로드할 준비가 되었습니다.',

        ],

        'failed' => [

            'subject'           => '내보내기 실패',
            'description'       => '다음 문제로 인해 내보내기 파일을 생성할 수 없습니다.',

        ],

    ],

    'messages' => [

        'mark_read'             => ':type 은 이 알림을 읽습니다!',
        'mark_read_all'         => ':type 은 모든 알림을 읽습니다!',
        'new_app'               => ':type 앱이 게시되었습니다.',
        'export'                => '<b>:type</b> 내보내기 파일을 <a href=":url" target="_blank"><b>다운로드</b></a>할 준비가 되었습니다.',
        'import'                => '<b>:type</b> 줄이 있는 <b>:count</b> 데이터를 성공적으로 가져왔습니다.',

    ],
];
