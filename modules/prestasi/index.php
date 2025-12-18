<?php
require_once '../../config/config.php';

// Pastikan fungsi-fungsi sudah terdefinisi
if (!function_exists('formatDate')) {
    // Fallback function
    function formatDate($date) {
        if (empty($date) || $date == '0000-00-00') return '-';
        $timestamp = strtotime($date);
        if ($timestamp === false) return $date;
        
        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        $tgl = date('d', $timestamp);
        $bln = $bulan[date('n', $timestamp) - 1];
        $thn = date('Y', $timestamp);
        
        return $tgl . ' ' . $bln . ' ' . $thn;
    }
}

$page_title = "Prestasi Pendidikan";
?>
<?php include '../../includes/header.php'; ?>

<div class="container" style="padding-top: 60px; padding-bottom: 60px;">
    <!-- Page Header -->
    <div class="page-header" style="text-align: center; margin-bottom: 50px;">
        <h1 style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 15px;">Prestasi Pendidikan</h1>
        <p style="color: var(--text-light); max-width: 600px; margin: 0 auto;">
            Kumpulan prestasi siswa, guru, dan sekolah dalam berbagai kompetisi dan kegiatan pendidikan
        </p>
    </div>
    
    <!-- Achievement Stats -->
    <div class="stats-cards" style="margin-bottom: 50px;">
        <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <?php
            try {
                // Count achievements by level
                $levels = ['desa', 'kecamatan', 'kabupaten', 'provinsi', 'nasional', 'internasional'];
                $stats = [];
                
                foreach ($levels as $level) {
                    $query = "SELECT COUNT(*) as total FROM prestasi WHERE tingkat = :level";
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':level', $level);
                    $stmt->execute();
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    $stats[$level] = $result['total'];
                }
                
                $totalQuery = "SELECT COUNT(*) as total FROM prestasi";
                $totalStmt = $db->prepare($totalQuery);
                $totalStmt->execute();
                $totalResult = $totalStmt->fetch(PDO::FETCH_ASSOC);
                
            } catch(PDOException $e) {
                $stats = array_fill_keys($levels, 0);
                $totalResult = ['total' => 0];
            }
            ?>
            
            <div class="stat-card" style="background: linear-gradient(135deg, #3498db, #2980b9);">
                <div class="stat-icon">
                    <i class="fas fa-trophy fa-2x"></i>
                </div>
                <div class="stat-number"><?php echo $totalResult['total']; ?></div>
                <div class="stat-label">Total Prestasi</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, #27ae60, #219653);">
                <div class="stat-icon">
                    <i class="fas fa-medal fa-2x"></i>
                </div>
                <div class="stat-number"><?php echo $stats['nasional'] + $stats['internasional']; ?></div>
                <div class="stat-label">Nasional & Internasional</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, #f39c12, #e67e22);">
                <div class="stat-icon">
                    <i class="fas fa-award fa-2x"></i>
                </div>
                <div class="stat-number"><?php echo $stats['provinsi']; ?></div>
                <div class="stat-label">Provinsi</div>
            </div>
            
            <div class="stat-card" style="background: linear-gradient(135deg, #9b59b6, #8e44ad);">
                <div class="stat-icon">
                    <i class="fas fa-star fa-2x"></i>
                </div>
                <div class="stat-number"><?php echo $stats['kabupaten']; ?></div>
                <div class="stat-label">Kabupaten</div>
            </div>
        </div>
    </div>
    
    <!-- Filter Tabs -->
    <div class="achievement-tabs" style="margin-bottom: 40px;">
        <div class="tabs-header">
            <button class="tab-btn active" data-filter="all">Semua Tingkat</button>
            <button class="tab-btn" data-filter="internasional">Internasional</button>
            <button class="tab-btn" data-filter="nasional">Nasional</button>
            <button class="tab-btn" data-filter="provinsi">Provinsi</button>
            <button class="tab-btn" data-filter="kabupaten">Kabupaten</button>
            <button class="tab-btn" data-filter="kecamatan">Kecamatan</button>
            <button class="tab-btn" data-filter="desa">Desa</button>
        </div>
    </div>
    
    <!-- Achievements Grid -->
    <div class="achievements-grid" id="achievementsContainer">
        <?php
        try {
            $query = "SELECT * FROM prestasi ORDER BY 
                     CASE tingkat 
                         WHEN 'internasional' THEN 1
                         WHEN 'nasional' THEN 2
                         WHEN 'provinsi' THEN 3
                         WHEN 'kabupaten' THEN 4
                         WHEN 'kecamatan' THEN 5
                         WHEN 'desa' THEN 6
                     END, tanggal DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $tanggal = formatDate($row['tanggal']);
                    $tingkatClass = 'level-' . $row['tingkat'];
                    
                    echo '<div class="achievement-card" data-level="' . $row['tingkat'] . '">
                        <div class="achievement-badge ' . $tingkatClass . '">
                            <i class="fas fa-trophy"></i>
                        </div>
                        
                        <div class="achievement-content">
                            <div class="achievement-header">
                                <span class="achievement-date">
                                    <i class="far fa-calendar"></i> ' . $tanggal . '
                                </span>
                                <span class="achievement-level level-badge ' . $tingkatClass . '">
                                    ' . ucfirst($row['tingkat']) . '
                                </span>
                            </div>
                            
                            <h3 class="achievement-title">' . htmlspecialchars($row['judul']) . '</h3>
                            
                            <div class="achievement-details">
                                <div class="detail-item">
                                    <i class="fas fa-user-graduate"></i>
                                    <span>' . htmlspecialchars($row['nama_pencapaian'] ?: 'Siswa Berprestasi') . '</span>
                                </div>';
                    
                    if ($row['penghargaan']) {
                        echo '<div class="detail-item">
                                <i class="fas fa-award"></i>
                                <span>' . htmlspecialchars($row['penghargaan']) . '</span>
                              </div>';
                    }
                    
                    echo '</div>
                            
                            <p class="achievement-desc">' . nl2br(htmlspecialchars($row['deskripsi'])) . '</p>';
                    
                    if ($row['gambar']) {
                        echo '<div class="achievement-image">
                                <img src="' . BASE_URL . 'assets/uploads/prestasi/' . $row['gambar'] . '" 
                                     alt="' . htmlspecialchars($row['judul']) . '">
                              </div>';
                    }
                    
                    echo '</div>
                    </div>';
                }
            } else {
                echo '<div class="empty-state">
                    <i class="fas fa-trophy fa-4x" style="color: #ddd; margin-bottom: 20px;"></i>
                    <h3>Belum ada prestasi tersedia</h3>
                    <p>Prestasi akan ditampilkan di sini</p>
                </div>';
            }
        } catch(PDOException $e) {
            echo '<div class="alert alert-error">Error: ' . $e->getMessage() . '</div>';
        }
        ?>
    </div>
</div>

<style>
/* CSS styling tetap sama seperti sebelumnya */
.stat-card {
    background: var(--white);
    border-radius: var(--border-radius);
    padding: 30px 20px;
    text-align: center;
    color: white;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.stat-icon {
    margin-bottom: 15px;
}

.stat-card .stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.stat-card .stat-label {
    font-size: 1rem;
    opacity: 0.9;
}

/* Achievement Tabs */
.tabs-header {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
    background: var(--white);
    padding: 20px;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
}

.tab-btn {
    padding: 10px 20px;
    border: none;
    background: #f5f5f5;
    color: var(--text-color);
    border-radius: 30px;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
    cursor: pointer;
    transition: var(--transition);
}

.tab-btn:hover,
.tab-btn.active {
    background: var(--secondary-color);
    color: var(--white);
}

/* Achievements Grid */
.achievements-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 30px;
}

.achievement-card {
    background: var(--white);
    border-radius: var(--border-radius);
    padding: 30px;
    box-shadow: var(--shadow);
    position: relative;
    transition: var(--transition);
    border-left: 5px solid;
}

.achievement-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
}

.achievement-card[data-level="internasional"] { border-color: #ffd700; }
.achievement-card[data-level="nasional"] { border-color: #c0c0c0; }
.achievement-card[data-level="provinsi"] { border-color: #cd7f32; }
.achievement-card[data-level="kabupaten"] { border-color: #3498db; }
.achievement-card[data-level="kecamatan"] { border-color: #27ae60; }
.achievement-card[data-level="desa"] { border-color: #9b59b6; }

.achievement-badge {
    position: absolute;
    top: -15px;
    left: 30px;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.level-internasional { background: linear-gradient(135deg, #ffd700, #ffed4e); }
.level-nasional { background: linear-gradient(135deg, #c0c0c0, #e0e0e0); color: #333 !important; }
.level-provinsi { background: linear-gradient(135deg, #cd7f32, #e69138); }
.level-kabupaten { background: linear-gradient(135deg, #3498db, #5dade2); }
.level-kecamatan { background: linear-gradient(135deg, #27ae60, #52be80); }
.level-desa { background: linear-gradient(135deg, #9b59b6, #bb8fce); }

.achievement-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.achievement-date {
    color: var(--text-light);
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 5px;
}

.level-badge {
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    color: white;
}

.achievement-title {
    font-size: 1.4rem;
    color: var(--primary-color);
    margin-bottom: 20px;
    line-height: 1.4;
}

.achievement-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--text-color);
}

.detail-item i {
    color: var(--secondary-color);
    width: 20px;
}

.achievement-desc {
    color: var(--text-color);
    line-height: 1.7;
    margin-bottom: 20px;
}

.achievement-image {
    margin-top: 20px;
    border-radius: var(--border-radius);
    overflow: hidden;
}

.achievement-image img {
    width: 100%;
    height: auto;
    display: block;
    border-radius: var(--border-radius);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: var(--text-light);
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
}

.empty-state h3 {
    color: var(--primary-color);
    margin-bottom: 10px;
}

@media (max-width: 768px) {
    .achievement-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .tabs-header {
        flex-direction: column;
    }
    
    .tab-btn {
        width: 100%;
    }
    
    .achievement-details {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Achievement Filter Functionality
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const achievementCards = document.querySelectorAll('.achievement-card');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            tabButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            const filterValue = this.getAttribute('data-filter');
            
            // Filter achievement cards
            achievementCards.forEach(card => {
                if (filterValue === 'all' || card.getAttribute('data-level') === filterValue) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 50);
                } else {
                    card.style.display = 'none';
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                }
            });
        });
    });
});
</script>

<?php include '../../includes/footer.php'; ?>