<?php
require_once 'config/config.php';

// Include functions.php jika ada
if (file_exists('includes/functions.php')) {
    require_once 'includes/functions.php';
} else {
    // Jika functions.php tidak ada, definisikan fungsi yang diperlukan
    function getExcerpt($text, $length = 150) {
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
    
    function formatDate($date) {
        $timestamp = strtotime($date);
        $bulan = array(
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        );
        $tgl = date('d', $timestamp);
        $bln = $bulan[date('n', $timestamp)];
        $thn = date('Y', $timestamp);
        return $tgl . ' ' . $bln . ' ' . $thn;
    }
}

$page_title = "Beranda";
?>
<?php include 'includes/header.php'; ?>

<style>
/* Hero Section with Background Image */
.hero {
    position: relative;
    background:
                url('assets/images/hero.jpeg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    color: white;
    padding: 80px 0; /* Increased padding */
    text-align: center;
    overflow: hidden;
    min-height: 70vh; /* Increased height */
    display: flex;
    align-items: center;
}

.hero .container {
    position: relative;
    z-index: 2;
    max-width: 800px;
}

.hero h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 20px;
    line-height: 1.2;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    animation: fadeInUp 1s ease;
}

.hero p {
    font-size: 1.2rem;
    line-height: 1.6;
    margin-bottom: 20px;
    opacity: 0.9;
    animation: fadeInUp 1s ease 0.2s both;
}

.cta-button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #27ae60, #219653);
    color: white;
    padding: 15px 35px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    animation: fadeInUp 1s ease 0.4s both;
    box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
}

.cta-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(39, 174, 96, 0.4);
    background: linear-gradient(135deg, #219653, #1e7e34);
}

.cta-button i {
    transition: transform 0.3s ease;
}

.cta-button:hover i {
    transform: translateX(5px);
}

/* Floating elements animation */
.hero::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
    background-size: 50px 50px;
    animation: float 20s linear infinite;
    z-index: 1;
}

@keyframes float {
    0% { transform: translate(0, 0) rotate(0deg); }
    100% { transform: translate(-50px, -50px) rotate(360deg); }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .hero {
        padding: 60px 0;
        min-height: 70vh;
    }
    
    .hero h1 {
        font-size: 2.2rem;
    }
    
    .hero p {
        font-size: 1.1rem;
    }
    
    .cta-button {
        padding: 12px 25px;
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .hero h1 {
        font-size: 1.8rem;
    }
    
    .hero p {
        font-size: 1rem;
    }
}
</style>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Selamat Datang di Pusat Informasi Pendidikan</h1>
        <p>Portal informasi terpadu untuk memajukan pendidikan di Desa Ofa Padang Mahondang. 
           Menyediakan berita terbaru, prestasi, galeri kegiatan, dan informasi penting seputar pendidikan.</p>
        <a href="#features" class="cta-button">Jelajahi Informasi <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="section">
    <div class="container">
        <div class="section-header">
            <h2>Layanan Informasi</h2>
            <p>Kami menyediakan berbagai layanan informasi pendidikan untuk masyarakat desa</p>
        </div>
        
        <div class="card-grid">
            <div class="card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-newspaper fa-3x" style="color: #3498db;"></i>
                    </div>
                    <h3 class="card-title">Berita Pendidikan</h3>
                    <p class="card-text">Informasi terbaru seputar kegiatan pendidikan, perkembangan sekolah, dan agenda pendidikan di desa.</p>
                    <a href="modules/berita/index.php" class="btn">Lihat Berita</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-trophy fa-3x" style="color: #f39c12;"></i>
                    </div>
                    <h3 class="card-title">Prestasi</h3>
                    <p class="card-text">Pencapaian siswa, guru, dan sekolah dalam berbagai kompetisi dan kegiatan pendidikan.</p>
                    <a href="modules/prestasi/index.php" class="btn">Lihat Prestasi</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-images fa-3x" style="color: #27ae60;"></i>
                    </div>
                    <h3 class="card-title">Galeri Kegiatan</h3>
                    <p class="card-text">Dokumentasi kegiatan pendidikan, acara sekolah, dan momen penting dalam dunia pendidikan desa.</p>
                    <a href="modules/galeri/index.php" class="btn">Lihat Galeri</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number text-blue" id="stat-schools">0</div>
                <div class="stat-label">Sekolah</div>
            </div>
            
            <div class="stat-item">
                <div class="stat-number text-green" id="stat-students">0</div>
                <div class="stat-label">Siswa</div>
            </div>
            
            <div class="stat-item">
                <div class="stat-number text-purple" id="stat-teachers">0</div>
                <div class="stat-label">Guru</div>
            </div>
            
            <div class="stat-item">
                <div class="stat-number text-orange" id="stat-achievements">0</div>
                <div class="stat-label">Prestasi</div>
            </div>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Berita Terbaru</h2>
            <p>Informasi terkini seputar pendidikan di Desa Ofa Padang Mahondang</p>
        </div>
        
        <?php
        try {
            $query = "SELECT * FROM berita WHERE status = 'publish' ORDER BY tanggal DESC LIMIT 3";
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                echo '<div class="card-grid">';
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    // Gunakan getExcerpt yang sudah didefinisikan
                    $excerpt = getExcerpt($row['konten'], 100);
                    $tanggal = formatDate($row['tanggal']);
                    
                    // Default image jika gambar tidak ada
                    $image = !empty($row['gambar']) ? 
                        'assets/uploads/berita/' . $row['gambar'] : 
                        'assets/images/default-news.jpg';
                    
                    echo '<div class="card">
                        <img src="' . BASE_URL . $image . '" alt="' . htmlspecialchars($row['judul']) . '" class="card-img">
                        <div class="card-body">
                            <span class="card-date">' . $tanggal . '</span>
                            <h3 class="card-title">' . htmlspecialchars($row['judul']) . '</h3>
                            <p class="card-text">' . htmlspecialchars($excerpt) . '</p>
                            <a href="modules/berita/detail.php?id=' . $row['id'] . '" class="btn">Baca Selengkapnya</a>
                        </div>
                    </div>';
                }
                echo '</div>';
                
                echo '<div class="text-center" style="margin-top: 30px;">
                    <a href="modules/berita/index.php" class="btn btn-primary">Lihat Semua Berita</a>
                </div>';
            } else {
                echo '<div class="alert alert-info" style="text-align: center;">
                    <i class="fas fa-info-circle"></i> Belum ada berita tersedia.
                </div>';
            }
        } catch(PDOException $e) {
            echo '<div class="alert alert-error">Error: ' . $e->getMessage() . '</div>';
        }
        ?>
    </div>
</section>

<script>
// Animated statistics counter
document.addEventListener('DOMContentLoaded', function() {
    function animateCounter(id, start, end, duration) {
        let obj = document.getElementById(id);
        let startTime = null;
        let step = (timestamp) => {
            if (!startTime) startTime = timestamp;
            const progress = Math.min((timestamp - startTime) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            obj.innerHTML = value + (id === 'stat-students' ? '+' : '');
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }
    
    // Start counters after section is visible
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter('stat-schools', 0, 5, 1500);
                animateCounter('stat-students', 0, 850, 1500);
                animateCounter('stat-teachers', 0, 45, 1500);
                animateCounter('stat-achievements', 0, 120, 1500);
                observer.unobserve(entry.target);
            }
        });
    });
    
    const statsSection = document.querySelector('.stats');
    if (statsSection) {
        observer.observe(statsSection);
    }
    
    // Smooth scroll untuk CTA button
    document.querySelector('.cta-button').addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.getAttribute('href');
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            window.scrollTo({
                top: targetElement.offsetTop - 80,
                behavior: 'smooth'
            });
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>