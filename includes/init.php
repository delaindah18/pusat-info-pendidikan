<?php
/**
 * init.php - File inisialisasi yang HARUS di-include di setiap halaman
 * File ini akan meng-handle semua dependencies
 */

// Cek jika sudah di-include
if (defined('INIT_LOADED')) {
    return;
}

define('INIT_LOADED', true);

// 1. Load config
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config/config.php';
}

// 2. Load functions dengan fallback
if (!function_exists('sanitize')) {
    $functions_file = __DIR__ . '/functions.php';
    if (file_exists($functions_file)) {
        require_once $functions_file;
    } else {
        // Fallback functions
        function sanitize($data) {
            if (is_array($data)) {
                return array_map('sanitize', $data);
            }
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
            return $data;
        }
        
        function formatDate($date) {
            if (empty($date) || $date == '0000-00-00') {
                return '-';
            }
            
            $timestamp = strtotime($date);
            if ($timestamp === false) {
                return $date;
            }
            
            $bulan = [
                1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            
            $tgl = date('d', $timestamp);
            $bln = $bulan[date('n', $timestamp)];
            $thn = date('Y', $timestamp);
            
            return $tgl . ' ' . $bln . ' ' . $thn;
        }
        
        function getExcerpt($text, $length = 150) {
            $text = strip_tags($text);
            if (strlen($text) <= $length) {
                return $text;
            }
            $excerpt = substr($text, 0, $length);
            $lastSpace = strrpos($excerpt, ' ');
            if ($lastSpace !== false) {
                $excerpt = substr($excerpt, 0, $lastSpace);
            }
            return $excerpt . '...';
        }
    }
}

// 3. Auto-sanitize GET parameters
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET)) {
    foreach ($_GET as $key => $value) {
        $_GET[$key] = sanitize($value);
    }
}
?>