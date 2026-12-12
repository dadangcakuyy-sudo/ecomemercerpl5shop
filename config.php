<?php
// ====== KONFIGURASI ======
define('DB_HOST', 'localhost');
define('DB_NAME', 'toko_online');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', '/ecomemercerpl5shop');   // ubah sesuai nama folder di htdocs
define('APP_NAME', 'TokoKu');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
date_default_timezone_set('Asia/Jakarta');
