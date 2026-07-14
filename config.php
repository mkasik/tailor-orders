<?php
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'tailororders');
define('DB_USER', getenv('DB_USER') ?: 'your_db_user');
define('DB_PASS', getenv('DB_PASS') ?: 'your_db_password');
define('SITE_URL', '/tools/tailor-orders');
define('SITE_NAME', 'Atelier Orders');
define('TIMEZONE', 'Asia/Dhaka');

date_default_timezone_set(TIMEZONE);
