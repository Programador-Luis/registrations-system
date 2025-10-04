<?php

declare(strict_types=1);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'registration_system');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application configuration
define('APP_NAME', 'Sistema de Inscripciones Escolares');
define('APP_URL', 'http://localhost/registrations-system');
define('APP_ENV', 'development'); // development, production

// Session configuration
define('SESSION_LIFETIME', 90 * 60); // 90 minutes in seconds

// Timezone
date_default_timezone_set('America/Caracas');

// Error display in development
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

