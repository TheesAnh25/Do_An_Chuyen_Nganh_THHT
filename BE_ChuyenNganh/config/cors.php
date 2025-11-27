<?php

return [
    // Cho phép cả api và chat
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'chat/*'],

    'allowed_methods' => ['*'],

    // --- SỬA DÒNG NÀY ---
    // Đổi thành '*' để chấp nhận 5173, 5174, 5175... đều được hết
    'allowed_origins' => ['*'],
    // --------------------

    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => true,
];
