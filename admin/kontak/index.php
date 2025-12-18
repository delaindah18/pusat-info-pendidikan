<?php
session_start();
require_once '../../config/config.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit();
}

$page_title = "Manajemen Kontak";
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Pagination
$limit = 15;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter status
$status = isset($_GET['status']) ? sanitize($_GET['status']) : 'all';
$filterQuery = '';

if ($status !== 'all') {
    $filterQuery = " WHERE status = :status";
}

try {
    // Query total records
    $totalQuery = "SELECT COUNT(*) as total FROM kontak" . $filterQuery;
    $totalStmt = $db->prepare($totalQuery);
    if ($status !== 'all') {
        $totalStmt->bindParam(':status', $status);
    }
    $totalStmt->execute();
    $totalResult = $totalStmt->fetch(PDO::FETCH_ASSOC);
    $totalRecords = $totalResult['total'];
    $totalPages = ceil($totalRecords / $limit);
    
    // Query data
    $query = "SELECT * FROM kontak" . $filterQuery . " ORDER BY tanggal DESC LIMIT :limit OFFSET :offset";
    $stmt = $db->prepare($query);
    
    if ($status !== 'all') {
        $stmt->bindParam(':status', $status);
    }
    
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $kontak = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Stats
    $statsQuery = "SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'unread' THEN 1 ELSE 0 END) as unread,
        SUM(CASE WHEN status = 'read' THEN 1 ELSE 0 END) as read_count,
        SUM(CASE WHEN status = 'replied' THEN 1 ELSE 0 END) as replied
        FROM kontak";
    $statsStmt = $db->prepare($statsQuery);
    $statsStmt->execute();
    $stats = $statsStmt->fetch(PDO::FETCH_ASSOC);
    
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
            max-width: 1200px;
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
        
        /* Stats */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card.total { border-top: 4px solid var(--primary-color); }
        .stat-card.unread { border-top: 4px solid var(--danger-color); }
        .stat-card.read { border-top: 4px solid var(--secondary-color); }
        .stat-card.replied { border-top: 4px solid var(--success-color); }
        
        .stat-card h3 {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .stat-card p {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Action Bar */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .filters {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .filter-select {
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            background: white;
        }
        
        .mark-all-read {
            background: var(--secondary-color);
            color: white;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }
        
        .mark-all-read:hover {
            background: #2980b9;
        }
        
        /* Table */
        .table-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #f8f9fa;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: var(--primary-color);
            border-bottom: 2px solid #dee2e6;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        tr.unread {
            background: #fff9e6;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-unread {
            background: #ffeaea;
            color: var(--danger-color);
        }
        
        .badge-read {
            background: #e3f2fd;
            color: var(--secondary-color);
        }
        
        .badge-replied {
            background: #e8f5e9;
            color: var(--success-color);
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-view {
            background: var(--secondary-color);
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-reply {
            background: var(--success-color);
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-delete {
            background: var(--danger-color);
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-view:hover {
            background: #2980b9;
        }
        
        .btn-reply:hover {
            background: #219653;
        }
        
        .btn-delete:hover {
            background: #c0392b;
        }
        
        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            margin-top: 30px;
            gap: 5px;
        }
        
        .pagination li {
            margin: 0 2px;
        }
        
        .pagination a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: white;
            color: var(--primary-color);
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            border: 1px solid #ddd;
        }
        
        .pagination a:hover,
        .pagination a.active {
            background: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .empty-state i {
            font-size: 3rem;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .action-bar {
                flex-direction: column;
                align-items: stretch;
            }
            
            .filters {
                flex-direction: column;
                align-items: stretch;
            }
            
            .filter-select {
                width: 100%;
            }
            
            .mark-all-read {
                justify-content: center;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-envelope"></i> Manajemen Kontak</h1>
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
        
        <!-- Stats -->
        <div class="stats-cards">
            <div class="stat-card total">
                <h3><?php echo $stats['total']; ?></h3>
                <p>Total Pesan</p>
            </div>
            <div class="stat-card unread">
                <h3><?php echo $stats['unread']; ?></h3>
                <p>Belum Dibaca</p>
            </div>
            <div class="stat-card read">
                <h3><?php echo $stats['read_count']; ?></h3>
                <p>Sudah Dibaca</p>
            </div>
            <div class="stat-card replied">
                <h3><?php echo $stats['replied']; ?></h3>
                <p>Sudah Dibalas</p>
            </div>
        </div>
        
        <!-- Action Bar -->
        <div class="action-bar">
            <div class="filters">
                <select class="filter-select" onchange="filterStatus(this.value)">
                    <option value="all" <?php echo $status === 'all' ? 'selected' : ''; ?>>Semua Status</option>
                    <option value="unread" <?php echo $status === 'unread' ? 'selected' : ''; ?>>Belum Dibaca</option>
                    <option value="read" <?php echo $status === 'read' ? 'selected' : ''; ?>>Sudah Dibaca</option>
                    <option value="replied" <?php echo $status === 'replied' ? 'selected' : ''; ?>>Sudah Dibalas</option>
                </select>
                
                <?php if ($stats['unread'] > 0): ?>
                    <a href="mark_all_read.php" class="mark-all-read" onclick="return confirm('Tandai semua pesan sebagai sudah dibaca?')">
                        <i class="fas fa-check-double"></i> Tandai Semua Sudah Dibaca
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Subjek</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($kontak)): ?>
                        <?php foreach ($kontak as $item): ?>
                            <tr class="<?php echo $item['status'] === 'unread' ? 'unread' : ''; ?>">
                                <td>
                                    <strong><?php echo htmlspecialchars($item['nama']); ?></strong>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($item['email']); ?>
                                </td>
                                <td title="<?php echo htmlspecialchars($item['subjek']); ?>">
                                    <?php echo htmlspecialchars(substr($item['subjek'], 0, 30)); ?>
                                    <?php if (strlen($item['subjek']) > 30) echo '...'; ?>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($item['tanggal'])); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $item['status']; ?>">
                                        <?php 
                                        $statusText = [
                                            'unread' => 'Belum Dibaca',
                                            'read' => 'Sudah Dibaca',
                                            'replied' => 'Sudah Dibalas'
                                        ];
                                        echo $statusText[$item['status']];
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="detail.php?id=<?php echo $item['id']; ?>" class="btn-view">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <?php if ($item['status'] !== 'replied'): ?>
                                            <a href="reply.php?id=<?php echo $item['id']; ?>" class="btn-reply">
                                                <i class="fas fa-reply"></i> Balas
                                            </a>
                                        <?php endif; ?>
                                        <button onclick="deletePesan(<?php echo $item['id']; ?>)" 
                                                class="btn-delete">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-envelope"></i>
                                    <h3>Tidak ada pesan ditemukan</h3>
                                    <p><?php echo $status !== 'all' ? 'Coba status lain' : 'Belum ada pesan masuk'; ?></p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <ul class="pagination">
                <?php if ($page > 1): ?>
                    <li>
                        <a href="?page=<?php echo $page - 1; ?><?php echo $status !== 'all' ? '&status=' . urlencode($status) : ''; ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li>
                        <a href="?page=<?php echo $i; ?><?php echo $status !== 'all' ? '&status=' . urlencode($status) : ''; ?>"
                           class="<?php echo $i == $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                    <li>
                        <a href="?page=<?php echo $page + 1; ?><?php echo $status !== 'all' ? '&status=' . urlencode($status) : ''; ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        <?php endif; ?>
        
        <!-- Summary -->
        <div style="margin-top: 20px; color: #666; font-size: 0.9rem;">
            <p>
                Menampilkan <?php echo count($kontak); ?> dari <?php echo $totalRecords; ?> pesan
                <?php if ($status !== 'all'): ?>
                    dengan status "<?php 
                        $statusText = [
                            'unread' => 'Belum Dibaca',
                            'read' => 'Sudah Dibaca',
                            'replied' => 'Sudah Dibalas'
                        ];
                        echo $statusText[$status];
                    ?>"
                <?php endif; ?>
            </p>
        </div>
    </div>
    
    <script>
        function filterStatus(status) {
            if (status === 'all') {
                window.location.href = 'index.php';
            } else {
                window.location.href = 'index.php?status=' + status;
            }
        }
        
        function deletePesan(id) {
            if (confirm('Apakah Anda yakin ingin menghapus pesan ini?')) {
                window.location.href = 'hapus.php?id=' + id;
            }
        }
    </script>
</body>
</html>