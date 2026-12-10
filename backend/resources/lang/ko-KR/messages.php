<?php

return [

    'success' => [
        'added'             => ':type 추가되었습니다!',
        'updated'           => ':type 업데이트되었습니다!',
        'deleted'           => ':type 삭제되었습니다!',
        'duplicated'        => ':type 중복되었습니다!',
        'imported'          => ':type 가져왔습니다!',
        'import_queued'     => ':type 가져오기가 예약되었습니다! 완료되면 이메일을 받게 됩니다.',
        'exported'          => ':type 내보냈습니다!',
        'export_queued'     => ':type 현재 페이지의 내보내기가 예약되었습니다! 다운로드할 준비가 되면 이메일을 받게 됩니다.',
        'enabled'           => ':type 활성화!',
        'disabled'          => ':type 비활성화!',

        'clear_all'         => '좋습니다! 모든 :type 을 지웠습니다.',
    ],

    'error' => [
        'over_payment'      => 'error: 결제가 추가되지 않았습니다! 입력한 금액이 총계를 초과합니다: :amount',
        'not_user_company'  => 'error: 이 회사를 관리할 수 있는 권한이 없습니다!',
        'customer'          => 'error: 사용자가 생성되지 않았습니다! :name은(는) 이미 이 이메일 주소를 사용하고 있습니다.',
        'no_file'           => 'error: 선택한 파일이 없습니다!',
        'last_category'     => 'error: 마지막 :type 카테고리를 삭제할 수 없습니다!',
        'change_type'       => 'error: 유형에 :text 관련이 있으므로 유형을 변경할 수 없습니다!',
        'invalid_apikey'    => 'error: 입력한 API 키가 잘못되었습니다!',
        'import_column'     => 'error: :message 열 이름: :column. 줄 번호: :줄.',
        'import_sheet'      => 'error: 시트 이름이 잘못되었습니다. 샘플 파일을 확인해주세요.',
    ],

    'warning' => [
        'deleted'           => '경고: <b>:name</b>에는 :text 와 관련된 내용이 있으므로 삭제할 수 없습니다.',
        'sub_deleted'           => '경고: 하위 노드가 있으므로 :name 을(를) 삭제할 수 없습니다.
',
        'disabled'          => '경고: :text가 관련되어 있으므로 <b>:name</b>를 비활성화할 수 없습니다.',
        'reconciled_tran'   => '경고: 트랜잭션이 조정되었으므로 트랜잭션을 변경하거나 삭제할 수 없습니다!',
        'reconciled_doc'    => '경고: :type 에는 조정된 트랜잭션이 있으므로 변경/삭제할 수 없습니다!',
        'disable_code'      => '경고: :text 가 관련되어 있으므로 <b>:name</b>의 통화를 비활성화하거나 변경할 수 없습니다.',
        'payment_cancel'    => '경고: 최근 :method 결제를 취소했습니다!',
    ],

];
