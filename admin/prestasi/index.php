<?php
session_start();
require_once '../../config/config.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit();
}

$page_title = "Manajemen Prestasi";
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter
$tingkat = isset($_GET['tingkat']) ? sanitize($_GET['tingkat']) : 'all';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$filterQuery = ' WHERE 1=1';
$params = [];

if ($tingkat !== 'all') {
    $filterQuery .= " AND tingkat = :tingkat";
    $params[':tingkat'] = $tingkat;
}

if (!empty($search)) {
    $filterQuery .= " AND (judul LIKE :search OR nama_pencapaian LIKE :search OR deskripsi LIKE :search)";
    $params[':search'] = "%$search%";
}

try {
    // Query total records
    $totalQuery = "SELECT COUNT(*) as total FROM prestasi" . $filterQuery;
    $totalStmt = $db->prepare($totalQuery);
    foreach ($params as $key => $value) {
        $totalStmt->bindValue($key, $value);
    }
    $totalStmt->execute();
    $totalResult = $totalStmt->fetch(PDO::FETCH_ASSOC);
    $totalRecords = $totalResult['total'];
    $totalPages = ceil($totalRecords / $limit);
    
    // Query data
    $query = "SELECT * FROM prestasi" . $filterQuery . " ORDER BY 
             CASE tingkat 
                 WHEN 'internasional' THEN 1
                 WHEN 'nasional' THEN 2
                 WHEN 'provinsi' THEN 3
                 WHEN 'kabupaten' THEN 4
                 WHEN 'kecamatan' THEN 5
                 WHEN 'desa' THEN 6
             END, tanggal DESC LIMIT :limit OFFSET :offset";
    $stmt = $db->prepare($query);
    
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $prestasi = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get tingkat stats
    $tingkatQuery = "SELECT tingkat, COUNT(*) as jumlah FROM prestasi GROUP BY tingkat ORDER BY 
                     CASE tingkat 
                         WHEN 'internasional' THEN 1
                         WHEN 'nasional' THEN 2
                         WHEN 'provinsi' THEN 3
                         WHEN 'kabupaten' THEN 4
                         WHEN 'kecamatan' THEN 5
                         WHEN 'desa' THEN 6
                     END";
    $tingkatStmt = $db->prepare($tingkatQuery);
    $tingkatStmt->execute();
    $tingkatStats = $tingkatStmt->fetchAll(PDO::FETCH_ASSOC);
    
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
            --international: #ffd700;
            --nasional: #c0c0c0;
            --provinsi: #cd7f32;
            --kabupaten: #3498db;
            --kecamatan: #27ae60;
            --desa: #9b59b6;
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
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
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
        
        .stat-card.internasional { border-color: var(--international); }
        .stat-card.nasional { border-color: var(--nasional); }
        .stat-card.provinsi { border-color: var(--provinsi); }
        .stat-card.kabupaten { border-color: var(--kabupaten); }
        .stat-card.kecamatan { border-color: var(--kecamatan); }
        .stat-card.desa { border-color: var(--desa); }
        .stat-card.total { border-color: var(--primary-color); }
        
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
        
        .thumbnail {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
        }
        
        .tingkat-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
        }
        
        .tingkat-internasional { background: var(--international); color: #333; }
        .tingkat-nasional { background: var(--nasional); color: #333; }
        .tingkat-provinsi { background: var(--provinsi); }
        .tingkat-kabupaten { background: var(--kabupaten); }
        .tingkat-kecamatan { background: var(--kecamatan); }
        .tingkat-desa { background: var(--desa); }
        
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
            <h1><i class="fas fa-trophy"></i> Manajemen Prestasi</h1>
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
            <?php foreach ($tingkatStats as $stat): ?>
                <div class="stat-card <?php echo $stat['tingkat']; ?>">
                    <h3><?php echo $stat['jumlah']; ?></h3>
                    <p><?php echo ucfirst($stat['tingkat']); ?></p>
                </div>
            <?php endforeach; ?>
            <div class="stat-card total">
                <h3><?php echo $totalRecords; ?></h3>
                <p>Total Prestasi</p>
            </div>
        </div>
        
        <!-- Action Bar -->
        <div class="action-bar">
            <div class="filters">
                <select class="filter-select" onchange="filterTingkat(this.value)">
                    <option value="all" <?php echo $tingkat === 'all' ? 'selected' : ''; ?>>Semua Tingkat</option>
                    <option value="internasional" <?php echo $tingkat === 'internasional' ? 'selected' : ''; ?>>Internasional</option>
                    <option value="nasional" <?php echo $tingkat === 'nasional' ? 'selected' : ''; ?>>Nasional</option>
                    <option value="provinsi" <?php echo $tingkat === 'provinsi' ? 'selected' : ''; ?>>Provinsi</option>
                    <option value="kabupaten" <?php echo $tingkat === 'kabupaten' ? 'selected' : ''; ?>>Kabupaten</option>
                    <option value="kecamatan" <?php echo $tingkat === 'kecamatan' ? 'selected' : ''; ?>>Kecamatan</option>
                    <option value="desa" <?php echo $tingkat === 'desa' ? 'selected' : ''; ?>>Desa</option>
                </select>
                
                <form method="GET" action="" class="search-form">
                    <input type="text" 
                           name="search" 
                           class="search-input" 
                           placeholder="Cari prestasi..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <?php if (!empty($search) || $tingkat !== 'all'): ?>
                        <a href="index.php" class="btn-edit" style="background: #6c757d;">
                            <i class="fas fa-times"></i> Reset
                        </a>
                    <?php endif; ?>
                </form>
            </div>
            
            <a href="tambah.php" class="add-btn">
                <i class="fas fa-plus"></i> Tambah Prestasi
            </a>
        </div>
        
        <!-- Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Pencapaian</th>
                        <th>Tingkat</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($prestasi)): ?>
                        <?php foreach ($prestasi as $item): ?>
                            <tr>
                                <td>
                                    <?php if ($item['gambar']): ?>
                                        <img src="../../assets/uploads/prestasi/<?php echo $item['gambar']; ?>" 
                                             alt="Thumbnail" 
                                             class="thumbnail">
                                    <?php else: ?>
                                        <span style="color: #999;">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars(substr($item['judul'], 0, 30)); ?></strong>
                                    <?php if (strlen($item['judul']) > 30) echo '...'; ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($item['nama_pencapaian'] ?: '-'); ?>
                                    <?php if ($item['penghargaan']): ?>
                                        <br><small><?php echo htmlspecialchars($item['penghargaan']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="tingkat-badge tingkat-<?php echo $item['tingkat']; ?>">
                                        <?php echo ucfirst($item['tingkat']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($item['tanggal'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit.php?id=<?php echo $item['id']; ?>" class="btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="../../modules/prestasi/index.php#prestasi-<?php echo $item['id']; ?>" 
                                           target="_blank" 
                                           class="btn-view">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <button onclick="deletePrestasi(<?php echo $item['id']; ?>)" 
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
                                    <i class="fas fa-trophy"></i>
                                    <h3>Tidak ada prestasi ditemukan</h3>
                                    <p><?php echo !empty($search) || $tingkat !== 'all' ? 'Coba filter lain' : 'Mulai dengan menambahkan prestasi pertama'; ?></p>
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
                        <a href="?page=<?php echo $page - 1; ?><?php echo $tingkat !== 'all' ? '&tingkat=' . urlencode($tingkat) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li>
                        <a href="?page=<?php echo $i; ?><?php echo $tingkat !== 'all' ? '&tingkat=' . urlencode($tingkat) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>"
                           class="<?php echo $i == $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                    <li>
                        <a href="?page=<?php echo $page + 1; ?><?php echo $tingkat !== 'all' ? '&tingkat=' . urlencode($tingkat) : ''; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        <?php endif; ?>
        
        <!-- Summary -->
        <div style="margin-top: 20px; color: #666; font-size: 0.9rem;">
            <p>
                Menampilkan <?php echo count($prestasi); ?> dari <?php echo $totalRecords; ?> prestasi
                <?php if ($tingkat !== 'all'): ?>
                    dengan tingkat "<?php echo ucfirst($tingkat); ?>"
                <?php endif; ?>
                <?php if (!empty($search)): ?>
                    untuk pencarian "<?php echo htmlspecialchars($search); ?>"
                <?php endif; ?>
            </p>
        </div>
    </div>
    
    <script>
        function filterTingkat(tingkat) {
            const url = new URL(window.location.href);
            url.searchParams.set('tingkat', tingkat);
            url.searchParams.set('page', '1');
            window.location.href = url.toString();
        }
        
        function deletePrestasi(id) {
            if (confirm('Apakah Anda yakin ingin menghapus prestasi ini?')) {
                window.location.href = 'hapus.php?id=' + id;
            }
        }
    </script>
</body>
</html>