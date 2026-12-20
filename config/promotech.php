<?php

declare(strict_types=1);

return [
    // First admin user, read by AdminUserSeeder. Set both in .env for production.
    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
