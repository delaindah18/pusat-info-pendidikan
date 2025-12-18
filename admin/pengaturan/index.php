<?php
session_start();
require_once '../../config/config.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit();
}

// Cek level admin
if ($_SESSION['admin_level'] !== 'admin') {
    header('Location: ../dashboard.php?error=Akses ditolak');
    exit();
}

$page_title = "Pengaturan Website";
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Ambil semua pengaturan
try {
    $query = "SELECT * FROM pengaturan ORDER BY nama";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $pengaturan = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Konversi ke array asosiatif untuk mudah diakses
    $settings = [];
    foreach ($pengaturan as $setting) {
        $settings[$setting['nama']] = $setting['nilai'];
    }
    
} catch(PDOException $e) {
    $error = "Error: " . $e->getMessage();
}

// Proses form update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db->beginTransaction();
        
        foreach ($_POST['settings'] as $nama => $nilai) {
            $nilai = sanitize($nilai);
            
            $query = "UPDATE pengaturan SET nilai = :nilai WHERE nama = :nama";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':nilai', $nilai);
            $stmt->bindParam(':nama', $nama);
            $stmt->execute();
        }
        
        $db->commit();
        $success = "Pengaturan berhasil diperbarui!";
        
        // Refresh settings
        $query = "SELECT * FROM pengaturan ORDER BY nama";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $pengaturan = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $settings = [];
        foreach ($pengaturan as $setting) {
            $settings[$setting['nama']] = $setting['nilai'];
        }
        
    } catch(PDOException $e) {
        $db->rollBack();
        $error = "Error: " . $e->getMessage();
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
            max-width: 1000px;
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
        
        /* Alert Messages */
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }
        
        .alert-success {
            background-color: #d4edda;
            border-color: var(--success-color);
            color: #155724;
        }
        
        .alert-error {
            background-color: #f8d7da;
            border-color: var(--danger-color);
            color: #721c24;
        }
        
        /* Tabs */
        .tabs {
            display: flex;
            margin-bottom: 30px;
            border-bottom: 2px solid #eaeaea;
        }
        
        .tab {
            padding: 15px 30px;
            background: none;
            border: none;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            color: #666;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .tab:hover {
            color: var(--primary-color);
        }
        
        .tab.active {
            color: var(--secondary-color);
            border-bottom-color: var(--secondary-color);
            font-weight: 500;
        }
        
        /* Form */
        .form-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 30px;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--primary-color);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-hint {
            font-size: 0.85rem;
            color: #666;
            margin-top: 5px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .btn-save {
            background: var(--success-color);
            color: white;
        }
        
        .btn-save:hover {
            background: #219653;
        }
        
        .btn-reset {
            background: var(--warning-color);
            color: white;
        }
        
        .btn-reset:hover {
            background: #e67e22;
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
        }
        
        .btn-cancel:hover {
            background: #5a6268;
        }
        
        /* Setting Groups */
        .setting-group {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid #eee;
        }
        
        .setting-group:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .group-title {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .group-title i {
            color: var(--secondary-color);
        }
        
        /* Site Preview */
        .site-preview {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-top: 30px;
            border-left: 4px solid var(--secondary-color);
        }
        
        .preview-title {
            color: var(--primary-color);
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        
        .preview-item {
            display: flex;
            margin-bottom: 10px;
        }
        
        .preview-label {
            width: 150px;
            color: #666;
            font-weight: 500;
        }
        
        .preview-value {
            flex: 1;
            color: #333;
        }
        
        @media (max-width: 768px) {
            .tabs {
                flex-wrap: wrap;
            }
            
            .tab {
                flex: 1;
                min-width: 120px;
                text-align: center;
                padding: 12px 15px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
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
            <h1><i class="fas fa-cog"></i> Pengaturan Website</h1>
            <a href="../dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
        
        <!-- Alert Messages -->
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- Tabs -->
        <div class="tabs">
            <button class="tab active" data-tab="general">
                <i class="fas fa-globe"></i> Umum
            </button>
            <button class="tab" data-tab="contact">
                <i class="fas fa-address-book"></i> Kontak
            </button>
            <button class="tab" data-tab="social">
                <i class="fas fa-share-alt"></i> Sosial Media
            </button>
            <button class="tab" data-tab="seo">
                <i class="fas fa-search"></i> SEO
            </button>
            <button class="tab" data-tab="system">
                <i class="fas fa-server"></i> Sistem
            </button>
        </div>
        
        <!-- Form -->
        <form method="POST" action="" class="form-card">
            <!-- Tab: Umum -->
            <div id="general" class="tab-content active">
                <div class="setting-group">
                    <h3 class="group-title">
                        <i class="fas fa-info-circle"></i> Informasi Website
                    </h3>
                    
                    <div class="form-group">
                        <label for="nama_desa" class="form-label">Nama Desa</label>
                        <input type="text" 
                               id="nama_desa" 
                               name="settings[nama_desa]" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($settings['nama_desa'] ?? ''); ?>"
                               required>
                        <div class="form-hint">Nama lengkap desa untuk ditampilkan di website</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="alamat_desa" class="form-label">Alamat Lengkap</label>
                        <textarea id="alamat_desa" 
                                  name="settings[alamat_desa]" 
                                  class="form-control" 
                                  rows="3"><?php echo htmlspecialchars($settings['alamat_desa'] ?? ''); ?></textarea>
                        <div class="form-hint">Alamat lengkap kantor desa</div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="telepon_desa" class="form-label">Telepon</label>
                            <input type="text" 
                                   id="telepon_desa" 
                                   name="settings[telepon_desa]" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($settings['telepon_desa'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="email_desa" class="form-label">Email</label>
                            <input type="email" 
                                   id="email_desa" 
                                   name="settings[email_desa]" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($settings['email_desa'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="jam_operasional" class="form-label">Jam Operasional</label>
                        <textarea id="jam_operasional" 
                                  name="settings[jam_operasional]" 
                                  class="form-control" 
                                  rows="3"><?php echo htmlspecialchars($settings['jam_operasional'] ?? ''); ?></textarea>
                        <div class="form-hint">Format: Hari - Jam (contoh: Senin-Jumat: 08:00-16:00)</div>
                    </div>
                </div>
            </div>
            
            <!-- Tab: Kontak -->
            <div id="contact" class="tab-content">
                <div class="setting-group">
                    <h3 class="group-title">
                        <i class="fas fa-phone-alt"></i> Informasi Kontak
                    </h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="telepon_desa" class="form-label">Telepon Utama</label>
                            <input type="text" 
                                   id="telepon_desa" 
                                   name="settings[telepon_desa]" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($settings['telepon_desa'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="email_desa" class="form-label">Email Utama</label>
                            <input type="email" 
                                   id="email_desa" 
                                   name="settings[email_desa]" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($settings['email_desa'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="alamat_desa" class="form-label">Alamat Lengkap</label>
                        <textarea id="alamat_desa" 
                                  name="settings[alamat_desa]" 
                                  class="form-control" 
                                  rows="4"><?php echo htmlspecialchars($settings['alamat_desa'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="jam_operasional" class="form-label">Jam Operasional</label>
                        <textarea id="jam_operasional" 
                                  name="settings[jam_operasional]" 
                                  class="form-control" 
                                  rows="4"><?php echo htmlspecialchars($settings['jam_operasional'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>
            
            <!-- Tab: Sosial Media -->
            <div id="social" class="tab-content">
                <div class="setting-group">
                    <h3 class="group-title">
                        <i class="fas fa-share-alt"></i> Media Sosial
                    </h3>
                    
                    <div class="form-group">
                        <label for="facebook_url" class="form-label">Facebook URL</label>
                        <input type="url" 
                               id="facebook_url" 
                               name="settings[facebook_url]" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($settings['facebook_url'] ?? ''); ?>"
                               placeholder="https://facebook.com/username">
                    </div>
                    
                    <div class="form-group">
                        <label for="twitter_url" class="form-label">Twitter URL</label>
                        <input type="url" 
                               id="twitter_url" 
                               name="settings[twitter_url]" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($settings['twitter_url'] ?? ''); ?>"
                               placeholder="https://twitter.com/username">
                    </div>
                    
                    <div class="form-group">
                        <label for="instagram_url" class="form-label">Instagram URL</label>
                        <input type="url" 
                               id="instagram_url" 
                               name="settings[instagram_url]" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($settings['instagram_url'] ?? ''); ?>"
                               placeholder="https://instagram.com/username">
                    </div>
                    
                    <div class="form-group">
                        <label for="youtube_url" class="form-label">YouTube URL</label>
                        <input type="url" 
                               id="youtube_url" 
                               name="settings[youtube_url]" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($settings['youtube_url'] ?? ''); ?>"
                               placeholder="https://youtube.com/username">
                    </div>
                </div>
            </div>
            
            <!-- Tab: SEO -->
            <div id="seo" class="tab-content">
                <div class="setting-group">
                    <h3 class="group-title">
                        <i class="fas fa-search"></i> Optimasi Mesin Pencari
                    </h3>
                    
                    <div class="form-group">
                        <label for="meta_description" class="form-label">Meta Description</label>
                        <textarea id="meta_description" 
                                  name="settings[meta_description]" 
                                  class="form-control" 
                                  rows="3"
                                  maxlength="160"><?php echo htmlspecialchars($settings['meta_description'] ?? ''); ?></textarea>
                        <div class="form-hint">Deskripsi singkat website (maksimal 160 karakter)</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="meta_keywords" class="form-label">Meta Keywords</label>
                        <textarea id="meta_keywords" 
                                  name="settings[meta_keywords]" 
                                  class="form-control" 
                                  rows="3"><?php echo htmlspecialchars($settings['meta_keywords'] ?? ''); ?></textarea>
                        <div class="form-hint">Kata kunci dipisahkan dengan koma (contoh: pendidikan, desa, sekolah)</div>
                    </div>
                </div>
            </div>
            
            <!-- Tab: Sistem -->
            <div id="system" class="tab-content">
                <div class="setting-group">
                    <h3 class="group-title">
                        <i class="fas fa-server"></i> Pengaturan Sistem
                    </h3>
                    
                    <div class="form-group">
                        <label for="maintenance_mode" class="form-label">Mode Maintenance</label>
                        <select id="maintenance_mode" 
                                name="settings[maintenance_mode]" 
                                class="form-control" 
                                style="width: 200px;">
                            <option value="0" <?php echo ($settings['maintenance_mode'] ?? '0') == '0' ? 'selected' : ''; ?>>Tidak Aktif</option>
                            <option value="1" <?php echo ($settings['maintenance_mode'] ?? '0') == '1' ? 'selected' : ''; ?>>Aktif</option>
                        </select>
                        <div class="form-hint">Aktifkan untuk melakukan maintenance website</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="items_per_page" class="form-label">Item per Halaman</label>
                        <input type="number" 
                               id="items_per_page" 
                               name="settings[items_per_page]" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($settings['items_per_page'] ?? '10'); ?>"
                               min="5" max="50" 
                               style="width: 150px;">
                        <div class="form-hint">Jumlah item yang ditampilkan per halaman (5-50)</div>
                    </div>
                </div>
                
                <!-- Site Preview -->
                <div class="site-preview">
                    <h4 class="preview-title">Preview Website</h4>
                    
                    <div class="preview-item">
                        <span class="preview-label">Nama Website:</span>
                        <span class="preview-value"><?php echo htmlspecialchars($settings['nama_desa'] ?? 'Pusat Informasi Pendidikan Desa'); ?></span>
                    </div>
                    
                    <div class="preview-item">
                        <span class="preview-label">Email:</span>
                        <span class="preview-value"><?php echo htmlspecialchars($settings['email_desa'] ?? 'info@desa.id'); ?></span>
                    </div>
                    
                    <div class="preview-item">
                        <span class="preview-label">Telepon:</span>
                        <span class="preview-value"><?php echo htmlspecialchars($settings['telepon_desa'] ?? '-'); ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Form Actions -->
            <div class="form-actions">
                <a href="../dashboard.php" class="btn btn-cancel">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="reset" class="btn btn-reset">
                    <i class="fas fa-undo"></i> Reset
                </button>
                <button type="submit" class="btn btn-save">
                    <i class="fas fa-save"></i> Simpan Pengaturan
                </button>
            </div>
        </form>
        
        <!-- System Information -->
        <div class="form-card" style="margin-top: 30px;">
            <h3 class="group-title">
                <i class="fas fa-info-circle"></i> Informasi Sistem
            </h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">PHP Version</label>
                    <input type="text" class="form-control" value="<?php echo phpversion(); ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Database Driver</label>
                    <input type="text" class="form-control" value="MySQL (PDO)" readonly>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Server Time</label>
                    <input type="text" class="form-control" value="<?php echo date('d/m/Y H:i:s'); ?>" readonly>
                </div>
            </div>
            
            <div class="form-actions" style="margin-top: 20px; padding-top: 0; border-top: none;">
                <a href="backup.php" class="btn" style="background: var(--secondary-color); color: white;">
                    <i class="fas fa-database"></i> Backup Database
                </a>
                <a href="logs.php" class="btn" style="background: #6c757d; color: white;">
                    <i class="fas fa-history"></i> Lihat Logs
                </a>
            </div>
        </div>
    </div>
    
    <script>
        // Tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    
                    // Remove active class from all tabs and contents
                    tabs.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(c => c.classList.remove('active'));
                    
                    // Add active class to clicked tab and corresponding content
                    this.classList.add('active');
                    document.getElementById(tabId).classList.add('active');
                });
            });
            
            // Character counter for meta description
            const metaDesc = document.getElementById('meta_description');
            if (metaDesc) {
                metaDesc.addEventListener('input', function() {
                    const counter = document.createElement('div');
                    counter.className = 'form-hint';
                    counter.textContent = this.value.length + '/160 karakter';
                    
                    const existingCounter = this.nextElementSibling;
                    if (existingCounter && existingCounter.className === 'form-hint') {
                        existingCounter.textContent = this.value.length + '/160 karakter';
                    }
                });
            }
            
            // Form validation
            document.querySelector('form').addEventListener('submit', function(e) {
                const metaDesc = document.getElementById('meta_description');
                if (metaDesc && metaDesc.value.length > 160) {
                    e.preventDefault();
                    alert('Meta description tidak boleh lebih dari 160 karakter');
                    metaDesc.focus();
                    return false;
                }
            });
        });
    </script>
</body>
</html>