<?php
session_start();
require_once '../../config/config.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit();
}

$page_title = "Manajemen Galeri";
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Pagination
$limit = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter kategori
$kategori = isset($_GET['kategori']) ? sanitize($_GET['kategori']) : '';
$filterQuery = '';

if (!empty($kategori) && $kategori !== 'all') {
    $filterQuery = " WHERE kategori = :kategori";
}

try {
    // Query total records
    $totalQuery = "SELECT COUNT(*) as total FROM galeri" . $filterQuery;
    $totalStmt = $db->prepare($totalQuery);
    if (!empty($kategori) && $kategori !== 'all') {
        $totalStmt->bindParam(':kategori', $kategori);
    }
    $totalStmt->execute();
    $totalResult = $totalStmt->fetch(PDO::FETCH_ASSOC);
    $totalRecords = $totalResult['total'];
    $totalPages = ceil($totalRecords / $limit);
    
    // Query data
    $query = "SELECT * FROM galeri" . $filterQuery . " ORDER BY tanggal DESC LIMIT :limit OFFSET :offset";
    $stmt = $db->prepare($query);
    
    if (!empty($kategori) && $kategori !== 'all') {
        $stmt->bindParam(':kategori', $kategori);
    }
    
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $galeri = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get kategori stats
    $kategoriQuery = "SELECT kategori, COUNT(*) as jumlah FROM galeri GROUP BY kategori";
    $kategoriStmt = $db->prepare($kategoriQuery);
    $kategoriStmt->execute();
    $kategoriStats = $kategoriStmt->fetchAll(PDO::FETCH_ASSOC);
    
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
            max-width: 1400px;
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
        
        /* Gallery Grid */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .gallery-item {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }
        
        .gallery-item:hover {
            transform: translateY(-5px);
        }
        
        .gallery-image {
            position: relative;
            height: 180px;
            overflow: hidden;
        }
        
        .gallery-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        
        .gallery-item:hover .gallery-image img {
            transform: scale(1.05);
        }
        
        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        
        .gallery-actions {
            display: flex;
            gap: 10px;
        }
        
        .gallery-btn {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            text-decoration: none;
            font-size: 1.1rem;
            transition: all 0.3s;
        }
        
        .gallery-btn:hover {
            background: var(--secondary-color);
            color: white;
        }
        
        .gallery-info {
            padding: 15px;
        }
        
        .gallery-title {
            font-size: 1rem;
            color: var(--primary-color);
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .gallery-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: #666;
        }
        
        .gallery-category {
            background: #e3f2fd;
            color: var(--secondary-color);
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.75rem;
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
        }
        
        .stat-card h3 {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .stat-card p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .empty-state {
            grid-column: 1 / -1;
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
            
            .add-btn {
                justify-content: center;
            }
            
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
        }
        
        @media (max-width: 480px) {
            .gallery-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-images"></i> Manajemen Galeri</h1>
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
                <div class="stat-card">
                    <h3><?php echo $stat['jumlah']; ?></h3>
                    <p><?php echo ucfirst($stat['kategori']); ?></p>
                </div>
            <?php endforeach; ?>
            <div class="stat-card">
                <h3><?php echo $totalRecords; ?></h3>
                <p>Total Gambar</p>
            </div>
        </div>
        
        <!-- Action Bar -->
        <div class="action-bar">
            <div class="filters">
                <select class="filter-select" onchange="filterKategori(this.value)">
                    <option value="all" <?php echo empty($kategori) || $kategori === 'all' ? 'selected' : ''; ?>>Semua Kategori</option>
                    <option value="kegiatan" <?php echo $kategori === 'kegiatan' ? 'selected' : ''; ?>>Kegiatan</option>
                    <option value="prestasi" <?php echo $kategori === 'prestasi' ? 'selected' : ''; ?>>Prestasi</option>
                    <option value="fasilitas" <?php echo $kategori === 'fasilitas' ? 'selected' : ''; ?>>Fasilitas</option>
                    <option value="lainnya" <?php echo $kategori === 'lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                </select>
                
                <?php if (!empty($kategori) && $kategori !== 'all'): ?>
                    <a href="index.php" class="add-btn" style="background: #6c757d;">
                        <i class="fas fa-times"></i> Reset Filter
                    </a>
                <?php endif; ?>
            </div>
            
            <a href="tambah.php" class="add-btn">
                <i class="fas fa-plus"></i> Tambah Gambar
            </a>
        </div>
        
        <!-- Gallery Grid -->
        <?php if (!empty($galeri)): ?>
            <div class="gallery-grid">
                <?php foreach ($galeri as $item): ?>
                    <div class="gallery-item">
                        <div class="gallery-image">
                            <img src="../../assets/uploads/galeri/<?php echo $item['gambar']; ?>" 
                                 alt="<?php echo htmlspecialchars($item['judul']); ?>"
                                 loading="lazy">
                            <div class="gallery-overlay">
                                <div class="gallery-actions">
                                    <a href="edit.php?id=<?php echo $item['id']; ?>" class="gallery-btn">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="../../assets/uploads/galeri/<?php echo $item['gambar']; ?>" 
                                       target="_blank" 
                                       class="gallery-btn">
                                        <i class="fas fa-expand"></i>
                                    </a>
                                    <button onclick="deleteGambar(<?php echo $item['id']; ?>)" 
                                            class="gallery-btn" 
                                            style="border: none; cursor: pointer;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="gallery-info">
                            <h3 class="gallery-title" title="<?php echo htmlspecialchars($item['judul']); ?>">
                                <?php echo htmlspecialchars(substr($item['judul'], 0, 30)); ?>
                                <?php if (strlen($item['judul']) > 30) echo '...'; ?>
                            </h3>
                            <div class="gallery-meta">
                                <span><?php echo date('d/m/Y', strtotime($item['tanggal'])); ?></span>
                                <span class="gallery-category"><?php echo ucfirst($item['kategori']); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-images"></i>
                <h3>Tidak ada gambar ditemukan</h3>
                <p><?php echo !empty($kategori) && $kategori !== 'all' ? 'Coba kategori lain' : 'Mulai dengan menambahkan gambar pertama'; ?></p>
            </div>
        <?php endif; ?>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <ul class="pagination">
                <?php if ($page > 1): ?>
                    <li>
                        <a href="?page=<?php echo $page - 1; ?><?php echo !empty($kategori) ? '&kategori=' . urlencode($kategori) : ''; ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li>
                        <a href="?page=<?php echo $i; ?><?php echo !empty($kategori) ? '&kategori=' . urlencode($kategori) : ''; ?>"
                           class="<?php echo $i == $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                    <li>
                        <a href="?page=<?php echo $page + 1; ?><?php echo !empty($kategori) ? '&kategori=' . urlencode($kategori) : ''; ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        <?php endif; ?>
        
        <!-- Summary -->
        <div style="margin-top: 20px; color: #666; font-size: 0.9rem; text-align: center;">
            <p>
                Menampilkan <?php echo count($galeri); ?> dari <?php echo $totalRecords; ?> gambar
                <?php if (!empty($kategori) && $kategori !== 'all'): ?>
                    dalam kategori "<?php echo ucfirst($kategori); ?>"
                <?php endif; ?>
            </p>
        </div>
    </div>
    
    <script>
        function filterKategori(kategori) {
            if (kategori === 'all') {
                window.location.href = 'index.php';
            } else {
                window.location.href = 'index.php?kategori=' + kategori;
            }
        }
        
        function deleteGambar(id) {
            if (confirm('Apakah Anda yakin ingin menghapus gambar ini?')) {
                window.location.href = 'hapus.php?id=' + id;
            }
        }
    </script>
</body>
</html>