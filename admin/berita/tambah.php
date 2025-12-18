<?php
session_start();
require_once '../../config/config.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit();
}

$page_title = "Tambah Berita";
$error = '';
$success = '';

// Tangkap data dari form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = htmlspecialchars(trim($_POST['judul']), ENT_QUOTES, 'UTF-8');
    $konten = $_POST['konten']; // Tidak disanitize agar HTML bisa disimpan
    $penulis = htmlspecialchars(trim($_POST['penulis']), ENT_QUOTES, 'UTF-8');
    $status = htmlspecialchars(trim($_POST['status']), ENT_QUOTES, 'UTF-8');
    $tanggal = date('Y-m-d H:i:s');
    
    // Validasi
    if (empty($judul) || empty($konten) || empty($penulis)) {
        $error = "Judul, konten, dan penulis harus diisi!";
    } else {
        // Upload gambar
        $gambar = '';
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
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
                $query = "INSERT INTO berita (judul, konten, gambar, penulis, status, tanggal, dilihat) 
                          VALUES (:judul, :konten, :gambar, :penulis, :status, :tanggal, 0)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':judul', $judul);
                $stmt->bindParam(':konten', $konten);
                $stmt->bindParam(':gambar', $gambar);
                $stmt->bindParam(':penulis', $penulis);
                $stmt->bindParam(':status', $status);
                $stmt->bindParam(':tanggal', $tanggal);
                
                if ($stmt->execute()) {
                    header('Location: index.php?success=Berita berhasil ditambahkan');
                    exit();
                } else {
                    $error = "Gagal menambahkan berita!";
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
        /* CSS untuk Halaman Tambah Berita Admin */

/* Reset & Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background-color: #f5f7fa;
    color: #333;
    line-height: 1.6;
    padding: 20px;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    overflow: hidden;
}

/* Header */
.header {
    background: linear-gradient(135deg, #4e54c8, #8f94fb);
    color: white;
    padding: 25px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.header h1 {
    font-size: 24px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.header h1 i {
    font-size: 28px;
}

.back-btn {
    background-color: rgba(255, 255, 255, 0.2);
    color: white;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 5px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.back-btn:hover {
    background-color: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
}

/* Alert Messages */
.alert {
    padding: 15px 20px;
    margin: 20px 30px;
    border-radius: 5px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-error {
    background-color: #fee;
    border-left: 4px solid #f44336;
    color: #d32f2f;
}

.alert-success {
    background-color: #e8f5e9;
    border-left: 4px solid #4caf50;
    color: #2e7d32;
}

.alert i {
    font-size: 18px;
}

/* Form Container */
.form-container {
    padding: 30px;
}

/* Form Elements */
.form-group {
    margin-bottom: 25px;
}

.form-row {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.form-row .form-group {
    flex: 1;
    min-width: 250px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #444;
    font-size: 15px;
}

.required {
    color: #f44336;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 15px;
    transition: border 0.3s;
    background-color: #fcfcfc;
}

.form-control:focus {
    outline: none;
    border-color: #4e54c8;
    background-color: #fff;
    box-shadow: 0 0 0 3px rgba(78, 84, 200, 0.1);
}

textarea.form-control {
    min-height: 300px;
    resize: vertical;
    font-family: monospace;
    line-height: 1.5;
}

select.form-control {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 15px center;
    background-size: 15px;
    padding-right: 40px;
}

/* Character Counter */
.char-count {
    text-align: right;
    font-size: 13px;
    color: #777;
    margin-top: 5px;
}

/* File Upload */
.file-upload {
    border: 2px dashed #ccc;
    border-radius: 5px;
    padding: 30px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
    background-color: #f9f9f9;
    margin-top: 5px;
}

.file-upload:hover {
    border-color: #4e54c8;
    background-color: #f0f2ff;
}

.file-upload i {
    font-size: 40px;
    color: #4e54c8;
    margin-bottom: 10px;
}

.file-upload p {
    margin: 5px 0;
    color: #555;
}

.file-upload p small {
    color: #888;
}

#gambar {
    display: none;
}

/* Image Preview */
.file-preview {
    margin-top: 15px;
    display: none;
    text-align: center;
}

.file-preview img {
    max-width: 100%;
    max-height: 300px;
    border-radius: 5px;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    border: 1px solid #eee;
}

.file-preview p {
    margin-top: 10px;
    color: #666;
}

/* Form Actions */
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.btn {
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.3s;
    text-decoration: none;
}

.btn-primary {
    background: linear-gradient(135deg, #4e54c8, #8f94fb);
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #4348b1, #7a7fd9);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(78, 84, 200, 0.3);
}

.btn-secondary {
    background-color: #f1f3f9;
    color: #555;
}

.btn-secondary:hover {
    background-color: #e4e7f4;
    transform: translateY(-2px);
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.05);
}

/* Responsive Design */
@media (max-width: 768px) {
    .header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .back-btn {
        align-self: flex-start;
    }
    
    .form-row {
        flex-direction: column;
        gap: 0;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
    }
}

@media (max-width: 480px) {
    body {
        padding: 10px;
    }
    
    .header, .form-container {
        padding: 20px;
    }
    
    .header h1 {
        font-size: 20px;
    }
    
    .form-control {
        padding: 10px 12px;
    }
}
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-plus-circle"></i> <?php echo $page_title; ?></h1>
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
        
        <!-- Form -->
        <div class="form-container">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="judul">Judul Berita <span class="required">*</span></label>
                    <input type="text" 
                           id="judul" 
                           name="judul" 
                           class="form-control" 
                           value="<?php echo isset($_POST['judul']) ? htmlspecialchars($_POST['judul']) : ''; ?>"
                           required
                           maxlength="200">
                    <div class="char-count" id="judul-count">0/200 karakter</div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="penulis">Penulis <span class="required">*</span></label>
                        <input type="text" 
                               id="penulis" 
                               name="penulis" 
                               class="form-control" 
                               value="<?php echo isset($_POST['penulis']) ? htmlspecialchars($_POST['penulis']) : ''; ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status <span class="required">*</span></label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="draft" <?php echo (isset($_POST['status']) && $_POST['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                            <option value="publish" <?php echo (isset($_POST['status']) && $_POST['status'] == 'publish') ? 'selected' : ''; ?>>Publish</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="gambar">Gambar Utama (Opsional)</label>
                    <div class="file-upload" onclick="document.getElementById('gambar').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Klik untuk upload gambar</p>
                        <p><small>Format: JPG, PNG, GIF. Maks: 2MB</small></p>
                        <input type="file" id="gambar" name="gambar" accept="image/*" onchange="previewImage(event)">
                    </div>
                    <div class="file-preview" id="image-preview">
                        <img id="preview" src="" alt="Preview">
                        <p><small id="file-name"></small></p>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="konten">Konten Berita <span class="required">*</span></label>
                    <textarea id="konten" name="konten" class="form-control" required><?php echo isset($_POST['konten']) ? htmlspecialchars($_POST['konten']) : ''; ?></textarea>
                    <div class="char-count" id="konten-count">0 karakter</div>
                </div>
                
                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Berita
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
        
        // Initialize counters
        judulCount.textContent = `${judulInput.value.length}/200 karakter`;
        kontenCount.textContent = `${kontenInput.value.length} karakter`;
        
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