<?php
/**
 * Harbour Health Hub — Database Configuration
 * Defaults suit XAMPP/MAMP/Laragon (MySQL on localhost, user root, blank password).
 * Docker (docker-compose.yml) overrides them with environment variables.
 */

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'harbour_health_hub');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : ''); // MAMP default is 'root'
define('DB_CHARSET', 'utf8mb4');

// Site base URL (no trailing slash)
define('SITE_URL', 'http://localhost/harbour-health-hub');

// Contact email (enquiries sent here)
define('CONTACT_EMAIL', 'info@harbourhealthhub.com.au');
