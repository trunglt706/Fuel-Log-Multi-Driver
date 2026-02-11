<?php
return [

    'map' => [
        'mensest' => [
            'chatwork' => \Log_Projects_Mensest_ChatworkHandler::class,
            // 'telegram' => \Log_Projects_Mensest_TelegramHandler::class,
        ],
        'vanila' => [
            'chatwork' => \Log_Projects_Vanila_ChatworkHandler::class,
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
        'vanila' => [
            'telegram' => [
                'bot_token' => 'TOKEN_B',
                'chat_id'   => 'CHAT_B',
            ],
            'chatwork' => [
                'api_token' => 'beb96dad9bac5c0ff5d8661820a519a8',
                'room_id'   => '411327904',
            ],
        ],
    ],
];
