<?php
/**
 * Database settings. Copy this file to config.php and fill in your values.
 * config.php is git-ignored so real credentials are never committed.
 */
return [
    'host'     => getenv('DB_HOST') ?: 'localhost',
    'user'     => getenv('DB_USER') ?: 'cafeteria_app',
    'password' => getenv('DB_PASSWORD') ?: '',
    'database' => getenv('DB_NAME') ?: 'zc_cafetria',
];
