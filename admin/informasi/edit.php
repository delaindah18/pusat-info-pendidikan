<?php
session_start();
require_once '../../config/config.php';

// ========== TAMBAHKAN FUNGSI SANITIZE JIKA BELUM ADA ==========
if (!function_exists('sanitize')) {
    function sanitize($data) {
        if (is_array($data)) {
            return array_map('sanitize', $data);
        }
        
        if ($data === null) {
            return '';
        }
        
        // Hapus spasi di awal dan akhir
        $data = trim($data);
        
        // Hapus backslashes
        $data = stripslashes($data);
        
        // Konversi karakter khusus ke HTML entities
        $data = htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        return $data;
    }
}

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
$page_title = "Edit Informasi";
$error = '';
$success = '';

// Ambil data informasi
try {
    $query = "SELECT * FROM informasi WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        header('Location: index.php?error=Informasi tidak ditemukan');
        exit();
    }
    
    $informasi = $stmt->fetch(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $error = "Error: " . $e->getMessage();
}

// Proses update form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitasi input
    $judul = isset($_POST['judul']) ? sanitize($_POST['judul']) : '';
    $konten = isset($_POST['konten']) ? $_POST['konten'] : ''; // Konten HTML
    $kategori = isset($_POST['kategori']) ? sanitize($_POST['kategori']) : '';
    $status = isset($_POST['status']) ? sanitize($_POST['status']) : 'active';
    $tanggal = isset($_POST['tanggal']) ? sanitize($_POST['tanggal']) : date('Y-m-d');
    $file_lama = $informasi['file'];
    
    // Validasi
    $errors = [];
    
    if (empty($judul)) {
        $errors[] = "Judul tidak boleh kosong";
    }
    
    if (empty($konten)) {
        $errors[] = "Konten tidak boleh kosong";
    }
    
    if (empty($kategori)) {
        $errors[] = "Kategori harus dipilih";
    }
    
    if (empty($errors)) {
        // Handle file upload jika ada file baru
        $fileName = $file_lama;
        if (isset($_FILES['file']) && $_FILES['file']['error'] != UPLOAD_ERR_NO_FILE) {
            $uploadDir = '../../assets/uploads/informasi/';
            
            // Generate nama file unik
            $fileExt = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
            $fileName = 'informasi_' . time() . '_' . uniqid() . '.' . strtolower($fileExt);
            $filePath = $uploadDir . $fileName;
            
            // Validasi file (hanya PDF)
            $allowedTypes = ['pdf'];
            $maxSize = 10 * 1024 * 1024; // 10MB
            
            if ($_FILES['file']['size'] > $maxSize) {
                $errors[] = "Ukuran file terlalu besar. Maksimal 10MB.";
            } elseif (!in_array(strtolower($fileExt), $allowedTypes)) {
                $errors[] = "Format file tidak didukung. Hanya PDF yang diperbolehkan.";
            } elseif (move_uploaded_file($_FILES['file']['tmp_name'], $filePath)) {
                // Hapus file lama jika ada dan bukan file default
                if (!empty($file_lama)) {
                    $oldFilePath = $uploadDir . $file_lama;
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
            } else {
                $errors[] = "Gagal mengupload file. Pastikan folder uploads memiliki permission yang tepat.";
            }
        }
        
        if (empty($errors)) {
            try {
                // Update ke database
                $updateQuery = "UPDATE informasi SET judul = :judul, konten = :konten, 
                               kategori = :kategori, status = :status, file = :file, 
                               tanggal = :tanggal WHERE id = :id";
                
                $stmt = $db->prepare($updateQuery);
                $stmt->bindParam(':judul', $judul);
                $stmt->bindParam(':konten', $konten);
                $stmt->bindParam(':kategori', $kategori);
                $stmt->bindParam(':status', $status);
                $stmt->bindParam(':file', $fileName);
                $stmt->bindParam(':tanggal', $tanggal);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                
                if ($stmt->execute()) {
                    $success = "Informasi berhasil diperbarui";
                    // Refresh data
                    $query = "SELECT * FROM informasi WHERE id = :id";
                    $refreshStmt = $db->prepare($query);
                    $refreshStmt->bindParam(':id', $id, PDO::PARAM_INT);
                    $refreshStmt->execute();
                    $informasi = $refreshStmt->fetch(PDO::FETCH_ASSOC);
                } else {
                    $errors[] = "Gagal memperbarui data";
                }
                
            } catch(PDOException $e) {
                $errors[] = "Error: " . $e->getMessage();
            }
        }
    }
    
    if (!empty($errors)) {
        $error = implode("<br>", $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fb;
            color: #333;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        /* Header */
        .header {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 1.6rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .back-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            transition: background 0.3s;
        }
        
        .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        /* Form Container */
        .form-container {
            padding: 30px;
        }
        
        /* Current File Info */
        .current-file {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid #eaeaea;
        }
        
        .current-file h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .current-file-info {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .file-preview {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 15px;
            background: white;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        
        .file-preview i {
            color: var(--danger-color);
            font-size: 1.5rem;
        }
        
        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background-color: #d4edda;
            border-left: 4px solid var(--success-color);
            color: #155724;
        }
        
        .alert-error {
            background-color: #f8d7da;
            border-left: 4px solid var(--danger-color);
            color: #721c24;
        }
        
        .alert i {
            font-size: 1.2rem;
        }
        
        /* Form Styling */
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--primary-color);
            font-size: 0.95rem;
        }
        
        .form-group label.required:after {
            content: " *";
            color: var(--danger-color);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        textarea.form-control {
            min-height: 200px;
            resize: vertical;
            line-height: 1.6;
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23333' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 15px;
            padding-right: 40px;
        }
        
        /* Formatting Tools */
        .format-tools {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-bottom: 10px;
            padding: 10px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .format-btn {
            padding: 8px 12px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s;
        }
        
        .format-btn:hover {
            background: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
        }
        
        /* Kategori Options */
        .kategori-options {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }
        
        .kategori-option {
            position: relative;
        }
        
        .kategori-option input[type="radio"] {
            display: none;
        }
        
        .kategori-option label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
            gap: 8px;
        }
        
        .kategori-option label i {
            font-size: 1.2rem;
        }
        
        .kategori-option input[type="radio"]:checked + label {
            border-color: var(--secondary-color);
            background: #f0f8ff;
            color: var(--secondary-color);
            font-weight: 600;
        }
        
        /* Status Options */
        .status-options {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }
        
        .status-option {
            position: relative;
        }
        
        .status-option input[type="radio"] {
            display: none;
        }
        
        .status-option label {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: 2px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .status-option input[type="radio"]:checked + label {
            border-color: var(--success-color);
            background: #e8f5e9;
            color: var(--success-color);
            font-weight: 600;
        }
        
        .status-inactive input[type="radio"]:checked + label {
            border-color: var(--danger-color);
            background: #ffebee;
            color: var(--danger-color);
        }
        
        /* Date Picker */
        .date-picker-container {
            position: relative;
        }
        
        .date-picker-container .form-control {
            padding-right: 40px;
        }
        
        .date-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            pointer-events: none;
        }
        
        /* File Upload */
        .file-upload {
            position: relative;
            overflow: hidden;
        }
        
        .file-upload-input {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }
        
        .file-upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 25px 20px;
            border: 2px dashed #ddd;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #fafafa;
        }
        
        .file-upload-label:hover {
            border-color: var(--secondary-color);
            background: #f0f8ff;
        }
        
        .file-upload-label i {
            font-size: 2.5rem;
            color: var(--danger-color);
            margin-bottom: 10px;
        }
        
        .file-upload-label span {
            font-size: 0.95rem;
            color: #666;
        }
        
        .file-upload-label small {
            color: #999;
            margin-top: 6px;
            font-size: 0.8rem;
        }
        
        /* File Info */
        .new-file-info {
            margin-top: 10px;
            font-size: 0.9rem;
            color: #666;
        }
        
        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #eee;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .btn-update {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
        }
        
        .btn-update:hover {
            background: linear-gradient(135deg, #e67e22, #d35400);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 126, 34, 0.3);
        }
        
        .btn-reset {
            background: #6c757d;
            color: white;
        }
        
        .btn-reset:hover {
            background: #5a6268;
        }
        
        .btn-cancel {
            background: transparent;
            color: #666;
            border: 1px solid #ddd;
        }
        
        .btn-cancel:hover {
            background: #f8f9fa;
            border-color: #ccc;
        }
        
        .btn-delete {
            background: var(--danger-color);
            color: white;
        }
        
        .btn-delete:hover {
            background: #c0392b;
        }
        
        /* Character Counter */
        .char-counter {
            text-align: right;
            font-size: 0.8rem;
            color: #999;
            margin-top: 5px;
        }
        
        .char-counter.near-limit {
            color: var(--warning-color);
        }
        
        .char-counter.over-limit {
            color: var(--danger-color);
            font-weight: bold;
        }
        
        /* Help Text */
        .help-text {
            font-size: 0.85rem;
            color: #666;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .help-text i {
            color: var(--secondary-color);
        }
        
        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        
        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid var(--secondary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Preview Container */
        .preview-container {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-top: 10px;
            display: none;
        }
        
        .preview-container h4 {
            color: var(--primary-color);
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #ddd;
        }
        
        .preview-content {
            max-height: 200px;
            overflow-y: auto;
            font-size: 0.9rem;
            line-height: 1.6;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                margin: 10px;
                border-radius: 8px;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
                padding: 20px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .kategori-options {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .status-options {
                flex-direction: column;
                gap: 10px;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 15px;
            }
            
            .form-actions > div {
                display: flex;
                flex-direction: column;
                gap: 10px;
                width: 100%;
            }
            
            .form-actions .btn {
                width: 100%;
            }
            
            .format-tools {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-edit"></i> Edit Informasi</h1>
            <a href="index.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali ke Informasi
            </a>
        </div>
        
        <!-- Form Container -->
        <div class="form-container">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Berhasil!</strong> <?php echo htmlspecialchars($success); ?>
                        <br>
                        <small>Perubahan telah disimpan.</small>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <strong>Gagal!</strong> <?php echo htmlspecialchars($error); ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Current File Info -->
            <?php if (!empty($informasi['file'])): ?>
                <div class="current-file">
                    <h3><i class="fas fa-file-pdf"></i> File Saat Ini</h3>
                    <div class="current-file-info">
                        <div class="file-preview">
                            <i class="fas fa-file-pdf"></i>
                            <div>
                                <strong>File PDF</strong><br>
                                <small><?php echo htmlspecialchars($informasi['file']); ?></small>
                            </div>
                        </div>
                        <a href="../../assets/uploads/informasi/<?php echo htmlspecialchars($informasi['file']); ?>" 
                           target="_blank" 
                           class="btn-cancel" 
                           style="padding: 8px 15px;">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                </div>
            <?php endif; ?>
            
            <form action="" method="POST" enctype="multipart/form-data" id="editForm">
                <!-- Judul -->
                <div class="form-group">
                    <label for="judul" class="required">Judul Informasi</label>
                    <input type="text" 
                           id="judul" 
                           name="judul" 
                           class="form-control" 
                           value="<?php echo htmlspecialchars($informasi['judul']); ?>"
                           placeholder="Contoh: Jadwal Ujian Semester Ganjil 2024"
                           maxlength="200"
                           required>
                    <div class="char-counter" id="judul-counter">
                        <?php echo strlen($informasi['judul']); ?>/200 karakter
                    </div>
                </div>
                
                <!-- Konten -->
                <div class="form-group">
                    <label for="konten" class="required">Konten Informasi</label>
                    
                    <!-- Formatting Tools -->
                    <div class="format-tools">
                        <button type="button" class="format-btn" onclick="formatText('bold')">
                            <i class="fas fa-bold"></i> Tebal
                        </button>
                        <button type="button" class="format-btn" onclick="formatText('italic')">
                            <i class="fas fa-italic"></i> Miring
                        </button>
                        <button type="button" class="format-btn" onclick="formatText('underline')">
                            <i class="fas fa-underline"></i> Garis Bawah
                        </button>
                        <button type="button" class="format-btn" onclick="insertBullet()">
                            <i class="fas fa-list-ul"></i> Daftar
                        </button>
                        <button type="button" class="format-btn" onclick="insertNumber()">
                            <i class="fas fa-list-ol"></i> Nomor
                        </button>
                        <button type="button" class="format-btn" onclick="insertLink()">
                            <i class="fas fa-link"></i> Link
                        </button>
                        <button type="button" class="format-btn" onclick="showPreview()">
                            <i class="fas fa-eye"></i> Preview
                        </button>
                    </div>
                    
                    <textarea id="konten" 
                              name="konten" 
                              class="form-control" 
                              placeholder="Tulis konten informasi di sini..."
                              rows="12"
                              maxlength="5000"
                              oninput="updateCharCounter(this, 'konten-counter', 5000)"
                              required><?php echo htmlspecialchars($informasi['konten']); ?></textarea>
                    
                    <div class="char-counter" id="konten-counter">
                        <?php echo strlen($informasi['konten']); ?>/5000 karakter
                    </div>
                    
                    <!-- Preview Container -->
                    <div class="preview-container" id="previewContainer">
                        <h4>Preview Konten:</h4>
                        <div class="preview-content" id="previewContent"></div>
                    </div>
                </div>
                
                <!-- Kategori -->
                <div class="form-group">
                    <label class="required">Kategori Informasi</label>
                    <div class="kategori-options">
                        <div class="kategori-option">
                            <input type="radio" id="kategori-pengumuman" name="kategori" value="pengumuman" <?php echo $informasi['kategori'] === 'pengumuman' ? 'checked' : ''; ?> required>
                            <label for="kategori-pengumuman">
                                <i class="fas fa-bullhorn"></i> Pengumuman
                            </label>
                        </div>
                        <div class="kategori-option">
                            <input type="radio" id="kategori-akademik" name="kategori" value="akademik" <?php echo $informasi['kategori'] === 'akademik' ? 'checked' : ''; ?>>
                            <label for="kategori-akademik">
                                <i class="fas fa-graduation-cap"></i> Akademik
                            </label>
                        </div>
                        <div class="kategori-option">
                            <input type="radio" id="kategori-beasiswa" name="kategori" value="beasiswa" <?php echo $informasi['kategori'] === 'beasiswa' ? 'checked' : ''; ?>>
                            <label for="kategori-beasiswa">
                                <i class="fas fa-hand-holding-usd"></i> Beasiswa
                            </label>
                        </div>
                        <div class="kategori-option">
                            <input type="radio" id="kategori-event" name="kategori" value="event" <?php echo $informasi['kategori'] === 'event' ? 'checked' : ''; ?>>
                            <label for="kategori-event">
                                <i class="fas fa-calendar-alt"></i> Event
                            </label>
                        </div>
                        <div class="kategori-option">
                            <input type="radio" id="kategori-non-akademik" name="kategori" value="non-akademik" <?php echo $informasi['kategori'] === 'non-akademik' ? 'checked' : ''; ?>>
                            <label for="kategori-non-akademik">
                                <i class="fas fa-users"></i> Non-Akademik
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Status -->
                <div class="form-group">
                    <label class="required">Status Informasi</label>
                    <div class="status-options">
                        <div class="status-option">
                            <input type="radio" id="status-active" name="status" value="active" <?php echo $informasi['status'] === 'active' ? 'checked' : ''; ?> required>
                            <label for="status-active">
                                <i class="fas fa-check-circle"></i> Aktif (Ditampilkan)
                            </label>
                        </div>
                        <div class="status-option status-inactive">
                            <input type="radio" id="status-inactive" name="status" value="inactive" <?php echo $informasi['status'] === 'inactive' ? 'checked' : ''; ?>>
                            <label for="status-inactive">
                                <i class="fas fa-times-circle"></i> Tidak Aktif (Disembunyikan)
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Tanggal -->
                <div class="form-group">
                    <label for="tanggal" class="required">Tanggal Informasi</label>
                    <div class="date-picker-container">
                        <input type="text" 
                               id="tanggal" 
                               name="tanggal" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($informasi['tanggal']); ?>"
                               placeholder="Pilih tanggal"
                               required>
                        <i class="fas fa-calendar-alt date-icon"></i>
                    </div>
                </div>
                
                <!-- File Upload (Opsional) -->
                <div class="form-group">
                    <label>Ganti File PDF (Opsional)</label>
                    <div class="file-upload">
                        <input type="file" 
                               id="file" 
                               name="file" 
                               class="file-upload-input" 
                               accept=".pdf"
                               onchange="updateFileInfo()">
                        <label for="file" class="file-upload-label" id="fileLabel">
                            <i class="fas fa-exchange-alt"></i>
                            <span>Klik untuk mengganti file PDF</span>
                            <small>Kosongkan jika tidak ingin mengganti file</small>
                        </label>
                    </div>
                    <div class="new-file-info" id="newFileInfo"></div>
                    <div class="help-text">
                        <i class="fas fa-lightbulb"></i>
                        Kosongkan jika tidak ingin mengganti file yang ada
                    </div>
                </div>
                
                <!-- Form Actions -->
                <div class="form-actions">
                    <div>
                        <button type="button" class="btn btn-cancel" onclick="window.location.href='index.php'">
                            <i class="fas fa-times"></i> Batal
                        </button>
                    </div>
                    
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button type="button" 
                                class="btn btn-delete" 
                                onclick="deleteInformasi(<?php echo $informasi['id']; ?>)">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                        
                        <button type="reset" class="btn btn-reset">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                        
                        <button type="submit" class="btn btn-update">
                            <i class="fas fa-save"></i> Perbarui Informasi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script>
        // Initialize date picker
        flatpickr("#tanggal", {
            dateFormat: "Y-m-d",
            locale: "id"
        });
        
        // Character counters
        const judulInput = document.getElementById('judul');
        const kontenInput = document.getElementById('konten');
        const judulCounter = document.getElementById('judul-counter');
        const kontenCounter = document.getElementById('konten-counter');
        
        function updateCharCounter(input, counterId, maxLength) {
            const counter = document.getElementById(counterId);
            const length = input.value.length;
            counter.textContent = `${length}/${maxLength} karakter`;
            
            // Warna berdasarkan panjang
            if (length > maxLength * 0.9) {
                counter.className = 'char-counter over-limit';
            } else if (length > maxLength * 0.8) {
                counter.className = 'char-counter near-limit';
            } else {
                counter.className = 'char-counter';
            }
        }
        
        judulInput.addEventListener('input', () => {
            updateCharCounter(judulInput, 'judul-counter', 200);
        });
        
        kontenInput.addEventListener('input', () => {
            updateCharCounter(kontenInput, 'konten-counter', 5000);
        });
        
        // Initialize counters
        updateCharCounter(judulInput, 'judul-counter', 200);
        updateCharCounter(kontenInput, 'konten-counter', 5000);
        
        // Text formatting functions (sama seperti di tambah.php)
        function formatText(format) {
            const textarea = document.getElementById('konten');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selectedText = textarea.value.substring(start, end);
            
            let formattedText = '';
            let tag = '';
            
            switch(format) {
                case 'bold':
                    tag = 'b';
                    formattedText = `<${tag}>${selectedText}</${tag}>`;
                    break;
                case 'italic':
                    tag = 'i';
                    formattedText = `<${tag}>${selectedText}</${tag}>`;
                    break;
                case 'underline':
                    tag = 'u';
                    formattedText = `<${tag}>${selectedText}</${tag}>`;
                    break;
            }
            
            if (selectedText) {
                textarea.value = textarea.value.substring(0, start) + 
                                formattedText + 
                                textarea.value.substring(end);
                
                // Update counter
                updateCharCounter(textarea, 'konten-counter', 5000);
            } else {
                // If no text selected, insert tags at cursor
                const cursorPos = textarea.selectionStart;
                const newText = textarea.value.substring(0, cursorPos) + 
                               `<${tag}></${tag}>` + 
                               textarea.value.substring(cursorPos);
                textarea.value = newText;
                
                // Move cursor between tags
                textarea.selectionStart = cursorPos + tag.length + 2;
                textarea.selectionEnd = cursorPos + tag.length + 2;
                
                // Update counter
                updateCharCounter(textarea, 'konten-counter', 5000);
            }
            
            textarea.focus();
        }
        
        function insertBullet() {
            const textarea = document.getElementById('konten');
            const cursorPos = textarea.selectionStart;
            const newText = textarea.value.substring(0, cursorPos) + 
                           '\n• ' + 
                           textarea.value.substring(cursorPos);
            textarea.value = newText;
            
            // Move cursor after bullet
            textarea.selectionStart = cursorPos + 3;
            textarea.selectionEnd = cursorPos + 3;
            
            // Update counter
            updateCharCounter(textarea, 'konten-counter', 5000);
            textarea.focus();
        }
        
        function insertNumber() {
            const textarea = document.getElementById('konten');
            const cursorPos = textarea.selectionStart;
            
            // Find if there's a line above
            const textBefore = textarea.value.substring(0, cursorPos);
            const lines = textBefore.split('\n');
            const lastLine = lines[lines.length - 1];
            
            let number = 1;
            if (lastLine.trim().match(/^\d+\./)) {
                // If last line is numbered, increment
                const match = lastLine.match(/^(\d+)\./);
                if (match) {
                    number = parseInt(match[1]) + 1;
                }
            }
            
            const newText = textarea.value.substring(0, cursorPos) + 
                           `\n${number}. ` + 
                           textarea.value.substring(cursorPos);
            textarea.value = newText;
            
            // Move cursor after number
            textarea.selectionStart = cursorPos + (number.toString().length) + 3;
            textarea.selectionEnd = cursorPos + (number.toString().length) + 3;
            
            // Update counter
            updateCharCounter(textarea, 'konten-counter', 5000);
            textarea.focus();
        }
        
        function insertLink() {
            const textarea = document.getElementById('konten');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selectedText = textarea.value.substring(start, end);
            
            let url = prompt('Masukkan URL:', 'https://');
            if (url) {
                let linkText = selectedText || 'Teks Link';
                const link = `<a href="${url}" target="_blank">${linkText}</a>`;
                
                if (selectedText) {
                    textarea.value = textarea.value.substring(0, start) + 
                                    link + 
                                    textarea.value.substring(end);
                } else {
                    const cursorPos = textarea.selectionStart;
                    textarea.value = textarea.value.substring(0, cursorPos) + 
                                   link + 
                                   textarea.value.substring(cursorPos);
                }
                
                // Update counter
                updateCharCounter(textarea, 'konten-counter', 5000);
                textarea.focus();
            }
        }
        
        // Show preview
        function showPreview() {
            const kontenInput = document.getElementById('konten');
            const previewContent = document.getElementById('previewContent');
            const previewContainer = document.getElementById('previewContainer');
            
            if (previewContainer.style.display === 'none' || previewContainer.style.display === '') {
                // Convert basic HTML tags for preview
                let preview = kontenInput.value
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/\n/g, '<br>')
                    .replace(/&lt;b&gt;(.*?)&lt;\/b&gt;/g, '<strong>$1</strong>')
                    .replace(/&lt;i&gt;(.*?)&lt;\/i&gt;/g, '<em>$1</em>')
                    .replace(/&lt;u&gt;(.*?)&lt;\/u&gt;/g, '<u>$1</u>')
                    .replace(/&lt;a href="(.*?)" target="_blank"&gt;(.*?)&lt;\/a&gt;/g, '<a href="$1" target="_blank">$2</a>');
                
                previewContent.innerHTML = preview;
                previewContainer.style.display = 'block';
            } else {
                previewContainer.style.display = 'none';
            }
        }
        
        // File info update
        function updateFileInfo() {
            const fileInput = document.getElementById('file');
            const fileInfo = document.getElementById('newFileInfo');
            const fileLabel = document.getElementById('fileLabel');
            
            if (fileInput.files && fileInput.files[0]) {
                const file = fileInput.files[0];
                const fileSize = (file.size / (1024 * 1024)).toFixed(2);
                
                fileInfo.innerHTML = `
                    <strong>${file.name}</strong><br>
                    Ukuran: ${fileSize} MB<br>
                    Tipe: ${file.type}
                `;
                
                fileLabel.innerHTML = `
                    <i class="fas fa-check-circle" style="color: var(--success-color);"></i>
                    <span>File PDF baru terpilih</span>
                    <small>Klik untuk mengganti file</small>
                `;
            } else {
                fileInfo.innerHTML = '';
                fileLabel.innerHTML = `
                    <i class="fas fa-exchange-alt"></i>
                    <span>Klik untuk mengganti file PDF</span>
                    <small>Kosongkan jika tidak ingin mengganti file</small>
                `;
            }
        }
        
        // Form validation and submission
        document.getElementById('editForm').addEventListener('submit', function(e) {
            const kategoriInput = document.querySelector('input[name="kategori"]:checked');
            const statusInput = document.querySelector('input[name="status"]:checked');
            const judulInput = document.getElementById('judul');
            const kontenInput = document.getElementById('konten');
            const tanggalInput = document.getElementById('tanggal');
            const loadingOverlay = document.getElementById('loadingOverlay');
            
            // Validasi client-side
            if (!judulInput.value.trim()) {
                e.preventDefault();
                alert('Judul informasi tidak boleh kosong');
                judulInput.focus();
                return false;
            }
            
            if (!kontenInput.value.trim()) {
                e.preventDefault();
                alert('Konten informasi tidak boleh kosong');
                kontenInput.focus();
                return false;
            }
            
            if (!kategoriInput) {
                e.preventDefault();
                alert('Silakan pilih kategori informasi');
                return false;
            }
            
            if (!statusInput) {
                e.preventDefault();
                alert('Silakan pilih status informasi');
                return false;
            }
            
            if (!tanggalInput.value.trim()) {
                e.preventDefault();
                alert('Tanggal informasi tidak boleh kosong');
                tanggalInput.focus();
                return false;
            }
            
            // Validasi ukuran file jika ada file baru
            const fileInput = document.getElementById('file');
            if (fileInput.files && fileInput.files[0]) {
                const file = fileInput.files[0];
                const maxSize = 10 * 1024 * 1024; // 10MB
                
                if (file.size > maxSize) {
                    e.preventDefault();
                    alert('Ukuran file terlalu besar. Maksimal 10MB.');
                    return false;
                }
                
                if (file.type !== 'application/pdf') {
                    e.preventDefault();
                    alert('Format file tidak didukung. Hanya PDF yang diperbolehkan.');
                    return false;
                }
            }
            
            // Tampilkan loading
            loadingOverlay.style.display = 'flex';
            
            // Jika semua valid, form akan di-submit
            return true;
        });
        
        // Reset form handler
        document.querySelector('button[type="reset"]').addEventListener('click', function() {
            // Reset file info
            document.getElementById('newFileInfo').innerHTML = '';
            document.getElementById('fileLabel').innerHTML = `
                <i class="fas fa-exchange-alt"></i>
                <span>Klik untuk mengganti file PDF</span>
                <small>Kosongkan jika tidak ingin mengganti file</small>
            `;
            
            // Reset counters dengan nilai awal dari database
            updateCharCounter(judulInput, 'judul-counter', 200);
            updateCharCounter(kontenInput, 'konten-counter', 5000);
            
            // Hide preview
            document.getElementById('previewContainer').style.display = 'none';
            
            // Show success message if exists
            const successAlert = document.querySelector('.alert-success');
            if (successAlert) {
                successAlert.style.display = 'none';
            }
        });
        
        // Delete informasi function
        function deleteInformasi(id) {
            if (confirm('Apakah Anda yakin ingin menghapus informasi ini?\n\nTindakan ini tidak dapat dibatalkan!')) {
                window.location.href = 'hapus.php?id=' + id;
            }
        }
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                if (alert.classList.contains('alert-success') || 
                    alert.classList.contains('alert-error')) {
                    alert.style.opacity = '0';
                    alert.style.transition = 'opacity 0.5s';
                    setTimeout(() => alert.style.display = 'none', 500);
                }
            });
        }, 5000);
    </script>
</body>
</html>