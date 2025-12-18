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
$page_title = "Edit Berita";
$error = '';
$success = '';
$berita = null;

// Ambil data berita
try {
    $query = "SELECT * FROM berita WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $berita = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$berita) {
        header('Location: index.php?error=Berita tidak ditemukan');
        exit();
    }
} catch (PDOException $e) {
    $error = "Error: " . $e->getMessage();
}

// Tangkap data dari form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = htmlspecialchars(trim($_POST['judul']), ENT_QUOTES, 'UTF-8');
    $konten = $_POST['konten']; // Tidak disanitize agar HTML bisa disimpan
    $penulis = htmlspecialchars(trim($_POST['penulis']), ENT_QUOTES, 'UTF-8');
    $status = htmlspecialchars(trim($_POST['status']), ENT_QUOTES, 'UTF-8');
    $hapus_gambar = isset($_POST['hapus_gambar']) ? true : false;
    
    // Validasi
    if (empty($judul) || empty($konten) || empty($penulis)) {
        $error = "Judul, konten, dan penulis harus diisi!";
    } else {
        $gambar = $berita['gambar'];
        
        // Hapus gambar jika dicentang
        if ($hapus_gambar && !empty($gambar)) {
            $file_path = '../../assets/uploads/berita/' . $gambar;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            $gambar = '';
        }
        
        // Upload gambar baru jika ada
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            // Hapus gambar lama jika ada
            if (!empty($berita['gambar']) && !$hapus_gambar) {
                $old_file_path = '../../assets/uploads/berita/' . $berita['gambar'];
                if (file_exists($old_file_path)) {
                    unlink($old_file_path);
                }
            }
            
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            $file_name = $_FILES['gambar']['name'];
            $file_tmp = $_FILES['gambar']['tmp_name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            // Generate nama file unik
            $new_file_name = uniqid() . '_' . date('YmdHis') . '.' . $file_ext;
            $upload_path = '../../assets/uploads/berita/' . $new_file_name;
            
            if (in_array($file_ext, $allowed_extensions)) {
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $gambar = $new_file_name;
                } else {
                    $error = "Gagal mengupload gambar!";
                }
            } else {
                $error = "Ekstensi file tidak diizinkan! Hanya JPG, JPEG, PNG, GIF.";
            }
        }
        
        if (empty($error)) {
            try {
                $query = "UPDATE berita 
                          SET judul = :judul, 
                              konten = :konten, 
                              gambar = :gambar, 
                              penulis = :penulis, 
                              status = :status 
                          WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':judul', $judul);
                $stmt->bindParam(':konten', $konten);
                $stmt->bindParam(':gambar', $gambar);
                $stmt->bindParam(':penulis', $penulis);
                $stmt->bindParam(':status', $status);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                
                if ($stmt->execute()) {
                    header('Location: index.php?success=Berita berhasil diupdate');
                    exit();
                } else {
                    $error = "Gagal mengupdate berita!";
                }
            } catch (PDOException $e) {
                $error = "Error: " . $e->getMessage();
            }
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
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eaeaea;
        }
        
        .header h1 {
            color: var(--primary-color);
            font-size: 1.8rem;
        }
        
        .back-btn {
            background: #6c757d;
            color: white;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }
        
        .back-btn:hover {
            background: #5a6268;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }
        
        .alert-error {
            background-color: #f8d7da;
            border-color: var(--danger-color);
            color: #721c24;
        }
        
        .form-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        textarea.form-control {
            min-height: 200px;
            resize: vertical;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .current-image {
            margin-top: 15px;
        }
        
        .current-image img {
            max-width: 200px;
            max-height: 150px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }
        
        .checkbox-group input[type="checkbox"] {
            width: auto;
        }
        
        .file-upload {
            border: 2px dashed #ddd;
            padding: 30px;
            text-align: center;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .file-upload:hover {
            border-color: var(--secondary-color);
            background: #f8f9fa;
        }
        
        .file-upload input {
            display: none;
        }
        
        .file-upload i {
            font-size: 3rem;
            color: #6c757d;
            margin-bottom: 10px;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        
        .btn-primary {
            background: var(--secondary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .required {
            color: var(--danger-color);
        }
        
        .char-count {
            text-align: right;
            font-size: 0.8rem;
            color: #666;
            margin-top: 5px;
        }
        
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid var(--secondary-color);
        }
        
        .info-box p {
            margin-bottom: 5px;
            font-size: 0.9rem;
            color: #666;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 10px;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-edit"></i> <?php echo $page_title; ?></h1>
            <a href="index.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        
        <!-- Error Message -->
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- Info Box -->
        <div class="info-box">
            <p><strong>ID Berita:</strong> <?php echo $berita['id']; ?></p>
            <p><strong>Dibuat:</strong> <?php echo date('d/m/Y H:i', strtotime($berita['tanggal'])); ?></p>
            <p><strong>Dilihat:</strong> <?php echo $berita['dilihat']; ?> kali</p>
        </div>
        
        <!-- Form -->
        <div class="form-container">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="judul">Judul Berita <span class="required">*</span></label>
                    <input type="text" 
                           id="judul" 
                           name="judul" 
                           class="form-control" 
                           value="<?php echo isset($_POST['judul']) ? htmlspecialchars($_POST['judul']) : htmlspecialchars($berita['judul']); ?>"
                           required
                           maxlength="200">
                    <div class="char-count" id="judul-count"><?php echo strlen($berita['judul']); ?>/200 karakter</div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="penulis">Penulis <span class="required">*</span></label>
                        <input type="text" 
                               id="penulis" 
                               name="penulis" 
                               class="form-control" 
                               value="<?php echo isset($_POST['penulis']) ? htmlspecialchars($_POST['penulis']) : htmlspecialchars($berita['penulis']); ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status <span class="required">*</span></label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="draft" <?php echo ((isset($_POST['status']) && $_POST['status'] == 'draft') || $berita['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                            <option value="publish" <?php echo ((isset($_POST['status']) && $_POST['status'] == 'publish') || $berita['status'] == 'publish') ? 'selected' : ''; ?>>Publish</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="gambar">Gambar Utama</label>
                    
                    <?php if (!empty($berita['gambar'])): ?>
                        <div class="current-image">
                            <p>Gambar saat ini:</p>
                            <img src="../../assets/uploads/berita/<?php echo $berita['gambar']; ?>" 
                                 alt="Current Image"
                                 onerror="this.style.display='none'">
                            <div class="checkbox-group">
                                <input type="checkbox" id="hapus_gambar" name="hapus_gambar">
                                <label for="hapus_gambar">Hapus gambar ini</label>
                            </div>
                        </div>
                        <p style="margin-top: 10px; color: #666;">Atau upload gambar baru:</p>
                    <?php endif; ?>
                    
                    <div class="file-upload" onclick="document.getElementById('gambar').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Klik untuk upload gambar <?php echo empty($berita['gambar']) ? '' : 'baru'; ?></p>
                        <p><small>Format: JPG, PNG, GIF. Maks: 2MB</small></p>
                        <input type="file" id="gambar" name="gambar" accept="image/*" onchange="previewImage(event)">
                    </div>
                    <div class="file-preview" id="image-preview" style="display: none;">
                        <img id="preview" src="" alt="Preview">
                        <p><small id="file-name"></small></p>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="konten">Konten Berita <span class="required">*</span></label>
                    <textarea id="konten" name="konten" class="form-control" required><?php echo isset($_POST['konten']) ? htmlspecialchars($_POST['konten']) : htmlspecialchars($berita['konten']); ?></textarea>
                    <div class="char-count" id="konten-count"><?php echo strlen($berita['konten']); ?> karakter</div>
                </div>
                
                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Berita
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Character counters
        const judulInput = document.getElementById('judul');
        const kontenInput = document.getElementById('konten');
        const judulCount = document.getElementById('judul-count');
        const kontenCount = document.getElementById('konten-count');
        
        judulInput.addEventListener('input', function() {
            judulCount.textContent = `${this.value.length}/200 karakter`;
        });
        
        kontenInput.addEventListener('input', function() {
            kontenCount.textContent = `${this.value.length} karakter`;
        });
        
        // Image preview
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('preview');
            const fileName = document.getElementById('file-name');
            const previewContainer = document.getElementById('image-preview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    fileName.textContent = input.files[0].name;
                    previewContainer.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const judul = judulInput.value.trim();
            const konten = kontenInput.value.trim();
            const penulis = document.getElementById('penulis').value.trim();
            
            if (!judul || !konten || !penulis) {
                e.preventDefault();
                alert('Harap lengkapi semua field yang wajib diisi!');
                return false;
            }
            
            if (judul.length > 200) {
                e.preventDefault();
                alert('Judul maksimal 200 karakter!');
                return false;
            }
        });
    </script>
</body>
</html>