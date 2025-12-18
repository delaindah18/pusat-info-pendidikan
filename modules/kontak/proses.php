<?php
require_once '../../config/config.php';

// Cek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi input
    $errors = [];
    
    // Sanitize input - PERBAIKAN DI SINI
    $nama = isset($_POST['nama']) ? htmlspecialchars(trim($_POST['nama']), ENT_QUOTES, 'UTF-8') : '';
    $email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $subjek = isset($_POST['subjek']) ? htmlspecialchars(trim($_POST['subjek']), ENT_QUOTES, 'UTF-8') : '';
    $pesan = isset($_POST['pesan']) ? htmlspecialchars(trim($_POST['pesan']), ENT_QUOTES, 'UTF-8') : '';
    
    // Validasi
    if (empty($nama)) {
        $errors[] = "Nama wajib diisi";
    }
    
    if (empty($email)) {
        $errors[] = "Email wajib diisi";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid";
    }
    
    if (empty($subjek)) {
        $errors[] = "Subjek wajib diisi";
    }
    
    if (empty($pesan)) {
        $errors[] = "Pesan wajib diisi";
    }
    
    // Jika tidak ada error, simpan ke database
    if (empty($errors)) {
        try {
            $query = "INSERT INTO kontak (nama, email, subjek, pesan, tanggal, status) 
                     VALUES (:nama, :email, :subjek, :pesan, NOW(), 'unread')";
            
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(':nama', $nama);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':subjek', $subjek);
            $stmt->bindParam(':pesan', $pesan);
            
            if ($stmt->execute()) {
                // Redirect dengan pesan sukses
                header('Location: ../../kontak.php?status=success&message=Pesan berhasil dikirim. Terima kasih atas kontribusi Anda!');
                exit();
            } else {
                header('Location: ../../kontak.php?status=error&message=Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.');
                exit();
            }
            
        } catch(PDOException $e) {
            header('Location: ../../kontak.php?status=error&message=' . urlencode("Error: " . $e->getMessage()));
            exit();
        }
    } else {
        // Tampilkan error dengan redirect
        $error_message = implode("\\n", $errors);
        header('Location: ../../kontak.php?status=error&message=' . urlencode($error_message));
        exit();
    }
} else {
    header('Location: ../../kontak.php?status=error&message=Akses tidak diizinkan');
    exit();
}

// Fungsi untuk mengirim email notifikasi (opsional)
function sendEmailNotification($nama, $email, $subjek, $pesan) {
    $to = "info@pendidikan-desa.id";
    $subject = "Pesan Baru dari $nama - $subjek";
    $message = "
    <html>
    <head>
        <title>Pesan Baru dari Website</title>
    </head>
    <body>
        <h2>Pesan Baru dari Website Pendidikan Desa</h2>
        <p><strong>Nama:</strong> $nama</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Subjek:</strong> $subjek</p>
        <p><strong>Pesan:</strong></p>
        <p>$pesan</p>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: $nama <$email>" . "\r\n";
    $headers .= "Reply-To: $email" . "\r\n";
    
    return mail($to, $subject, $message, $headers);
}
?>