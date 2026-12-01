<?php

return [
    // Read .env only in config files so `php artisan config:cache` works reliably.
    'mysqldump_binary' => env('MYSQLDUMP_BINARY', 'mysqldump'),
    'timeout' => (int) env('DATABASE_BACKUP_TIMEOUT', 300),
];
