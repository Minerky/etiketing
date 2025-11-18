<?php
// Database configuration for Rezky Eticketing (XAMPP default)
// Ubah sesuai kredensial Anda jika perlu.

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
// Database name with hyphen is allowed in MySQL. Here we use the exact name provided.
define('DB_NAME', getenv('DB_NAME') ?: 'Rezky-Etiketing');

// Base URL (optional), sesuaikan jika di subfolder berbeda
// contoh: 'http://localhost/Rezky-Etiketing/'
$BASE_URL = (function(){
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $path = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/') . '/';
    return $scheme . '://' . $host . $path;
})();
