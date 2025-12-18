<?php
session_start();
require_once '../../config/config.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit();
}

$page_title = "Manajemen Informasi";
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter
$kategori = isset($_GET['kategori']) ? sanitize($_GET['kategori']) : 'all';
$status = isset($_GET['status']) ? sanitize($_GET['status']) : 'all';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$filterQuery = ' WHERE 1=1';
$params = [];

if ($kategori !== 'all') {
    $filterQuery .= " AND kategori = :kategori";
    $params[':kategori'] = $kategori;
}

if ($status !== 'all') {
    $filterQuery .= " AND status = :status";
    $params[':status'] = $status;
}

if (!empty($search)) {
    $filterQuery .= " AND (judul LIKE :search OR konten LIKE :search)";
    $params[':search'] = "%$search%";
}

try {
    // Query total records
    $totalQuery = "SELECT COUNT(*) as total FROM informasi" . $filterQuery;
    $totalStmt = $db->prepare($totalQuery);
    foreach ($params as $key => $value) {
        $totalStmt->bindValue($key, $value);
    }
    $totalStmt->execute();
    $totalResult = $totalStmt->fetch(PDO::FETCH_ASSOC);
    $totalRecords = $totalResult['total'];
    $totalPages = ceil($totalRecords / $limit);
    
    // Query data
    $query = "SELECT * FROM informasi" . $filterQuery . " ORDER BY tanggal DESC LIMIT :limit OFFSET :offset";
    $stmt = $db->prepare($query);
    
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $informasi = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get kategori stats
    $kategoriQuery = "SELECT kategori, COUNT(*) as jumlah FROM informasi GROUP BY kategori";
    $kategoriStmt = $db->prepare($kategoriQuery);
    $kategoriStmt->execute();
    $kategoriStats = $kategoriStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get status stats
    $statusQuery = "SELECT status, COUNT(*) as jumlah FROM informasi GROUP BY status";
    $statusStmt = $db->prepare($statusQuery);
    $statusStmt->execute();
    $statusStats = $statusStmt->fetchAll(PDO::FETCH_ASSOC);
    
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
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            text-align: center;
            border-top: 4px solid;
        }
        
        .stat-card.pengumuman { border-color: #3498db; }
        .stat-card.akademik { border-color: #27ae60; }
        .stat-card.beasiswa { border-color: #f39c12; }
        .stat-card.event { border-color: #9b59b6; }
        .stat-card['non-akademik'] { border-color: #e74c3c; }
        .stat-card.active { border-color: var(--success-color); }
        .stat-card.inactive { border-color: var(--danger-color); }
        
        .stat-card h3 {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 5px;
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
            flex-wrap: wrap;
        }
        
        .filter-select {
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            background: white;
        }
        
        .search-form {
            display: flex;
            gap: 10px;
        }
        
        .search-input {
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            min-width: 250px;
            font-family: 'Poppins', sans-serif;
        }
        
        .search-btn {
            background: var(--secondary-color);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .search-btn:hover {
            background: #2980b9;
        }
        
        .add-btn {
            background: var(--success-color);
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .add-btn:hover {
            background: #219653;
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
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .kategori-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
        }
        
        .kategori-pengumuman { background: #3498db; }
        .kategori-akademik { background: #27ae60; }
        .kategori-beasiswa { background: #f39c12; }
        .kategori-event { background: #9b59b6; }
        .kategori-non-akademik { background: #e74c3c; }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-active { background: #e8f5e9; color: var(--success-color); }
        .status-inactive { background: #ffebee; color: var(--danger-color); }
        
        .file-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            background: #e3f2fd;
            color: var(--secondary-color);
            border-radius: 15px;
            font-size: 0.75rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-edit {
            background: var(--warning-color);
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
        
        .btn-view {
            background: var(--secondary-color);
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-edit:hover {
            background: #e67e22;
        }
        
        .btn-delete:hover {
            background: #c0392b;
        }
        
        .btn-view:hover {
            background: #2980b9;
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
            
            .filter-select,
            .search-input {
                width: 100%;
            }
            
            .search-form {
                flex-direction: column;
            }
            
            .add-btn {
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
            <h1><i class="fas fa-info-circle"></i> Manajemen Informasi</h1>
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
            <?php foreach ($kategoriStats as $stat): ?>
                <div class="stat-card <?php echo $stat['kategori']; ?>">
                    <h3><?php echo $stat['jumlah']; ?></h3>
                    <p><?php echo ucfirst($stat['kategori']); ?></p>
                </div>
            <?php endforeach; ?>
            <?php foreach ($statusStats as $stat): ?>
                <div class="stat-card <?php echo $stat['status']; ?>">
                    <h3><?php echo $stat['jumlah']; ?></h3>
                    <p><?php echo ucfirst($stat['status']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Action Bar -->
        <div class="action-bar">
            <div class="filters">
                <select class="filter-select" onchange="filterKategori(this.value)">
                    <option value="all" <?php echo $kategori === 'all' ? 'selected' : ''; ?>>Semua Kategori</option>
                    <option value="pengumuman" <?php echo $kategori === 'pengumuman' ? 'selected' : ''; ?>>Pengumuman</option>
                    <option value="akademik" <?php echo $kategori === 'akademik' ? 'selected' : ''; ?>>Akademik</option>
                    <option value="beasiswa" <?php echo $kategori === 'beasiswa' ? 'selected' : ''; ?>>Beasiswa</option>
                    <option value="event" <?php echo $kategori === 'event' ? 'selected' : ''; ?>>Event</option>
                    <option value="non-akademik" <?php echo $kategori === 'non-akademik' ? 'selected' : ''; ?>>Non-Akademik</option>
                </select>
                
                <select class="filter-select" onchange="filterStatus(this.value)">
                    <option value="all" <?php echo $status === 'all' ? 'selected' : ''; ?>>Semua Status</option>
                    <option value="active" <?php echo $status === 'active' ? 'selected' : ''; ?>>Aktif</option>
                    <option value="inactive" <?php echo $status === 'inactive' ? 'selected' : ''; ?>>Tidak Aktif</option>
                </select>
                
                <form method="GET" action="" class="search-form">
                    <input type="text" 
                           name="search" 
                           class="search-input" 
                           placeholder="Cari informasi..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <?php if (!empty($search) || $kategori !== 'all' || $status !== 'all'): ?>
                        <a href="index.php" class="btn-edit" style="background: #6c757d;">
                            <i class="fas fa-times"></i> Reset
                        </a>
                    <?php endif; ?>
                </form>
            </div>
            
            <a href="tambah.php" class="add-btn">
                <i class="fas fa-plus"></i> Tambah Informasi
            </a>
        </div>
        
        <!-- Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>File</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($informasi)): ?>
                        <?php foreach ($informasi as $item): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars(substr($item['judul'], 0, 40)); ?></strong>
                                    <?php if (strlen($item['judul']) > 40) echo '...'; ?>
                                </td>
                                <td>
                                    <span class="kategori-badge kategori-<?php echo $item['kategori']; ?>">
                                        <?php echo ucfirst($item['kategori']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $item['status']; ?>">
                                        <?php echo ucfirst($item['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($item['tanggal'])); ?></td>
                                <td>
                                    <?php if ($item['file']): ?>
                                        <span class="file-badge">
                                            <i class="fas fa-file-pdf"></i> PDF
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #999;">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit.php?id=<?php echo $item['id']; ?>" class="btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="../../modules/informasi/detail.php?id=<?php echo $item['id']; ?>" 
                                           target="_blank" 
                                           class="btn-view">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <button onclick="deleteInformasi(<?php echo $item['id']; ?>)" 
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
                                    <i class="fas fa-info-circle"></i>
                                    <h3>Tidak ada informasi ditemukan</h3>
                                    <p><?php echo !empty($search) || $kategori !== 'all' || $status !== 'all' ? 'Coba filter lain' : 'Mulai dengan menambahkan informasi pertama'; ?></p>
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
                        <a href="?page=<?php echo $page - 1; ?><?php echo $kategori !== 'all' ? '&kategori=' . urlencode($kategori) : ''; ?><?php echo $status !== 'all' ? '&status=' . urlencode($status) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li>
                        <a href="?page=<?php echo $i; ?><?php echo $kategori !== 'all' ? '&kategori=' . urlencode($kategori) : ''; ?><?php echo $status !== 'all' ? '&status=' . urlencode($status) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>"
                           class="<?php echo $i == $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                    <li>
                        <a href="?page=<?php echo $page + 1; ?><?php echo $kategori !== 'all' ? '&kategori=' . urlencode($kategori) : ''; ?><?php echo $status !== 'all' ? '&status=' . urlencode($status) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        <?php endif; ?>
        
        <!-- Summary -->
        <div style="margin-top: 20px; color: #666; font-size: 0.9rem;">
            <p>
                Menampilkan <?php echo count($informasi); ?> dari <?php echo $totalRecords; ?> informasi
                <?php if ($kategori !== 'all'): ?>
                    dalam kategori "<?php echo ucfirst($kategori); ?>"
                <?php endif; ?>
                <?php if ($status !== 'all'): ?>
                    dengan status "<?php echo ucfirst($status); ?>"
                <?php endif; ?>
                <?php if (!empty($search)): ?>
                    untuk pencarian "<?php echo htmlspecialchars($search); ?>"
                <?php endif; ?>
            </p>
        </div>
    </div>
    
    <script>
        function filterKategori(kategori) {
            const url = new URL(window.location.href);
            url.searchParams.set('kategori', kategori);
            url.searchParams.set('page', '1');
            window.location.href = url.toString();
        }
        
        function filterStatus(status) {
            const url = new URL(window.location.href);
            url.searchParams.set('status', status);
            url.searchParams.set('page', '1');
            window.location.href = url.toString();
        }
        
        function deleteInformasi(id) {
            if (confirm('Apakah Anda yakin ingin menghapus informasi ini?')) {
                window.location.href = 'hapus.php?id=' + id;
            }
        }
    </script>
</body>
</html>