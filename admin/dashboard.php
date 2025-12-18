<?php
session_start();
require_once '../config/config.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Hitung statistik
try {
    // Jumlah berita
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM berita");
    $stmt->execute();
    $totalBerita = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Jumlah berita hari ini
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM berita WHERE DATE(tanggal) = CURDATE()");
    $stmt->execute();
    $beritaHariIni = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Jumlah galeri
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM galeri");
    $stmt->execute();
    $totalGaleri = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Jumlah prestasi
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM prestasi");
    $stmt->execute();
    $totalPrestasi = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Jumlah informasi aktif
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM informasi WHERE status = 'active'");
    $stmt->execute();
    $totalInformasi = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Jumlah kontak belum dibaca
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM kontak WHERE status = 'unread'");
    $stmt->execute();
    $kontakUnread = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Kontak terbaru
    $stmt = $db->prepare("SELECT * FROM kontak ORDER BY tanggal DESC LIMIT 5");
    $stmt->execute();
    $kontakTerbaru = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Berita terbaru
    $stmt = $db->prepare("SELECT * FROM berita ORDER BY tanggal DESC LIMIT 5");
    $stmt->execute();
    $beritaTerbaru = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Chart data - berita per bulan
    $stmt = $db->prepare("SELECT 
        MONTH(tanggal) as bulan,
        COUNT(*) as jumlah 
        FROM berita 
        WHERE YEAR(tanggal) = YEAR(CURDATE())
        GROUP BY MONTH(tanggal)
        ORDER BY bulan");
    $stmt->execute();
    $chartData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $error = "Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pusat Informasi Pendidikan Desa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --sidebar-width: 250px;
            --header-height: 70px;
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
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-color), #1a252f);
            color: white;
            position: fixed;
            height: 100vh;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 0 20px 30px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-header h2 {
            font-size: 1.2rem;
            margin-bottom: 5px;
        }
        
        .sidebar-header p {
            font-size: 0.8rem;
            opacity: 0.8;
        }
        
        .nav-links {
            list-style: none;
            padding: 20px 0;
        }
        
        .nav-links li {
            margin-bottom: 5px;
        }
        
        .nav-links a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.95rem;
        }
        
        .nav-links a:hover,
        .nav-links a.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 4px solid var(--secondary-color);
        }
        
        .nav-links i {
            width: 25px;
            font-size: 1.1rem;
            margin-right: 10px;
        }
        
        .sidebar-footer {
            position: absolute;
            bottom: 20px;
            width: 100%;
            padding: 0 20px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--secondary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-weight: bold;
        }
        
        .user-details h4 {
            font-size: 0.9rem;
            margin-bottom: 2px;
        }
        
        .user-details p {
            font-size: 0.8rem;
            opacity: 0.8;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .header-left h1 {
            font-size: 1.5rem;
            color: var(--primary-color);
        }
        
        .header-left p {
            color: #666;
            font-size: 0.9rem;
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .logout-btn {
            background: var(--danger-color);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Poppins', sans-serif;
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: #c0392b;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        
        .stat-icon.berita { background: linear-gradient(135deg, #3498db, #2980b9); }
        .stat-icon.galeri { background: linear-gradient(135deg, #27ae60, #219653); }
        .stat-icon.prestasi { background: linear-gradient(135deg, #f39c12, #e67e22); }
        .stat-icon.informasi { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
        .stat-icon.kontak { background: linear-gradient(135deg, #e74c3c, #c0392b); }
        
        .stat-info h3 {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .stat-info p {
            color: #666;
            font-size: 0.9rem;
        }
        
        /* Charts & Tables */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }
        
        @media (max-width: 1200px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .chart-container,
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .section-title {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #f8f9fa;
        }
        
        th {
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: var(--primary-color);
            border-bottom: 2px solid #dee2e6;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #dee2e6;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-unread {
            background: #ffeaea;
            color: #e74c3c;
        }
        
        .badge-publish {
            background: #e8f5e9;
            color: #27ae60;
        }
        
        .btn-view {
            background: var(--secondary-color);
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-view:hover {
            background: #2980b9;
        }
        
        /* Footer */
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #666;
            font-size: 0.9rem;
            padding: 20px;
            border-top: 1px solid #eee;
        }
        
        /* Mobile Toggle */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--primary-color);
            font-size: 1.5rem;
            cursor: pointer;
        }
        
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .mobile-toggle {
                display: block;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .content-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>Admin Panel</h2>
            <p>Pusat Informasi Pendidikan</p>
        </div>
        
        <ul class="nav-links">
            <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="berita/index.php"><i class="fas fa-newspaper"></i> Berita</a></li>
            <li><a href="galeri/index.php"><i class="fas fa-images"></i> Galeri</a></li>
            <li><a href="prestasi/index.php"><i class="fas fa-trophy"></i> Prestasi</a></li>
            <li><a href="informasi/index.php"><i class="fas fa-info-circle"></i> Informasi</a></li>
            <li><a href="kontak/index.php"><i class="fas fa-envelope"></i> Kontak</a></li>
            <li><a href="pengaturan/index.php"><i class="fas fa-cog"></i> Pengaturan</a></li>
        </ul>
        
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['admin_nama'], 0, 1)); ?>
                </div>
                <div class="user-details">
                    <h4><?php echo $_SESSION['admin_nama']; ?></h4>
                    <p><?php echo ucfirst($_SESSION['admin_level']); ?></p>
                </div>
            </div>
        </div>
    </aside>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <button class="mobile-toggle" id="mobileToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1>Dashboard</h1>
                <p>Selamat datang kembali, <?php echo $_SESSION['admin_nama']; ?>!</p>
            </div>
            <div class="header-right">
                <a href="../index.php" target="_blank" style="color: var(--secondary-color); text-decoration: none;">
                    <i class="fas fa-external-link-alt"></i> Lihat Website
                </a>
                <button class="logout-btn" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
        </div>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon berita">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $totalBerita; ?></h3>
                    <p>Total Berita</p>
                    <small><?php echo $beritaHariIni; ?> baru hari ini</small>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon galeri">
                    <i class="fas fa-images"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $totalGaleri; ?></h3>
                    <p>Foto Galeri</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon prestasi">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $totalPrestasi; ?></h3>
                    <p>Prestasi</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon informasi">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $totalInformasi; ?></h3>
                    <p>Informasi Aktif</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon kontak">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $kontakUnread; ?></h3>
                    <p>Pesan Belum Dibaca</p>
                </div>
            </div>
        </div>
        
        <!-- Charts & Tables -->
        <div class="content-grid">
            <!-- Chart Section -->
            <div class="chart-container">
                <h3 class="section-title">Statistik Berita 2024</h3>
                <canvas id="beritaChart"></canvas>
            </div>
            
            <!-- Recent Contacts -->
            <div class="table-container">
                <h3 class="section-title">Kontak Terbaru</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Subjek</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($kontakTerbaru)): ?>
                            <?php foreach ($kontakTerbaru as $kontak): ?>
                                <tr>
                                    <td><?php echo substr($kontak['nama'], 0, 15); ?>...</td>
                                    <td><?php echo substr($kontak['subjek'], 0, 20); ?>...</td>
                                    <td>
                                        <span class="badge <?php echo $kontak['status'] == 'unread' ? 'badge-unread' : ''; ?>">
                                            <?php echo ucfirst($kontak['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="kontak/detail.php?id=<?php echo $kontak['id']; ?>" class="btn-view">
                                            Lihat
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">Tidak ada kontak terbaru</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Recent News -->
            <div class="table-container" style="grid-column: 1 / -1;">
                <h3 class="section-title">Berita Terbaru</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Dilihat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($beritaTerbaru)): ?>
                            <?php foreach ($beritaTerbaru as $berita): ?>
                                <tr>
                                    <td><?php echo substr($berita['judul'], 0, 30); ?>...</td>
                                    <td><?php echo date('d/m/Y', strtotime($berita['tanggal'])); ?></td>
                                    <td>
                                        <span class="badge badge-publish">
                                            <?php echo ucfirst($berita['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $berita['dilihat']; ?></td>
                                    <td>
                                        <a href="berita/edit.php?id=<?php echo $berita['id']; ?>" class="btn-view">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center;">Tidak ada berita terbaru</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p>&copy; <?php echo date('Y'); ?> Pusat Informasi Pendidikan Desa Ofa Padang Mahondang</p>
            <p>Versi 1.0 | Terakhir login: <?php echo date('d/m/Y H:i'); ?></p>
        </div>
    </div>
    
    <script>
        // Mobile Toggle
        document.getElementById('mobileToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });
        
        // Logout Function
        function logout() {
            if (confirm('Apakah Anda yakin ingin logout?')) {
                window.location.href = 'logout.php';
            }
        }
        
        // Chart.js Configuration
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('beritaChart').getContext('2d');
            
            // Prepare chart data
            const bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const chartData = <?php echo json_encode($chartData); ?>;
            
            // Initialize data array with zeros
            const data = Array(12).fill(0);
            
            // Fill data from database
            chartData.forEach(item => {
                data[item.bulan - 1] = item.jumlah;
            });
            
            // Create chart
            const beritaChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: bulanLabels,
                    datasets: [{
                        label: 'Jumlah Berita',
                        data: data,
                        borderColor: '#3498db',
                        backgroundColor: 'rgba(52, 152, 219, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>