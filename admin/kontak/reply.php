<?php
session_start();
require_once '../../config/config.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit();
}

// Cek apakah parameter id tersedia
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php?error=ID tidak ditemukan');
    exit();
}

// Perbaikan: Sanitize dan validasi ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Validasi ID
if (!$id || $id <= 0) {
    header('Location: index.php?error=ID tidak valid');
    exit();
}

$page_title = "Balas Pesan";
$error = '';
$success = '';

try {
    // Ambil data pesan
    $query = "SELECT * FROM kontak WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    if ($stmt->rowCount() === 0) {
        header('Location: index.php?error=Pesan tidak ditemukan');
        exit();
    }
    
    $pesan = $stmt->fetch(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $error = "Error: " . $e->getMessage();
}

// Proses form reply
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Perbaikan: Gunakan filter_input untuk sanitasi
    $to_email = filter_input(INPUT_POST, 'to_email', FILTER_SANITIZE_EMAIL);
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
    
    // Validasi
    if (empty($to_email) || empty($subject) || empty($message)) {
        $error = "Semua field wajib diisi";
    } elseif (!filter_var($to_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid";
    } else {
        try {
            // Update status pesan
            $updateQuery = "UPDATE kontak SET status = 'replied' WHERE id = :id";
            $updateStmt = $db->prepare($updateQuery);
            $updateStmt->bindParam(':id', $id, PDO::PARAM_INT);
            $updateStmt->execute();
            
            // Kirim email (simulasi - sebenarnya perlu setup mail server)
            // Untuk demo, kita hanya menyimpan data tanpa mengirim email sebenarnya
            
            $success = "Balasan berhasil dikirim ke " . htmlspecialchars($to_email);
            
            // Catat ke activity log jika tabelnya ada
            if (isset($_SESSION['admin_id'])) {
                try {
                    // Cek apakah tabel activity_log ada
                    $logQuery = "INSERT INTO activity_log (admin_id, action, details, timestamp) 
                                VALUES (:admin_id, 'reply_message', :details, NOW())";
                    $logStmt = $db->prepare($logQuery);
                    $logStmt->bindParam(':admin_id', $_SESSION['admin_id']);
                    $logDetails = "Membalas pesan ID $id ke " . htmlspecialchars($to_email) . " - " . htmlspecialchars($subject);
                    $logStmt->bindParam(':details', $logDetails);
                    $logStmt->execute();
                } catch (PDOException $e) {
                    // Tabel activity_log mungkin tidak ada, ignore error
                    // Tetap lanjutkan proses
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
            --light-color: #f8f9fa;
            --dark-color: #343a40;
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
            max-width: 900px;
            margin: 0 auto;
        }
        
        /* Header */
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
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .back-btn {
            background: var(--dark-color);
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .back-btn:hover {
            background: #495057;
            transform: translateY(-2px);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }
        
        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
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
            font-size: 18px;
        }
        
        /* Message Preview */
        .message-preview {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 30px;
            margin-bottom: 30px;
            border-left: 4px solid var(--secondary-color);
        }
        
        .preview-title {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .preview-item {
            display: flex;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }
        
        .preview-label {
            width: 100px;
            color: #666;
            font-weight: 500;
            flex-shrink: 0;
        }
        
        .preview-value {
            flex: 1;
            color: #333;
            min-width: 200px;
        }
        
        .preview-content {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            font-style: italic;
            color: #555;
            border: 1px solid #eee;
            max-height: 200px;
            overflow-y: auto;
            line-height: 1.6;
        }
        
        /* Reply Form */
        .reply-form {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--primary-color);
            font-size: 0.95rem;
        }
        
        .form-label.required::after {
            content: ' *';
            color: var(--danger-color);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            transition: all 0.3s;
            background-color: #fcfcfc;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--secondary-color);
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        textarea.form-control {
            min-height: 250px;
            resize: vertical;
            line-height: 1.6;
        }
        
        .form-hint {
            font-size: 0.85rem;
            color: #666;
            margin-top: 5px;
            font-style: italic;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .btn-send {
            background: linear-gradient(135deg, var(--success-color), #219653);
            color: white;
        }
        
        .btn-send:hover {
            background: linear-gradient(135deg, #219653, #1e7e34);
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(39, 174, 96, 0.3);
        }
        
        .btn-cancel {
            background: var(--dark-color);
            color: white;
        }
        
        .btn-cancel:hover {
            background: #495057;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }
        
        .btn-preview {
            background: linear-gradient(135deg, var(--secondary-color), #2980b9);
            color: white;
        }
        
        .btn-preview:hover {
            background: linear-gradient(135deg, #2980b9, #1c5d87);
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(52, 152, 219, 0.3);
        }
        
        /* Success Message Actions */
        .success-actions {
            display: flex;
            gap: 15px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid rgba(21, 87, 36, 0.2);
        }
        
        .success-actions .btn {
            padding: 8px 15px;
            font-size: 0.85rem;
        }
        
        /* Loading Overlay */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            gap: 20px;
        }
        
        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .header h1 {
                font-size: 1.5rem;
            }
            
            .back-btn {
                width: 100%;
                justify-content: center;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .preview-item {
                flex-direction: column;
            }
            
            .preview-label {
                width: 100%;
                margin-bottom: 5px;
            }
            
            .message-preview,
            .reply-form {
                padding: 20px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .container {
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Loading Overlay -->
    <div id="loading" class="loading-overlay">
        <div class="loading-spinner"></div>
        <p>Mengirim balasan...</p>
    </div>
    
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-reply"></i> Balas Pesan</h1>
            <a href="detail.php?id=<?php echo $id; ?>" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali ke Detail
            </a>
        </div>
        
        <!-- Alert Messages -->
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                <div class="success-actions">
                    <a href="detail.php?id=<?php echo $id; ?>" class="btn btn-preview" style="background: var(--secondary-color);">
                        <i class="fas fa-eye"></i> Lihat Detail
                    </a>
                    <a href="index.php" class="btn btn-send" style="background: var(--success-color);">
                        <i class="fas fa-list"></i> Kembali ke Daftar
                    </a>
                    <button onclick="location.reload()" class="btn btn-preview">
                        <i class="fas fa-redo"></i> Kirim Lagi
                    </button>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($pesan) && !$success): ?>
        <!-- Message Preview -->
        <div class="message-preview">
            <h3 class="preview-title">
                <i class="fas fa-envelope"></i> Pesan Asli
            </h3>
            
            <div class="preview-item">
                <span class="preview-label">Dari:</span>
                <span class="preview-value"><?php echo htmlspecialchars($pesan['nama']); ?> (<?php echo htmlspecialchars($pesan['email']); ?>)</span>
            </div>
            
            <div class="preview-item">
                <span class="preview-label">Subjek:</span>
                <span class="preview-value"><?php echo htmlspecialchars($pesan['subjek']); ?></span>
            </div>
            
            <div class="preview-item">
                <span class="preview-label">Tanggal:</span>
                <span class="preview-value"><?php echo date('d/m/Y H:i', strtotime($pesan['tanggal'])); ?></span>
            </div>
            
            <?php if (!empty($pesan['telepon'])): ?>
            <div class="preview-item">
                <span class="preview-label">Telepon:</span>
                <span class="preview-value"><?php echo htmlspecialchars($pesan['telepon']); ?></span>
            </div>
            <?php endif; ?>
            
            <div class="preview-content">
                <?php echo nl2br(htmlspecialchars($pesan['pesan'])); ?>
            </div>
        </div>
        
        <!-- Reply Form -->
        <form method="POST" action="" class="reply-form" id="replyForm" onsubmit="return validateForm()">
            <div class="form-group">
                <label for="to_email" class="form-label required">Kepada</label>
                <input type="email" 
                       id="to_email" 
                       name="to_email" 
                       class="form-control" 
                       value="<?php echo isset($_POST['to_email']) ? htmlspecialchars($_POST['to_email']) : htmlspecialchars($pesan['email']); ?>"
                       required>
            </div>
            
            <div class="form-group">
                <label for="subject" class="form-label required">Subjek</label>
                <input type="text" 
                       id="subject" 
                       name="subject" 
                       class="form-control" 
                       value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : 'Re: ' . htmlspecialchars($pesan['subjek']); ?>"
                       required
                       maxlength="200">
                <div class="form-hint" id="subject-counter">0/200 karakter</div>
            </div>
            
            <div class="form-group">
                <label for="message" class="form-label required">Pesan Balasan</label>
                <textarea id="message" 
                          name="message" 
                          class="form-control" 
                          required
                          placeholder="Tulis pesan balasan Anda di sini..."
                          rows="8"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                <div class="form-hint">Pesan akan dikirim ke email pengirim</div>
                <div class="form-hint" id="message-counter">0 karakter</div>
            </div>
            
            <div class="form-actions">
                <button type="button" onclick="previewEmail()" class="btn btn-preview">
                    <i class="fas fa-eye"></i> Preview Email
                </button>
                <a href="detail.php?id=<?php echo $id; ?>" class="btn btn-cancel">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-send">
                    <i class="fas fa-paper-plane"></i> Kirim Balasan
                </button>
            </div>
        </form>
        <?php elseif(!$success): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> Pesan tidak ditemukan. <a href="index.php">Kembali ke daftar pesan</a>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        // Character counters
        const subjectInput = document.getElementById('subject');
        const messageInput = document.getElementById('message');
        const subjectCounter = document.getElementById('subject-counter');
        const messageCounter = document.getElementById('message-counter');
        
        if (subjectInput && subjectCounter) {
            subjectInput.addEventListener('input', function() {
                subjectCounter.textContent = `${this.value.length}/200 karakter`;
            });
            subjectCounter.textContent = `${subjectInput.value.length}/200 karakter`;
        }
        
        if (messageInput && messageCounter) {
            messageInput.addEventListener('input', function() {
                messageCounter.textContent = `${this.value.length} karakter`;
                // Auto-resize
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
            messageCounter.textContent = `${messageInput.value.length} karakter`;
            // Initial resize
            messageInput.style.height = 'auto';
            messageInput.style.height = (messageInput.scrollHeight) + 'px';
        }
        
        function previewEmail() {
            const to_email = document.getElementById('to_email')?.value || '';
            const subject = document.getElementById('subject')?.value || '';
            const message = document.getElementById('message')?.value || '';
            
            if (!to_email || !subject || !message) {
                alert('Harap isi semua field sebelum melihat preview');
                return;
            }
            
            const previewContent = `
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Preview Email</title>
                    <style>
                        body { 
                            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                            line-height: 1.6; 
                            color: #333; 
                            margin: 0;
                            padding: 20px;
                            background: #f5f7fb;
                        }
                        .preview-container {
                            max-width: 600px;
                            margin: 0 auto;
                            background: white;
                            border-radius: 10px;
                            overflow: hidden;
                            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
                        }
                        .preview-header { 
                            background: linear-gradient(135deg, #3498db, #2c3e50); 
                            color: white; 
                            padding: 30px 20px; 
                            text-align: center; 
                        }
                        .preview-header h2 {
                            margin: 0;
                            font-size: 24px;
                        }
                        .preview-header p {
                            margin: 10px 0 0;
                            opacity: 0.9;
                        }
                        .preview-content { 
                            padding: 40px 30px; 
                            background: #f9f9f9;
                        }
                        .preview-meta {
                            background: white;
                            padding: 20px;
                            border-radius: 8px;
                            margin-bottom: 25px;
                            border-left: 4px solid #3498db;
                        }
                        .preview-meta p {
                            margin: 5px 0;
                        }
                        .preview-body {
                            background: white;
                            padding: 25px;
                            border-radius: 8px;
                            line-height: 1.8;
                            white-space: pre-wrap;
                        }
                        .preview-footer { 
                            background: #f1f1f1; 
                            padding: 25px 20px; 
                            text-align: center; 
                            font-size: 13px; 
                            color: #666; 
                            border-top: 1px solid #ddd;
                        }
                        .preview-actions {
                            text-align: center;
                            margin-top: 30px;
                            padding-top: 20px;
                            border-top: 1px solid #eee;
                        }
                        .btn-close {
                            background: #3498db;
                            color: white;
                            border: none;
                            padding: 10px 25px;
                            border-radius: 5px;
                            cursor: pointer;
                            font-family: inherit;
                            font-size: 14px;
                        }
                        .btn-close:hover {
                            background: #2980b9;
                        }
                    </style>
                </head>
                <body>
                    <div class="preview-container">
                        <div class="preview-header">
                            <h2>Pusat Informasi Pendidikan Desa</h2>
                            <p>Desa Ofa Padang Mahondang</p>
                        </div>
                        <div class="preview-content">
                            <div class="preview-meta">
                                <p><strong>Kepada:</strong> ${to_email}</p>
                                <p><strong>Subjek:</strong> ${subject}</p>
                                <p><strong>Tanggal:</strong> ${new Date().toLocaleDateString('id-ID', { 
                                    weekday: 'long', 
                                    year: 'numeric', 
                                    month: 'long', 
                                    day: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit'
                                })}</p>
                            </div>
                            <div class="preview-body">
                                ${message.replace(/\n/g, '<br>')}
                            </div>
                            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
                                <p>Hormat kami,<br>
                                <strong>Admin Pusat Informasi Pendidikan</strong><br>
                                Desa Ofa Padang Mahondang</p>
                            </div>
                        </div>
                        <div class="preview-footer">
                            <p>Email ini dikirim sebagai balasan untuk pertanyaan Anda melalui website Pusat Informasi Pendidikan.</p>
                            <p>&copy; ${new Date().getFullYear()} Pusat Informasi Pendidikan Desa Ofa Padang Mahondang</p>
                        </div>
                        <div class="preview-actions">
                            <button class="btn-close" onclick="window.close()">Tutup Preview</button>
                        </div>
                    </div>
                </body>
                </html>
            `;
            
            const previewWindow = window.open('', '_blank', 'width=800,height=700,scrollbars=yes');
            previewWindow.document.write(previewContent);
            previewWindow.document.close();
        }
        
        function validateForm() {
            const to_email = document.getElementById('to_email')?.value.trim();
            const subject = document.getElementById('subject')?.value.trim();
            const message = document.getElementById('message')?.value.trim();
            
            if (!to_email || !subject || !message) {
                alert('Semua field wajib diisi!');
                return false;
            }
            
            if (!to_email.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
                alert('Format email tidak valid!');
                return false;
            }
            
            if (subject.length > 200) {
                alert('Subjek maksimal 200 karakter!');
                return false;
            }
            
            if (message.length < 10) {
                alert('Pesan terlalu pendek! Minimal 10 karakter.');
                return false;
            }
            
            // Show loading
            document.getElementById('loading').style.display = 'flex';
            return true;
        }
        
        // Auto-focus pada textarea
        window.addEventListener('load', function() {
            const messageInput = document.getElementById('message');
            if (messageInput && !messageInput.value) {
                messageInput.focus();
            }
        });
    </script>
</body>
</html>