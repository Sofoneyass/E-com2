<?php
// config.php - Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecommerce');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application settings
define('SITE_NAME', 'Luminova Ecommerce');
define('BASE_URL', 'http://localhost/ecommerce');

// File upload paths
define('UPLOAD_PATH', __DIR__ . '/uploads/');
define('PRODUCT_IMAGE_PATH', UPLOAD_PATH . 'products/');
define('AD_IMAGE_PATH', UPLOAD_PATH . 'ads/');
define('CATEGORY_IMAGE_PATH', UPLOAD_PATH . 'categories/');
?>