<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => ':attribute은 허용되어야 합니다.',
    'active_url' => ':attribute이 유효한 URL이 아닙니다.',
    'after' => ':attribute은 날짜 이후의 날짜여야 합니다.',
    'after_or_equal' => '그 :attribute은 날짜 이후의 날짜이거나 날짜와 같아야 합니다.',
    'alpha' => ':attribute에는 문자만 포함되어야 합니다.',
    'alpha_dash' => ':attribute은 문자, 숫자, 대시 및 밑줄만 포함해야 합니다.',
    'alpha_num' => ':attribute은 문자와 숫자만 포함해야 합니다.',
    'array' => ':attribute은 배열이어야 합니다.',
    'before' => ':attribute은 날짜 이전 날짜여야 합니다.',
    'before_or_equal' => ':attribute은 날짜 이전이거나 날짜와 같아야 합니다.',
    'between' => [
        'numeric' => ':attribute은 최소값과 최대값 사이여야 합니다.',
        'file' => ':attribute은 최소 킬로바이트에서 최대 킬로바이트 사이여야 합니다.',
        'string' => ':attribute은 최소 문자와 최대 문자 사이여야 합니다.',
        'array' => ':attribute은 최소 항목과 최대 항목 사이에 있어야 합니다.',
    ],
    'boolean' => ':attribute 필드는 true 또는 false여야 합니다.',
    'confirmed' => ':attribute 확인이 일치하지 않습니다.',
    'current_password' => '비밀번호가 잘못되었습니다.',
    'date' => ':attribute이 유효한 날짜가 아닙니다.',
    'date_equals' => ':attribute은 날짜와 동일한 날짜여야 합니다.',
    'date_format' => ':attribute이 형식 형식과 일치하지 않습니다.',
    'different' => ':attribute 및 :other 는 같을 수 없습니다.',
    'digits' => ':attribute은 반드시 :digits 숫자로 구성되어야 합니다.',
    'digits_between' => ':attribute 는 :min 과 :max 사이 값입니다.',
    'dimensions' => ':attribute 에 잘못된 크기의 이미지가 있습니다.',
    'distinct' => ':attribute 필드 값에 중복이 있습니다.',
    'email' => ':attribute 은 유효한 이메일만 허용이 됩니다.',
    'ends_with' => ':attribute 는 다음중의 하나로 끝나야 합니다.: :values.',
    'exists' => ':attribute가 잘못 되었습니다.',
    'file' => ':attribute 는 파일이어야 합니다.',
    'filled' => ':attribute 필드에 값이 채워져야 합니다.',
    'gt' => [
        'numeric' => ':attribute 은 :value 보다 커야 합니다.',
        'file' => ':attribute 는 :value kb 보다 커야 합니다.',
        'string' => ':attribute 은 :value 문자보다 많아야 합니다.',
        'array' => ':attribute 은 :value 이상의 항목이 있어야 합니다.',
    ],
    'gte' => [
        'numeric' => ':attribute 은 :value 보다 커야 합니다.',
        'file' => ':attribute 는 :value kb 보다 커야 합니다.',
        'string' => ':attribute 은 :value 문자보다 많아야 합니다.',
        'array' => ':attribute 은 :value 이상의 항목이 있어야 합니다.',
    ],
    'image' => ':attribute 은 이미지만 가능합니다.',
    'in' => ':attribute 이 잘못 되었습니다.',
    'in_array' => ':attribute 필드가 :other에 존재하지 않습니다.',
    'integer' => ':attribute 은 정수로만 구성이 됩니다.',
    'ip' => ':attribute 은 유효한 IP 주소만 입력이 가능합니다.',
    'ipv4' => ':attribute 은 유효한 IPv4 주소만 입력이 가능합니다.',
    'ipv6' => ':attribute 은 유효한 IPv6 주소만 입력이 가능합니다.',
    'json' => ':attribute 은 유효한 JSON 문자열만 입력이 가능합니다.',
    'lt' => [
        'numeric' => ':attribute 은 :value 보다 커야 합니다.',
        'file' => ':attribute 는 :value kb 보다 커야 합니다.',
        'string' => ':attribute 은 :value 문자보다 많아야 합니다.',
        'array' => ':attribute 은 :value 이상의 항목이 있어야 합니다.',
    ],
    'lte' => [
        'numeric' => ':attribute 은 :value 보다 커야 합니다.',
        'file' => ':attribute 는 :value kb 보다 커야 합니다.',
        'string' => ':attribute 은 :value 문자보다 많아야 합니다.',
        'array' => ':attribute 은 :value 이상의 항목이 있어야 합니다.',
    ],
    'max' => [
        'numeric' => ':attribute 은 :max 값 이상을 입력할 수 없습니다.',
        'file' => ':attribute 은 :max kilobytes 이상을 입력할수 없습니다.',
        'string' => ':attribute 은 :max 문자를 입력할 수 없습니다.',
        'array' => ':attribute 은 :max 문자를 입력할 수 없습니다.',
    ],
    'mimes' => ':attribute 는 :values의 type: 이 되어야 합니다.',
    'mimetypes' => ':attribute 는 :values의 type: 이 되어야 합니다.',
    'min' => [
        'numeric' => ':attribute 는(은) 최소 :min 이상이어야 합니다.',
        'file' => ':attribute 는(은) 최소 :min kb 이상이어야 합니다.',
        'string' => ':attribute 는(은) 최소 :min 문자 이상이어야 합니다.',
        'array' => ':attribute 는(은) 최소 :min 항목 이상이어야 합니다.',
    ],
    'multiple_of' => ':attribute 은 :value 배수 이상이어야 합니다.',
    'not_in' => '선택된 :attribute 은 유효하지 않습니다.',
    'not_regex' => ':attribute 포맷이 잘못 되었습니다.',
    'numeric' => ':attribute 은 숫자여야 합니다.',
    'password' => '비밀번호를 잘못 입력 하셨습니다.',
    'present' => ':attribute 는 필수입니다.',
    'regex' => ':attribute 형식이 잘 못 되었습니다.',
    'required' => ':attribute 필드가 필수입니다.',
    'required_if' => ':other가 :value일 때:attribute 필드는 필수입니다.',
    'required_unless' => ':other가 :values에 있지 않은 경우:attribute 필드는 필수입니다.',
    'required_with' => ':values가 있는 경우:attribute 필드가 필요합니다.',
    'required_with_all' => ':values가 있는 경우:attribute 필드가 필요합니다.',
    'required_without' => ':values가 없는 경우:attribute 필드가 필요합니다.',
    'required_without_all' => ':values가 없는 경우:attribute 필드가 필요합니다.',
    'prohibited' => ':속성 필드가 금지되어 있습니다.',
    'prohibited_if' => ':other가 :value인 경우:attribute 필드가 금지됩니다.',
    'prohibited_unless' => ':other가 :values에 있지 않으면:attribute 필드 사용이 제한됩니다.',
    'same' => ':속성 및 :기타가 일치해야 합니다.',
    'size' => [
        'numeric' => ':attribute 은 :size를 충족해야 합니다.',
        'file' => ':attribute 은 :size kb를 충족해야 합니다.',
        'string' => ':attribute 은 :size 문자수를 충족해야 합니다.',
        'array' => ':attribute에는 :size 항목이 포함되어야 합니다.',
    ],
    'starts_with' => ':attribute 는 다음 중 following: :values으로 시작해야 합니다.',
    'string' => ':attribute 는 유효한 문자열이어야 합니다.',
    'timezone' => ':attribute 는 유효한 영역이어야 합니다.',
    'unique' => ':attribute 는 이미 사용되고 있습니다.',
    'uploaded' => ':attribute 을 업로드 하지 못했습니다.',
    'url' => ':attribute 형식이 잘 못 되었습니다.',
    'uuid' => ':attribute 은 유효한 UUID여야 합니다.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => '맞춤형 메세지',
        ],
        'invalid_currency'      => ':attribute 코드가 잘 못 되었습니다.',
        'invalid_amount'        => ':attribute의 금액이 잘 못 되었습니다.',
        'invalid_extension'     => '사용할 수 없는 파일 확장자입니다.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
