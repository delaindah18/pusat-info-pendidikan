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

// Sanitize dan validasi ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Validasi ID
if (!$id || $id <= 0) {
    header('Location: index.php?error=ID tidak valid');
    exit();
}

$page_title = "Detail Pesan";
$error = '';
$success = '';

try {
    // Update status menjadi read jika masih unread
    $updateQuery = "UPDATE kontak SET status = 'read' WHERE id = :id AND status = 'unread'";
    $updateStmt = $db->prepare($updateQuery);
    $updateStmt->bindParam(':id', $id, PDO::PARAM_INT);
    $updateStmt->execute();
    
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
        
        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
        }
        
        .alert-error {
            background-color: #fee;
            border-left: 4px solid var(--danger-color);
            color: #d32f2f;
        }
        
        .alert-success {
            background-color: #e8f5e9;
            border-left: 4px solid var(--success-color);
            color: #2e7d32;
        }
        
        .alert i {
            font-size: 18px;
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
        
        /* Message Card */
        .message-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .message-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 25px 30px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .message-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .message-subject {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 10px;
            line-height: 1.4;
            font-weight: 600;
        }
        
        .message-info {
            display: flex;
            gap: 25px;
            font-size: 0.95rem;
            color: #555;
            flex-wrap: wrap;
        }
        
        .message-info-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .message-info-item i {
            color: var(--secondary-color);
            width: 16px;
        }
        
        .message-status {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-unread { 
            background: #ffeaea; 
            color: var(--danger-color); 
            border: 1px solid #ffcdd2;
        }
        .status-read { 
            background: #e3f2fd; 
            color: var(--secondary-color);
            border: 1px solid #bbdefb;
        }
        .status-replied { 
            background: #e8f5e9; 
            color: var(--success-color);
            border: 1px solid #c8e6c9;
        }
        
        .message-body {
            padding: 30px;
            line-height: 1.7;
        }
        
        .message-content {
            font-size: 1.05rem;
            white-space: pre-wrap;
            margin-bottom: 30px;
            background: #fafafa;
            padding: 25px;
            border-radius: 8px;
            border-left: 4px solid var(--secondary-color);
        }
        
        .message-actions {
            display: flex;
            gap: 15px;
            padding: 20px 30px;
            border-top: 1px solid #eee;
            background: #f8f9fa;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .btn-reply {
            background: linear-gradient(135deg, var(--success-color), #219653);
            color: white;
        }
        
        .btn-reply:hover {
            background: linear-gradient(135deg, #219653, #1e7e34);
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(39, 174, 96, 0.3);
        }
        
        .btn-delete {
            background: linear-gradient(135deg, var(--danger-color), #c0392b);
            color: white;
        }
        
        .btn-delete:hover {
            background: linear-gradient(135deg, #c0392b, #a93226);
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(231, 76, 60, 0.3);
        }
        
        .btn-archive {
            background: linear-gradient(135deg, var(--warning-color), #e67e22);
            color: white;
        }
        
        .btn-archive:hover {
            background: linear-gradient(135deg, #e67e22, #d35400);
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(243, 156, 18, 0.3);
        }
        
        .btn-print {
            background: linear-gradient(135deg, var(--secondary-color), #2980b9);
            color: white;
        }
        
        .btn-print:hover {
            background: linear-gradient(135deg, #2980b9, #1c5d87);
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(52, 152, 219, 0.3);
        }
        
        /* Reply Section */
        .reply-section {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 30px;
        }
        
        .reply-title {
            font-size: 1.3rem;
            color: var(--primary-color);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .reply-form .form-group {
            margin-bottom: 20px;
        }
        
        .reply-form .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--primary-color);
            font-size: 0.95rem;
        }
        
        .reply-form .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            transition: border 0.3s;
            background-color: #fcfcfc;
        }
        
        .reply-form .form-control:focus {
            outline: none;
            border-color: var(--secondary-color);
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .reply-form .form-control[readonly] {
            background-color: #f5f5f5;
            color: #777;
            cursor: not-allowed;
        }
        
        .reply-form textarea.form-control {
            min-height: 150px;
            resize: vertical;
            line-height: 1.6;
        }
        
        /* Loading Spinner */
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
            color: var(--secondary-color);
        }
        
        /* Print Styles */
        @media print {
            .no-print, .message-actions, .reply-section, .header, .alert {
                display: none !important;
            }
            
            body {
                background: white;
                padding: 0;
            }
            
            .message-card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
            
            .message-content {
                background: white;
                border: none;
                padding: 0;
            }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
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
            
            .message-meta {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .message-info {
                flex-direction: column;
                gap: 10px;
            }
            
            .message-header,
            .message-body {
                padding: 20px;
            }
            
            .message-content {
                padding: 15px;
            }
            
            .message-actions {
                padding: 15px;
            }
            
            .btn {
                flex: 1;
                min-width: 150px;
                justify-content: center;
            }
            
            .reply-section {
                padding: 20px;
            }
        }
        
        @media (max-width: 480px) {
            .message-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
            
            body {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Error Message -->
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-envelope-open-text"></i> Detail Pesan</h1>
            <a href="index.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>
        
        <?php if (isset($pesan)): ?>
        <!-- Message Card -->
        <div class="message-card">
            <div class="message-header">
                <div class="message-meta">
                    <div class="message-info">
                        <div class="message-info-item">
                            <i class="fas fa-user"></i>
                            <strong>Dari:</strong> <?php echo htmlspecialchars($pesan['nama']); ?>
                        </div>
                        <div class="message-info-item">
                            <i class="fas fa-envelope"></i>
                            <strong>Email:</strong> <?php echo htmlspecialchars($pesan['email']); ?>
                        </div>
                        <div class="message-info-item">
                            <i class="fas fa-clock"></i>
                            <strong>Tanggal:</strong> <?php echo date('d/m/Y H:i', strtotime($pesan['tanggal'])); ?>
                        </div>
                        <?php if (!empty($pesan['telepon'])): ?>
                        <div class="message-info-item">
                            <i class="fas fa-phone"></i>
                            <strong>Telepon:</strong> <?php echo htmlspecialchars($pesan['telepon']); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <span class="message-status status-<?php echo htmlspecialchars($pesan['status']); ?>">
                        <?php 
                        $statusText = [
                            'unread' => 'Belum Dibaca',
                            'read' => 'Sudah Dibaca',
                            'replied' => 'Sudah Dibalas'
                        ];
                        echo $statusText[$pesan['status']] ?? $pesan['status'];
                        ?>
                    </span>
                </div>
                
                <h2 class="message-subject"><?php echo htmlspecialchars($pesan['subjek']); ?></h2>
            </div>
            
            <div class="message-body">
                <div class="message-content">
                    <?php echo nl2br(htmlspecialchars($pesan['pesan'])); ?>
                </div>
            </div>
            
            <div class="message-actions">
                <a href="reply.php?id=<?php echo $id; ?>" class="btn btn-reply">
                    <i class="fas fa-reply"></i> Balas Pesan
                </a>
                <button onclick="printMessage()" class="btn btn-print">
                    <i class="fas fa-print"></i> Cetak
                </button>
                <button onclick="archiveMessage(<?php echo $id; ?>)" class="btn btn-archive">
                    <i class="fas fa-archive"></i> Arsipkan
                </button>
                <button onclick="deleteMessage(<?php echo $id; ?>)" class="btn btn-delete">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
        </div>
        
        <!-- Reply Section -->
        <?php if ($pesan['status'] !== 'replied'): ?>
            <div class="reply-section">
                <h3 class="reply-title">
                    <i class="fas fa-reply"></i> Balas Pesan
                </h3>
                
                <form method="POST" action="reply.php" class="reply-form" id="replyForm">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    
                    <div class="form-group">
                        <label for="to_email" class="form-label">Kepada</label>
                        <input type="email" 
                               id="to_email" 
                               name="to_email" 
                               class="form-control" 
                               value="<?php echo htmlspecialchars($pesan['email']); ?>"
                               readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject" class="form-label">Subjek</label>
                        <input type="text" 
                               id="subject" 
                               name="subject" 
                               class="form-control" 
                               value="Re: <?php echo htmlspecialchars($pesan['subjek']); ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message" class="form-label">Pesan Balasan</label>
                        <textarea id="message" 
                                  name="message" 
                                  class="form-control"
                                  placeholder="Tulis pesan balasan Anda di sini..."
                                  required
                                  rows="6"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-reply" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Kirim Balasan
                    </button>
                </form>
            </div>
        <?php endif; ?>
        
        <?php else: ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> Pesan tidak ditemukan.
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        function printMessage() {
            const printContent = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Cetak Pesan - <?php echo isset($pesan) ? htmlspecialchars($pesan['subjek']) : 'Detail Pesan'; ?></title>
                    <style>
                        body { 
                            font-family: Arial, sans-serif; 
                            margin: 30px; 
                            line-height: 1.6;
                            color: #333;
                        }
                        .header { 
                            margin-bottom: 30px;
                            padding-bottom: 15px;
                            border-bottom: 2px solid #eee;
                        }
                        h1 { 
                            color: #2c3e50; 
                            margin-bottom: 20px;
                        }
                        .meta { 
                            color: #555;
                            margin-bottom: 25px;
                            background: #f8f9fa;
                            padding: 15px;
                            border-radius: 5px;
                        }
                        .meta p {
                            margin: 5px 0;
                        }
                        .content { 
                            line-height: 1.8;
                            white-space: pre-wrap;
                            background: #fafafa;
                            padding: 20px;
                            border-radius: 5px;
                            border-left: 4px solid #3498db;
                        }
                        .footer {
                            margin-top: 40px;
                            text-align: center;
                            color: #777;
                            font-size: 0.9rem;
                            border-top: 1px solid #eee;
                            padding-top: 15px;
                        }
                        @media print {
                            .no-print { display: none; }
                        }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h1><?php echo isset($pesan) ? htmlspecialchars($pesan['subjek']) : ''; ?></h1>
                    </div>
                    <div class="meta">
                        <p><strong>Dari:</strong> <?php echo isset($pesan) ? htmlspecialchars($pesan['nama']) : ''; ?></p>
                        <p><strong>Email:</strong> <?php echo isset($pesan) ? htmlspecialchars($pesan['email']) : ''; ?></p>
                        <?php if (isset($pesan) && !empty($pesan['telepon'])): ?>
                        <p><strong>Telepon:</strong> <?php echo htmlspecialchars($pesan['telepon']); ?></p>
                        <?php endif; ?>
                        <p><strong>Tanggal:</strong> <?php echo isset($pesan) ? date('d/m/Y H:i', strtotime($pesan['tanggal'])) : ''; ?></p>
                        <p><strong>Status:</strong> <?php 
                            if (isset($pesan)) {
                                $statusText = [
                                    'unread' => 'Belum Dibaca',
                                    'read' => 'Sudah Dibaca',
                                    'replied' => 'Sudah Dibalas'
                                ];
                                echo $statusText[$pesan['status']] ?? $pesan['status'];
                            }
                        ?></p>
                    </div>
                    <div class="content">
                        <?php echo isset($pesan) ? nl2br(htmlspecialchars($pesan['pesan'])) : ''; ?>
                    </div>
                    <div class="footer">
                        <p>Dicetak pada: <?php echo date('d/m/Y H:i'); ?></p>
                    </div>
                    <div class="no-print" style="margin-top: 30px; text-align: center;">
                        <button onclick="window.close()" style="padding: 10px 20px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer;">Tutup</button>
                    </div>
                </body>
                </html>
            `;
            
            const printWindow = window.open('', '_blank');
            printWindow.document.write(printContent);
            printWindow.document.close();
            printWindow.focus();
            
            // Auto print after content loads
            setTimeout(() => {
                printWindow.print();
            }, 250);
        }
        
        function archiveMessage(id) {
            if (confirm('Apakah Anda yakin ingin mengarsipkan pesan ini?')) {
                showLoading();
                window.location.href = 'archive.php?id=' + id;
            }
        }
        
        function deleteMessage(id) {
            if (confirm('Apakah Anda yakin ingin menghapus pesan ini? Tindakan ini tidak dapat dibatalkan.')) {
                showLoading();
                window.location.href = 'hapus.php?id=' + id;
            }
        }
        
        function showLoading() {
            // Anda bisa menambahkan overlay loading di sini
            document.body.style.cursor = 'wait';
        }
        
        // Form validation
        document.getElementById('replyForm')?.addEventListener('submit', function(e) {
            const subject = document.getElementById('subject').value.trim();
            const message = document.getElementById('message').value.trim();
            
            if (!subject || !message) {
                e.preventDefault();
                alert('Harap isi semua field yang diperlukan!');
                return false;
            }
        });
    </script>
</body>
</html>