<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    */

    'accepted'             => ':attribute を承認してください。',
    'accepted_if'          => ':other が :value の場合、:attribute を承認してください。',
    'active_url'           => ':attribute は有効なURLである必要があります。',
    'after'                => ':attribute は :date より後の日付である必要があります。',
    'after_or_equal'       => ':attribute は :date 以降の日付である必要があります。',
    'alpha'                => ':attribute は英字のみで構成されている必要があります。',
    'alpha_dash'           => ':attribute は英数字、ダッシュ、アンダースコアのみで構成されている必要があります。',
    'alpha_num'            => ':attribute は英数字のみで構成されている必要があります。',
    'any_of'               => ':attribute の値が無効です。',
    'array'                => ':attribute は配列でなければなりません。',
    'ascii'                => ':attribute は単一バイトの英数字および記号のみで構成されている必要があります。',
    'before'               => ':attribute は :date より前の日付である必要があります。',
    'before_or_equal'      => ':attribute は :date 以前の日付である必要があります。',
    'between'              => [
        'array'   => ':attribute の要素数は :min ～ :max の間である必要があります。',
        'file'    => ':attribute のファイルサイズは :min ～ :max キロバイトの間である必要があります。',
        'numeric' => ':attribute は :min ～ :max の間である必要があります。',
        'string'  => ':attribute は :min ～ :max 文字の間である必要があります。',
    ],
    'boolean'              => ':attribute は true または false でなければなりません。',
    'can'                  => ':attribute の値には許可されていない値が含まれています。',
    'confirmed'            => ':attribute の確認が一致しません。',
    'current_password'     => '現在のパスワードが正しくありません。',
    'date'                 => ':attribute は有効な日付でなければなりません。',
    'date_equals'          => ':attribute は :date と同じ日付でなければなりません。',
    'date_format'          => ':attribute は :format 形式と一致しなければなりません。',
    'decimal'              => ':attribute は小数点以下 :decimal 桁でなければなりません。',
    'declined'             => ':attribute は拒否されなければなりません。',
    'declined_if'          => ':other が :value の場合、:attribute は拒否されなければなりません。',
    'different'            => ':attribute と :other は異なる必要があります。',
    'digits'               => ':attribute は :digits 桁でなければなりません。',
    'digits_between'       => ':attribute は :min ～ :max 桁の間でなければなりません。',
    'dimensions'           => ':attribute の画像サイズが無効です。',
    'distinct'             => ':attribute に重複する値があります。',
    'doesnt_end_with'      => ':attribute は次のいずれかで終わってはいけません: :values。',
    'doesnt_start_with'    => ':attribute は次のいずれかで始まってはいけません: :values。',
    'email'                => ':attribute は有効なメールアドレスでなければなりません。',
    'ends_with'            => ':attribute は次のいずれかで終わらなければなりません: :values。',
    'enum'                 => '選択された :attribute は無効です。',
    'exists'               => '選択された :attribute は存在しません。',
    'extensions'           => ':attribute の拡張子は次のいずれかでなければなりません: :values。',
    'file'                 => ':attribute はファイルでなければなりません。',
    'filled'               => ':attribute は値を持っている必要があります。',
    'gt'                   => [
        'array'   => ':attribute の要素数は :value より多くなければなりません。',
        'file'    => ':attribute のファイルサイズは :value キロバイトより大きくなければなりません。',
        'numeric' => ':attribute は :value より大きくなければなりません。',
        'string'  => ':attribute は :value 文字より多くなければなりません。',
    ],
    'gte'                  => [
        'array'   => ':attribute の要素数は :value 以上でなければなりません。',
        'file'    => ':attribute のファイルサイズは :value キロバイト以上でなければなりません。',
        'numeric' => ':attribute は :value 以上でなければなりません。',
        'string'  => ':attribute は :value 文字以上でなければなりません。',
    ],
    'hex_color'            => ':attribute は有効な16進カラーコードでなければなりません。',
    'image'                => ':attribute は画像でなければなりません。',
    'in'                   => '選択された :attribute は無効です。',
    'in_array'             => ':attribute は :other に存在しなければなりません。',
    'integer'              => ':attribute は整数でなければなりません。',
    'ip'                   => ':attribute は有効なIPアドレスでなければなりません。',
    'ipv4'                 => ':attribute は有効なIPv4アドレスでなければなりません。',
    'ipv6'                 => ':attribute は有効なIPv6アドレスでなければなりません。',
    'json'                 => ':attribute は有効なJSON文字列でなければなりません。',
    'list'                 => ':attribute はリストでなければなりません。',
    'lowercase'            => ':attribute は小文字でなければなりません。',
    'lt'                   => [
        'array'   => ':attribute の要素数は :value より少なくなければなりません。',
        'file'    => ':attribute のファイルサイズは :value キロバイト未満でなければなりません。',
        'numeric' => ':attribute は :value 未満でなければなりません。',
        'string'  => ':attribute は :value 文字未満でなければなりません。',
    ],
    'lte'                  => [
        'array'   => ':attribute の要素数は :value 以下でなければなりません。',
        'file'    => ':attribute のファイルサイズは :value キロバイト以下でなければなりません。',
        'numeric' => ':attribute は :value 以下でなければなりません。',
        'string'  => ':attribute は :value 文字以下でなければなりません。',
    ],
    'mac_address'          => ':attribute は有効なMACアドレスでなければなりません。',
    'max'                  => [
        'array'   => ':attribute の要素数は :max 以下でなければなりません。',
        'file'    => ':attribute のファイルサイズは :max キロバイト以下でなければなりません。',
        'numeric' => ':attribute は :max 以下でなければなりません。',
        'string'  => ':attribute は :max 文字以下でなければなりません。',
    ],
    'max_digits'           => ':attribute は最大 :max 桁でなければなりません。',
    'mimes'                => ':attribute のファイルタイプは :values のいずれかでなければなりません。',
    'mimetypes'            => ':attribute のファイルタイプは :values のいずれかでなければなりません。',
    'min'                  => [
        'array'   => ':attribute の要素数は最低 :min 必要です。',
        'file'    => ':attribute のファイルサイズは最低 :min キロバイト必要です。',
        'numeric' => ':attribute は最低 :min 必要です。',
        'string'  => ':attribute は最低 :min 文字必要です。',
    ],
    'min_digits'           => ':attribute は最低 :min 桁でなければなりません。',
    'missing'              => ':attribute は存在していてはいけません。',
    'missing_if'           => ':other が :value の場合、:attribute は存在していてはいけません。',
    'missing_unless'       => ':other が :value でない限り、:attribute は存在していてはいけません。',
    'missing_with'         => ':values が存在する場合、:attribute は存在していてはいけません。',
    'missing_with_all'     => ':values が存在する場合、:attribute は存在していてはいけません。',
    'multiple_of'          => ':attribute は :value の倍数でなければなりません。',
    'not_in'               => '選択された :attribute は無効です。',
    'not_regex'            => ':attribute の形式が無効です。',
    'numeric'              => ':attribute は数値でなければなりません。',
    'password'             => [
        'letters'       => ':attribute は少なくとも1文字の英字を含める必要があります。',
        'mixed'         => ':attribute は少なくとも1文字の大文字と1文字の小文字を含める必要があります。',
        'numbers'       => ':attribute は少なくとも1つの数字を含める必要があります。',
        'symbols'       => ':attribute は少なくとも1つの記号を含める必要があります。',
        'uncompromised' => '提供された :attribute はデータ漏洩に含まれています。別の :attribute を選択してください。',
    ],
    'present'              => ':attribute は存在していなければなりません。',
    'present_if'           => ':values が存在する場合、:attribute は存在していなければなりません。',
    'present_unless'       => ':other が :value でない限り、:attribute は存在していなければなりません。',
    'present_with'         => ':values が存在する場合、:attribute は存在していなければなりません。',
    'present_with_all'     => ':values が存在する場合、:attribute は存在していなければなりません。',
    'prohibited'           => ':attribute は禁止されています。',
    'prohibited_if'        => ':other が :value の場合、:attribute は禁止されています。',
    'prohibited_if_accepted'   => ':other が承認されている場合、:attribute は禁止されています。',
    'prohibited_if_declined'   => ':other が拒否されている場合、:attribute は禁止されています。',
    'prohibited_unless'    => ':other が :values に含まれていない限り、:attribute は禁止されています。',
    'prohibits'            => ':attribute は :other の存在を禁止します。',
    'regex'                => ':attribute の形式が無効です。',
    'required'             => ':attribute は必須です。',
    'required_array_keys'  => ':attribute は :values の項目を含んでいる必要があります。',
    'required_if'          => ':other が :value の場合、:attribute は必須です。',
    'required_if_accepted' => ':other が承認されている場合、:attribute は必須です。',
    'required_if_declined' => ':other が拒否されている場合、:attribute は必須です。',
    'required_unless'      => ':other が :values に含まれていない限り、:attribute は必須です。',
    'required_with'        => ':values が存在する場合、:attribute は必須です。',
    'required_with_all'    => ':values が存在する場合、:attribute は必須です。',
    'required_without'     => ':values が存在しない場合、:attribute は必須です。',
    'required_without_all' => ':values が存在しない場合、:attribute は必須です。',
    'same'                 => ':attribute と :other は同じでなければなりません。',
    'size'                 => [
        'array'   => ':attribute の要素数は :size でなければなりません。',
        'file'    => ':attribute のファイルサイズは :size キロバイトでなければなりません。',
        'numeric' => ':attribute は :size でなければなりません。',
        'string'  => ':attribute は :size 文字でなければなりません。',
    ],
    'starts_with'          => ':attribute は次のいずれかで始まらなければなりません: :values。',
    'string'               => ':attribute は文字列でなければなりません。',
    'timezone'             => ':attribute は有効なタイムゾーンでなければなりません。',
    'unique'               => ':attribute は既に存在しています。',
    'uploaded'             => ':attribute のアップロードに失敗しました。',
    'uppercase'            => ':attribute は大文字でなければなりません。',
    'url'                  => ':attribute は有効なURLでなければなりません。',
    'ulid'                 => ':attribute は有効なULIDでなければなりません。',
    'uuid'                 => ':attribute は有効なUUIDでなければなりません。',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    */
    'custom' => [
        'attribute-name' => [
            'rule-name' => 'カスタムメッセージ',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    */
    'attributes' => [
        // 'email' => 'メールアドレス',
        // 'password' => 'パスワード',
        // 必要に応じて属性名を日本語化してください
    ],

];
