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

if (!function_exists('getExcerpt')) {
    function getExcerpt($text, $length = 120) {
        $text = strip_tags($text);
        if (strlen($text) <= $length) {
            return $text;
        }
        $excerpt = substr($text, 0, $length);
        $lastSpace = strrpos($excerpt, ' ');
        if ($lastSpace !== false) {
            $excerpt = substr($excerpt, 0, $lastSpace);
        }
        return $excerpt . '...';
    }
}

if (!function_exists('getCategoryIcon')) {
    function getCategoryIcon($category) {
        $icons = [
            'pengumuman' => '<i class="fas fa-bullhorn"></i>',
            'akademik' => '<i class="fas fa-book"></i>',
            'beasiswa' => '<i class="fas fa-graduation-cap"></i>',
            'event' => '<i class="fas fa-calendar-alt"></i>',
            'non-akademik' => '<i class="fas fa-futbol"></i>'
        ];
        return $icons[$category] ?? '<i class="fas fa-info-circle"></i>';
    }
}

$page_title = "Informasi Penting";
?>
<?php include '../../includes/header.php'; ?>

<div class="container" style="padding-top: 60px; padding-bottom: 60px;">
    <!-- Page Header -->
    <div class="page-header" style="text-align: center; margin-bottom: 50px;">
        <h1 style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 15px;">Informasi Penting</h1>
        <p style="color: var(--text-light); max-width: 600px; margin: 0 auto;">
            Kumpulan informasi penting, pengumuman, beasiswa, dan agenda pendidikan desa
        </p>
    </div>
    
    <!-- Information Categories -->
    <div class="info-categories" style="margin-bottom: 40px;">
        <div class="category-filters">
            <button class="category-btn active" data-category="all">
                <i class="fas fa-th-large"></i> Semua
            </button>
            <button class="category-btn" data-category="pengumuman">
                <i class="fas fa-bullhorn"></i> Pengumuman
            </button>
            <button class="category-btn" data-category="akademik">
                <i class="fas fa-book"></i> Akademik
            </button>
            <button class="category-btn" data-category="beasiswa">
                <i class="fas fa-graduation-cap"></i> Beasiswa
            </button>
            <button class="category-btn" data-category="event">
                <i class="fas fa-calendar-alt"></i> Event
            </button>
            <button class="category-btn" data-category="non-akademik">
                <i class="fas fa-futbol"></i> Non-Akademik
            </button>
        </div>
    </div>
    
    <!-- Information Grid -->
    <div class="info-grid" id="infoContainer">
        <?php
        try {
            $query = "SELECT * FROM informasi WHERE status = 'active' ORDER BY tanggal DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $tanggal = formatDate($row['tanggal']);
                    $excerpt = getExcerpt($row['konten'], 120);
                    $categoryClass = 'category-' . $row['kategori'];
                    $categoryIcon = getCategoryIcon($row['kategori']);
                    
                    echo '<div class="info-card" data-category="' . $row['kategori'] . '">
                        <div class="info-header">
                            <div class="info-category ' . $categoryClass . '">
                                ' . $categoryIcon . '
                                <span>' . ucfirst($row['kategori']) . '</span>
                            </div>
                            <span class="info-date">
                                <i class="far fa-calendar"></i> ' . $tanggal . '
                            </span>
                        </div>
                        
                        <div class="info-body">
                            <h3 class="info-title">' . htmlspecialchars($row['judul']) . '</h3>
                            <p class="info-excerpt">' . htmlspecialchars($excerpt) . '</p>
                        </div>
                        
                        <div class="info-footer">
                            <a href="detail.php?id=' . $row['id'] . '" class="info-readmore">
                                Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                            </a>';
                    
                    if ($row['file']) {
                        echo '<a href="' . BASE_URL . 'assets/uploads/dokumen/' . $row['file'] . '" 
                               class="info-download" target="_blank">
                                <i class="fas fa-download"></i> Unduh
                              </a>';
                    }
                    
                    echo '</div>
                    </div>';
                }
            } else {
                echo '<div class="empty-state">
                    <i class="fas fa-info-circle fa-4x" style="color: #ddd; margin-bottom: 20px;"></i>
                    <h3>Belum ada informasi tersedia</h3>
                    <p>Informasi akan ditampilkan di sini</p>
                </div>';
            }
        } catch(PDOException $e) {
            echo '<div class="alert alert-error">Error: ' . $e->getMessage() . '</div>';
        }
        ?>
    </div>
</div>

<style>
/* CSS styling tetap sama */
.category-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
    background: var(--white);
    padding: 20px;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
}

.category-btn {
    padding: 12px 25px;
    border: 2px solid #eee;
    background: transparent;
    color: var(--text-color);
    border-radius: var(--border-radius);
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 8px;
}

.category-btn:hover,
.category-btn.active {
    border-color: var(--secondary-color);
    background: var(--secondary-color);
    color: var(--white);
}

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
}

.info-card {
    background: var(--white);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
    border-top: 4px solid;
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
}

.info-card[data-category="pengumuman"] { border-color: #3498db; }
.info-card[data-category="akademik"] { border-color: #27ae60; }
.info-card[data-category="beasiswa"] { border-color: #f39c12; }
.info-card[data-category="event"] { border-color: #9b59b6; }
.info-card[data-category="non-akademik"] { border-color: #e74c3c; }

.info-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    background: #f8f9fa;
    border-bottom: 1px solid #eee;
}

.info-category {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}

.category-pengumuman { background: #e3f2fd; color: #1976d2; }
.category-akademik { background: #e8f5e9; color: #388e3c; }
.category-beasiswa { background: #fff3e0; color: #f57c00; }
.category-event { background: #f3e5f5; color: #7b1fa2; }
.category-non-akademik { background: #ffebee; color: #d32f2f; }

.info-date {
    color: var(--text-light);
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    gap: 5px;
}

.info-body {
    padding: 25px;
}

.info-title {
    font-size: 1.3rem;
    color: var(--primary-color);
    margin-bottom: 15px;
    line-height: 1.4;
}

.info-excerpt {
    color: var(--text-color);
    line-height: 1.6;
    margin-bottom: 0;
}

.info-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 25px;
    border-top: 1px solid #eee;
    background: #f8f9fa;
}

.info-readmore {
    color: var(--secondary-color);
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: var(--transition);
}

.info-readmore:hover {
    color: var(--primary-color);
    gap: 10px;
}

.info-download {
    background: var(--secondary-color);
    color: var(--white);
    padding: 8px 15px;
    border-radius: var(--border-radius);
    text-decoration: none;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: var(--transition);
}

.info-download:hover {
    background: #2980b9;
    transform: translateY(-2px);
}

.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    color: var(--text-light);
}

.empty-state h3 {
    color: var(--primary-color);
    margin-bottom: 10px;
}

@media (max-width: 768px) {
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .category-filters {
        flex-direction: column;
    }
    
    .category-btn {
        width: 100%;
        justify-content: center;
    }
    
    .info-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .info-footer {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
}
</style>

<script>
// Information Filter Functionality
document.addEventListener('DOMContentLoaded', function() {
    const categoryButtons = document.querySelectorAll('.category-btn');
    const infoCards = document.querySelectorAll('.info-card');
    
    categoryButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            categoryButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            const category = this.getAttribute('data-category');
            
            // Filter info cards
            infoCards.forEach(card => {
                if (category === 'all' || card.getAttribute('data-category') === category) {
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