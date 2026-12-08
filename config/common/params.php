<?php

declare(strict_types=1);

return [
    'application' => require __DIR__ . '/application.php',

    'yiisoft/aliases' => [
        'aliases' => require __DIR__ . '/aliases.php',
    ],

    'doctrine' => [
        'isDevMode' => false,
        'connection' => [
            'driver' => 'pdo_mysql',
            //'host' => 'mysql',
            'user' => 'mysite',
            'password' => 'secret',
            'dbname' => 'mysite',
        ],
    ],
];
