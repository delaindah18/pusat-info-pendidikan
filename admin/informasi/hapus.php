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
    header('Location: index.php?error=ID informasi tidak valid');
    exit();
}

$id = (int)$_GET['id'];

try {
    // Ambil data informasi untuk mendapatkan nama file
    $query = "SELECT * FROM informasi WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        header('Location: index.php?error=Informasi tidak ditemukan');
        exit();
    }
    
    $informasi = $stmt->fetch(PDO::FETCH_ASSOC);
    $fileName = $informasi['file'];
    
    // Hapus dari database
    $deleteQuery = "DELETE FROM informasi WHERE id = :id";
    $deleteStmt = $db->prepare($deleteQuery);
    $deleteStmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    if ($deleteStmt->execute()) {
        // Hapus file fisik jika ada
        if (!empty($fileName)) {
            $filePath = '../../assets/uploads/informasi/' . $fileName;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        header('Location: index.php?success=Informasi "' . htmlspecialchars($informasi['judul']) . '" berhasil dihapus');
    } else {
        header('Location: index.php?error=Gagal menghapus informasi');
    }
    
} catch(PDOException $e) {
    header('Location: index.php?error=' . urlencode($e->getMessage()));
}
exit();
?>