<?php
session_start();
require_once '../../config/config.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit();
}

// Cek ID berita
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php?error=ID berita tidak valid');
    exit();
}

$id = (int)$_GET['id'];

try {
    // Ambil data berita untuk menghapus gambar
    $query = "SELECT gambar FROM berita WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $berita = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($berita) {
        // Hapus gambar jika ada
        if (!empty($berita['gambar'])) {
            $file_path = '../../assets/uploads/berita/' . $berita['gambar'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        // Hapus berita dari database
        $deleteQuery = "DELETE FROM berita WHERE id = :id";
        $deleteStmt = $db->prepare($deleteQuery);
        $deleteStmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($deleteStmt->execute()) {
            header('Location: index.php?success=Berita berhasil dihapus');
        } else {
            header('Location: index.php?error=Gagal menghapus berita');
        }
    } else {
        header('Location: index.php?error=Berita tidak ditemukan');
    }
} catch (PDOException $e) {
    header('Location: index.php?error=Error: ' . urlencode($e->getMessage()));
}
exit();
?>