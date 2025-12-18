<?php
session_start();
require_once '../../config/config.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit();
}

// Cek apakah ada parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php?error=ID prestasi tidak valid');
    exit();
}

$id = (int)$_GET['id'];

try {
    // Ambil data prestasi untuk mendapatkan nama file
    $query = "SELECT * FROM prestasi WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        header('Location: index.php?error=Prestasi tidak ditemukan');
        exit();
    }
    
    $prestasi = $stmt->fetch(PDO::FETCH_ASSOC);
    $fileName = $prestasi['gambar'];
    $filePath = '../../assets/uploads/prestasi/' . $fileName;
    
    // Hapus dari database
    $deleteQuery = "DELETE FROM prestasi WHERE id = :id";
    $deleteStmt = $db->prepare($deleteQuery);
    $deleteStmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    if ($deleteStmt->execute()) {
        // Hapus file fisik
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        header('Location: index.php?success=Prestasi "' . htmlspecialchars($prestasi['judul']) . '" berhasil dihapus');
    } else {
        header('Location: index.php?error=Gagal menghapus prestasi');
    }
    
} catch(PDOException $e) {
    header('Location: index.php?error=' . urlencode($e->getMessage()));
}
exit();
?>