<?php
return [

    'map' => [
        'mensest' => [
            'chatwork' => \Log_Projects_Mensest_ChatworkHandler::class,
            // 'telegram' => \Log_Projects_Mensest_TelegramHandler::class,
        ],
        'menvani' => [
            'chatwork' => \Log_Projects_Menvani_ChatworkHandler::class,
            // 'telegram' => \Log_Projects_Vanila_TelegramHandler::class,
        ],
    ],

    'projects' => [
        'mensest' => [
            'telegram' => [
                'bot_token' => 'TOKEN_B',
                'chat_id'   => 'CHAT_B',
            ],
            'chatwork' => [
                'api_token' => 'beb96dad9bac5c0ff5d8661820a519a8',
                'room_id'   => '411327904',
            ],
        ],
        'menvani' => [
            'telegram' => [
                'bot_token' => 'TOKEN_B',
                'chat_id'   => 'CHAT_B',
            ],
            'chatwork' => [
                'api_token' => '15cef7f1e1700feb35c5f328b07732ef',
                'room_id'   => '420574805',
            ],
        ],
    ],
];
