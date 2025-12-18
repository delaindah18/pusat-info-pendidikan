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
    header('Location: index.php?error=ID gambar tidak valid');
    exit();
}

$id = (int)$_GET['id'];
$page_title = "Edit Gambar Galeri";
$error = '';
$success = '';

// Ambil data gambar
try {
    $query = "SELECT * FROM galeri WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        header('Location: index.php?error=Gambar tidak ditemukan');
        exit();
    }
    
    $gambar = $stmt->fetch(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $error = "Error: " . $e->getMessage();
}

// Proses update form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = sanitize($_POST['judul']);
    $kategori = sanitize($_POST['kategori']);
    $deskripsi = sanitize($_POST['deskripsi']);
    $gambar_lama = $gambar['gambar'];
    
    // Validasi
    if (empty($judul)) {
        $error = "Judul tidak boleh kosong";
    } elseif (empty($kategori)) {
        $error = "Kategori harus dipilih";
    } else {
        try {
            // Jika ada file baru diupload
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] != UPLOAD_ERR_NO_FILE) {
                // Handle upload file baru
                $uploadDir = '../../assets/uploads/galeri/';
                $fileExt = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
                $fileName = 'galeri_' . time() . '_' . uniqid() . '.' . strtolower($fileExt);
                $filePath = $uploadDir . $fileName;
                
                // Validasi file
                $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $maxSize = 5 * 1024 * 1024;
                
                if ($_FILES['gambar']['size'] > $maxSize) {
                    $error = "Ukuran gambar terlalu besar. Maksimal 5MB.";
                } elseif (!in_array(strtolower($fileExt), $allowedTypes)) {
                    $error = "Format file tidak didukung.";
                } elseif (move_uploaded_file($_FILES['gambar']['tmp_name'], $filePath)) {
                    // Hapus file lama
                    $oldFilePath = $uploadDir . $gambar_lama;
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                    
                    // Update dengan gambar baru
                    $updateQuery = "UPDATE galeri SET judul = :judul, kategori = :kategori, 
                                   deskripsi = :deskripsi, gambar = :gambar WHERE id = :id";
                    $stmt = $db->prepare($updateQuery);
                    $stmt->bindParam(':gambar', $fileName);
                } else {
                    $error = "Gagal mengupload gambar baru";
                }
            } else {
                // Update tanpa mengganti gambar
                $updateQuery = "UPDATE galeri SET judul = :judul, kategori = :kategori, 
                               deskripsi = :deskripsi WHERE id = :id";
                $stmt = $db->prepare($updateQuery);
            }
            
            if (!isset($error) || empty($error)) {
                $stmt->bindParam(':judul', $judul);
                $stmt->bindParam(':kategori', $kategori);
                $stmt->bindParam(':deskripsi', $deskripsi);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                
                if ($stmt->execute()) {
                    $success = "Gambar berhasil diperbarui";
                    // Refresh data
                    $query = "SELECT * FROM galeri WHERE id = :id";
                    $refreshStmt = $db->prepare($query);
                    $refreshStmt->bindParam(':id', $id, PDO::PARAM_INT);
                    $refreshStmt->execute();
                    $gambar = $refreshStmt->fetch(PDO::FETCH_ASSOC);
                } else {
                    $error = "Gagal memperbarui data";
                }
            }
            
        } catch(PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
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
            max-width: 800px;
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
        
        /* Current Image Preview */
        .current-image {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid #eaeaea;
        }
        
        .current-image h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .current-image-content {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .current-image-preview {
            flex: 0 0 auto;
        }
        
        .current-image-preview img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        .current-image-info {
            flex: 1;
            min-width: 200px;
        }
        
        .current-image-info p {
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: #555;
        }
        
        .image-detail {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 5px;
        }
        
        .image-detail i {
            color: var(--secondary-color);
            width: 16px;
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
            min-height: 120px;
            resize: vertical;
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23333' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 15px;
            padding-right: 40px;
        }
        
        /* File Upload Styling */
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
            padding: 30px 20px;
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
            color: var(--secondary-color);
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
        
        /* New Image Preview */
        .new-image-preview {
            display: none;
            margin-top: 15px;
            text-align: center;
        }
        
        .new-image-preview img {
            max-width: 250px;
            max-height: 180px;
            border-radius: 5px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        .new-file-info {
            margin-top: 10px;
            font-size: 0.85rem;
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
            
            .current-image-content {
                flex-direction: column;
                text-align: center;
            }
            
            .current-image-preview img {
                width: 200px;
                height: 200px;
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
        }
        
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .header h1 {
                font-size: 1.4rem;
            }
            
            .file-upload-label {
                padding: 25px 15px;
            }
            
            .file-upload-label i {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-edit"></i> Edit Gambar Galeri</h1>
            <a href="index.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali ke Galeri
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
            
            <!-- Current Image Info -->
            <div class="current-image">
                <h3><i class="fas fa-image"></i> Gambar Saat Ini</h3>
                <div class="current-image-content">
                    <div class="current-image-preview">
                        <img src="../../assets/uploads/galeri/<?php echo htmlspecialchars($gambar['gambar']); ?>" 
                             alt="<?php echo htmlspecialchars($gambar['judul']); ?>"
                             id="currentImage">
                    </div>
                    <div class="current-image-info">
                        <div class="image-detail">
                            <i class="fas fa-heading"></i>
                            <strong>Judul:</strong> <?php echo htmlspecialchars($gambar['judul']); ?>
                        </div>
                        <div class="image-detail">
                            <i class="fas fa-tag"></i>
                            <strong>Kategori:</strong> <?php echo ucfirst($gambar['kategori']); ?>
                        </div>
                        <div class="image-detail">
                            <i class="fas fa-calendar"></i>
                            <strong>Tanggal Upload:</strong> <?php echo date('d/m/Y H:i', strtotime($gambar['tanggal'])); ?>
                        </div>
                        <div class="image-detail">
                            <i class="fas fa-image"></i>
                            <strong>Nama File:</strong> <?php echo htmlspecialchars($gambar['gambar']); ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <form action="" method="POST" enctype="multipart/form-data" id="editForm">
                <!-- Judul -->
                <div class="form-group">
                    <label for="judul" class="required">Judul Gambar</label>
                    <input type="text" 
                           id="judul" 
                           name="judul" 
                           class="form-control" 
                           value="<?php echo htmlspecialchars($gambar['judul']); ?>"
                           placeholder="Contoh: Upacara Bendera Hari Senin"
                           maxlength="100"
                           required>
                    <div class="char-counter" id="judul-counter">
                        <?php echo strlen($gambar['judul']); ?>/100 karakter
                    </div>
                </div>
                
                <!-- Kategori -->
                <div class="form-group">
                    <label for="kategori" class="required">Kategori</label>
                    <select id="kategori" name="kategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="kegiatan" <?php echo $gambar['kategori'] === 'kegiatan' ? 'selected' : ''; ?>>Kegiatan</option>
                        <option value="prestasi" <?php echo $gambar['kategori'] === 'prestasi' ? 'selected' : ''; ?>>Prestasi</option>
                        <option value="fasilitas" <?php echo $gambar['kategori'] === 'fasilitas' ? 'selected' : ''; ?>>Fasilitas</option>
                        <option value="lainnya" <?php echo $gambar['kategori'] === 'lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                    </select>
                    <div class="help-text">
                        <i class="fas fa-info-circle"></i>
                        Pilih kategori yang sesuai dengan konten gambar
                    </div>
                </div>
                
                <!-- Deskripsi -->
                <div class="form-group">
                    <label for="deskripsi">Deskripsi (Opsional)</label>
                    <textarea id="deskripsi" 
                              name="deskripsi" 
                              class="form-control" 
                              placeholder="Deskripsi singkat tentang gambar..."
                              rows="4"
                              maxlength="500"><?php echo htmlspecialchars($gambar['deskripsi']); ?></textarea>
                    <div class="char-counter" id="deskripsi-counter">
                        <?php echo strlen($gambar['deskripsi']); ?>/500 karakter
                    </div>
                </div>
                
                <!-- Gambar Baru (Opsional) -->
                <div class="form-group">
                    <label>Ganti Gambar (Opsional)</label>
                    <div class="file-upload">
                        <input type="file" 
                               id="gambar" 
                               name="gambar" 
                               class="file-upload-input" 
                               accept="image/*"
                               onchange="previewNewImage(event)">
                        <label for="gambar" class="file-upload-label" id="fileLabel">
                            <i class="fas fa-exchange-alt"></i>
                            <span>Klik untuk mengganti gambar</span>
                            <small>Kosongkan jika tidak ingin mengganti gambar</small>
                        </label>
                    </div>
                    
                    <!-- New Image Preview -->
                    <div class="new-image-preview" id="newImagePreview">
                        <img id="previewNewImage" src="" alt="Preview Gambar Baru">
                        <div class="new-file-info" id="newFileInfo"></div>
                    </div>
                    
                    <div class="help-text">
                        <i class="fas fa-lightbulb"></i>
                        Gunakan gambar dengan resolusi minimal 800x600px untuk hasil terbaik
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
                                onclick="deleteImage(<?php echo $gambar['id']; ?>)">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                        
                        <button type="reset" class="btn btn-reset">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                        
                        <button type="submit" class="btn btn-update">
                            <i class="fas fa-save"></i> Perbarui Gambar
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
    
    <script>
        // Character counters
        const judulInput = document.getElementById('judul');
        const deskripsiInput = document.getElementById('deskripsi');
        const judulCounter = document.getElementById('judul-counter');
        const deskripsiCounter = document.getElementById('deskripsi-counter');
        
        function updateCharCounter(input, counter, maxLength) {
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
            updateCharCounter(judulInput, judulCounter, 100);
        });
        
        deskripsiInput.addEventListener('input', () => {
            updateCharCounter(deskripsiInput, deskripsiCounter, 500);
        });
        
        // Initialize counters
        updateCharCounter(judulInput, judulCounter, 100);
        updateCharCounter(deskripsiInput, deskripsiCounter, 500);
        
        // New image preview
        function previewNewImage(event) {
            const input = event.target;
            const preview = document.getElementById('previewNewImage');
            const previewContainer = document.getElementById('newImagePreview');
            const fileLabel = document.getElementById('fileLabel');
            const fileInfo = document.getElementById('newFileInfo');
            
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'block';
                    
                    // Update file info
                    const fileSize = (file.size / (1024 * 1024)).toFixed(2);
                    fileInfo.innerHTML = `
                        <strong>${file.name}</strong><br>
                        Ukuran: ${fileSize} MB<br>
                        Tipe: ${file.type}
                    `;
                    
                    // Update label
                    fileLabel.innerHTML = `
                        <i class="fas fa-check-circle" style="color: var(--success-color);"></i>
                        <span>Gambar baru terpilih</span>
                        <small>Klik untuk mengganti gambar</small>
                    `;
                }
                
                reader.readAsDataURL(file);
            }
        }
        
        // Form validation and submission
        document.getElementById('editForm').addEventListener('submit', function(e) {
            const kategoriInput = document.getElementById('kategori');
            const judulInput = document.getElementById('judul');
            const gambarInput = document.getElementById('gambar');
            const loadingOverlay = document.getElementById('loadingOverlay');
            
            // Validasi client-side
            if (!judulInput.value.trim()) {
                e.preventDefault();
                alert('Judul tidak boleh kosong');
                judulInput.focus();
                return false;
            }
            
            if (!kategoriInput.value) {
                e.preventDefault();
                alert('Silakan pilih kategori');
                kategoriInput.focus();
                return false;
            }
            
            // Validasi ukuran file jika ada file baru
            if (gambarInput.files && gambarInput.files[0]) {
                const file = gambarInput.files[0];
                const maxSize = 5 * 1024 * 1024; // 5MB
                
                if (file.size > maxSize) {
                    e.preventDefault();
                    alert('Ukuran gambar terlalu besar. Maksimal 5MB.');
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
            const previewContainer = document.getElementById('newImagePreview');
            const fileLabel = document.getElementById('fileLabel');
            
            // Reset new image preview
            previewContainer.style.display = 'none';
            
            // Reset file label
            fileLabel.innerHTML = `
                <i class="fas fa-exchange-alt"></i>
                <span>Klik untuk mengganti gambar</span>
                <small>Kosongkan jika tidak ingin mengganti gambar</small>
            `;
            
            // Reset counters dengan nilai awal dari database
            updateCharCounter(judulInput, judulCounter, 100);
            updateCharCounter(deskripsiInput, deskripsiCounter, 500);
            
            // Show success message if exists
            const successAlert = document.querySelector('.alert-success');
            if (successAlert) {
                successAlert.style.display = 'none';
            }
        });
        
        // Delete image function
        function deleteImage(id) {
            if (confirm('Apakah Anda yakin ingin menghapus gambar ini?\n\nTindakan ini tidak dapat dibatalkan!')) {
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