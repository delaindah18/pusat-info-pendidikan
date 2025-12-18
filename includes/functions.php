<?php
/**
 * functions.php - Kumpulan fungsi helper untuk semua halaman
 * File ini harus di-include di setiap halaman yang membutuhkan fungsi helper
 */

// Cegah akses langsung
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    die('Access denied');
}

/**
 * Sanitize input data untuk mencegah XSS
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    return $input;
}

/**
 * Format tanggal menjadi format Indonesia
 */
function formatDate($date_string, $include_time = false) {
    // Cek jika tanggal kosong
    if (empty($date_string) || $date_string == '0000-00-00' || $date_string == '0000-00-00 00:00:00') {
        return '-';
    }
    
    // Coba parsing tanggal
    $timestamp = strtotime($date_string);
    if ($timestamp === false) {
        return $date_string; // Kembalikan asli jika gagal
    }
    
    // Array bulan Indonesia
    $bulan_indonesia = array(
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    );
    
    $tanggal = date('d', $timestamp);
    $bulan = $bulan_indonesia[date('n', $timestamp)];
    $tahun = date('Y', $timestamp);
    
    if ($include_time) {
        $waktu = date('H:i', $timestamp);
        return $tanggal . ' ' . $bulan . ' ' . $tahun . ' - ' . $waktu;
    }
    
    return $tanggal . ' ' . $bulan . ' ' . $tahun;
}

/**
 * Membuat excerpt dari teks
 */
function getExcerpt($text, $max_length = 150) {
    // Bersihkan dari tag HTML
    $text = strip_tags($text);
    
    // Hapus multiple spaces dan newlines
    $text = preg_replace('/\s+/', ' ', $text);
    $text = trim($text);
    
    // Jika teks lebih pendek dari panjang maksimal
    if (strlen($text) <= $max_length) {
        return $text;
    }
    
    // Potong teks
    $excerpt = substr($text, 0, $max_length);
    
    // Cari posisi spasi terakhir untuk menghindari potongan kata
    $last_space = strrpos($excerpt, ' ');
    
    if ($last_space !== false) {
        $excerpt = substr($excerpt, 0, $last_space);
    }
    
    return $excerpt . '...';
}

/**
 * Get category icon
 */
function getCategoryIcon($category) {
    $icons = [
        'pengumuman' => '<i class="fas fa-bullhorn"></i>',
        'akademik' => '<i class="fas fa-book"></i>',
        'beasiswa' => '<i class="fas fa-graduation-cap"></i>',
        'event' => '<i class="fas fa-calendar-alt"></i>',
        'non-akademik' => '<i class="fas fa-futbol"></i>'
    ];
    
    return $icons[$category] ?? '<i class="fas fa-info-circle"></i>';
}