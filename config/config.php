<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

define('BASE_URL', 'http://localhost/pusat-info-pendidikan/');
define('SITE_NAME', 'Pusat Informasi Pendidikan Desa Ofa Padang Mahondang');
define('SITE_DESCRIPTION', 'Portal informasi pendidikan terpadu untuk masyarakat Desa Ofa Padang Mahondang');
define('SITE_AUTHOR', 'Tim Pengembang Desa');

// Database configuration
require_once 'database.php';
$database = new Database();
$db = $database->getConnection();
?>