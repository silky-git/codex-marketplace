<?php

return [

    'next'                  => '다음',
    'refresh'               => '새로 고침',

    'steps' => [
        'requirements'      => '호스팅 제공업체에 오류 수정을 요청하세요!',
        'language'          => '1/3단계: 언어 선택',
        'database'          => '2/3단계 : 데이터베이스 설정',
        'settings'          => '3/3단계: 회사 및 관리자 세부정보',
    ],

    'language' => [
        'select'            => '언어 선택',
    ],

    'requirements' => [
        'enabled'           => ':feature 활성화해야 합니다!',
        'disabled'          => ':feature 비활성화해야 합니다!',
        'extension'         => ':extension 확장을 설치하고 로드해야 합니다!',
        'directory'         => ':directory 디렉토리는 쓰기 가능해야 합니다!',
        'executable'        => 'PHP CLI 실행 파일이 정의되지 않았거나 작동하지 않거나 버전이 :php_version 이상이 아닙니다! PHP_BINARY 또는 PHP_PATH 환경 변수를 올바르게 설정하도록 호스팅 회사에 문의하십시오.',
    ],

    'database' => [
        'hostname'          => '호스트 이름',
        'username'          => '사용자 이름',
        'password'          => '비밀번호',
        'name'              => '데이터 베이스',
    ],

    'settings' => [
        'company_name'      => '회사 이름',
        'company_email'     => '회사 이메일',
        'admin_email'       => '관리자 이메일',
        'admin_password'    => '관리자 비밀번호',
    ],

    'error' => [
        'php_version'       => '오류: 호스팅 제공업체에 HTTP 및 CLI 모두에 PHP :php_version 이상을 사용하도록 요청하십시오.',
        'connection'        => '오류: 데이터베이스에 연결할 수 없습니다! 세부 정보가 정확한지 확인하십시오.',
    ],

];
