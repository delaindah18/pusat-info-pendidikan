<?php
require_once '../../config/config.php';

// Include functions secara manual jika perlu
if (!function_exists('formatDate')) {
    // Coba include dari lokasi yang benar
    $functions_path = __DIR__ . '/../../includes/functions.php';
    if (file_exists($functions_path)) {
        require_once $functions_path;
    } else {
        // Fallback: definisikan fungsi yang diperlukan
        function formatDate($date_string, $include_time = false) {
            if (empty($date_string) || $date_string == '0000-00-00') {
                return '-';
            }
            
            $timestamp = strtotime($date_string);
            if ($timestamp === false) {
                return $date_string;
            }
            
            $bulan_indonesia = array(
                1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            );
            
            $tanggal = date('d', $timestamp);
            $bulan = $bulan_indonesia[date('n', $timestamp)];
            $tahun = date('Y', $timestamp);
            
            return $tanggal . ' ' . $bulan . ' ' . $tahun;
        }
    }
}

$page_title = "Galeri Kegiatan";
?>
<?php include '../../includes/header.php'; ?>

<div class="container" style="padding-top: 60px; padding-bottom: 60px;">
    <!-- Page Header -->
    <div class="page-header" style="text-align: center; margin-bottom: 50px;">
        <h1 style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 15px;">Galeri Kegiatan</h1>
        <p style="color: var(--text-light); max-width: 600px; margin: 0 auto;">
            Dokumentasi kegiatan pendidikan, acara sekolah, dan momen penting dalam dunia pendidikan desa
        </p>
    </div>
    
    <!-- Filter Categories -->
    <div class="gallery-filters" style="margin-bottom: 40px;">
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">Semua</button>
            <button class="filter-btn" data-filter="kegiatan">Kegiatan</button>
            <button class="filter-btn" data-filter="prestasi">Prestasi</button>
            <button class="filter-btn" data-filter="fasilitas">Fasilitas</button>
            <button class="filter-btn" data-filter="lainnya">Lainnya</button>
        </div>
    </div>
    
    <!-- Gallery Grid -->
    <div class="gallery-grid" id="galleryContainer">
        <?php
        try {
            $query = "SELECT * FROM galeri ORDER BY tanggal DESC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $tanggal = formatDate($row['tanggal']);
                    
                    echo '<div class="gallery-item" data-category="' . $row['kategori'] . '">
                        <div class="gallery-card">
                            <div class="gallery-image">
                                <img src="' . BASE_URL . 'assets/uploads/galeri/' . $row['gambar'] . '" 
                                     alt="' . htmlspecialchars($row['judul']) . '"
                                     loading="lazy">
                                <div class="gallery-overlay">
                                    <a href="' . BASE_URL . 'assets/uploads/galeri/' . $row['gambar'] . '" 
                                       class="gallery-view" 
                                       data-lightbox="gallery"
                                       data-title="' . htmlspecialchars($row['judul']) . '">
                                        <i class="fas fa-expand"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="gallery-info">
                                <h3 class="gallery-title">' . htmlspecialchars($row['judul']) . '</h3>
                                <p class="gallery-desc">' . htmlspecialchars($row['deskripsi'] ?: 'Dokumentasi kegiatan pendidikan') . '</p>
                                <div class="gallery-meta">
                                    <span><i class="far fa-calendar"></i> ' . $tanggal . '</span>
                                    <span class="gallery-category">' . ucfirst($row['kategori']) . '</span>
                                </div>
                            </div>
                        </div>
                    </div>';
                }
            } else {
                echo '<div class="empty-state">
                    <i class="fas fa-images fa-4x" style="color: #ddd; margin-bottom: 20px;"></i>
                    <h3>Belum ada galeri tersedia</h3>
                    <p>Galeri kegiatan akan segera diunggah</p>
                </div>';
            }
        } catch(PDOException $e) {
            echo '<div class="alert alert-error">Error: ' . $e->getMessage() . '</div>';
        }
        ?>
    </div>
</div>

<style>
.gallery-filters {
    text-align: center;
}

.filter-buttons {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
    background: var(--white);
    padding: 15px;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow);
}

.filter-btn {
    padding: 10px 25px;
    border: 2px solid var(--secondary-color);
    background: transparent;
    color: var(--secondary-color);
    border-radius: 30px;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
    cursor: pointer;
    transition: var(--transition);
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--secondary-color);
    color: var(--white);
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 30px;
}

.gallery-item {
    opacity: 1;
    transform: translateY(0);
    transition: all 0.3s ease;
}

.gallery-item.hidden {
    opacity: 0;
    transform: translateY(20px);
    height: 0;
    margin: 0;
    overflow: hidden;
}

.gallery-card {
    background: var(--white);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
    height: 100%;
}

.gallery-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

.gallery-image {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.gallery-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.gallery-card:hover .gallery-image img {
    transform: scale(1.1);
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: var(--transition);
}

.gallery-card:hover .gallery-overlay {
    opacity: 1;
}

.gallery-view {
    width: 50px;
    height: 50px;
    background: var(--white);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
    text-decoration: none;
    font-size: 1.2rem;
    transition: var(--transition);
}

.gallery-view:hover {
    background: var(--secondary-color);
    color: var(--white);
    transform: scale(1.1);
}

.gallery-info {
    padding: 20px;
}

.gallery-title {
    font-size: 1.2rem;
    color: var(--primary-color);
    margin-bottom: 10px;
    line-height: 1.4;
}

.gallery-desc {
    color: var(--text-light);
    font-size: 0.95rem;
    margin-bottom: 15px;
    line-height: 1.6;
}

.gallery-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.85rem;
    color: var(--text-light);
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.gallery-category {
    background: #f0f7ff;
    color: var(--secondary-color);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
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

/* Lightbox Styles */
.lightbox {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.9);
    z-index: 10000;
    justify-content: center;
    align-items: center;
}

.lightbox.active {
    display: flex;
}

.lightbox-content {
    max-width: 90%;
    max-height: 90%;
    position: relative;
}

.lightbox-img {
    max-width: 100%;
    max-height: 90vh;
    border-radius: 5px;
}

.lightbox-caption {
    position: absolute;
    bottom: -50px;
    left: 0;
    width: 100%;
    text-align: center;
    color: white;
    font-size: 1.1rem;
    padding: 10px;
}

.lightbox-close {
    position: absolute;
    top: -40px;
    right: 0;
    color: white;
    font-size: 2rem;
    background: none;
    border: none;
    cursor: pointer;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    color: white;
    font-size: 2rem;
    background: rgba(0, 0, 0, 0.5);
    border: none;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
}

.lightbox-nav:hover {
    background: rgba(0, 0, 0, 0.8);
}

.lightbox-prev {
    left: 20px;
}

.lightbox-next {
    right: 20px;
}

@media (max-width: 768px) {
    .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    }
    
    .filter-buttons {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-btn {
        width: 100%;
    }
}
</style>

<script>
// Gallery Filter Functionality
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            const filterValue = this.getAttribute('data-filter');
            
            // Filter gallery items
            galleryItems.forEach(item => {
                if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                    item.classList.remove('hidden');
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'translateY(0)';
                    }, 50);
                } else {
                    item.classList.add('hidden');
                    item.style.opacity = '0';
                    item.style.transform = 'translateY(20px)';
                }
            });
        });
    });
    
    // Simple Lightbox
    const galleryViews = document.querySelectorAll('.gallery-view');
    const lightbox = document.createElement('div');
    lightbox.className = 'lightbox';
    lightbox.innerHTML = `
        <button class="lightbox-close">
            <i class="fas fa-times"></i>
        </button>
        <button class="lightbox-nav lightbox-prev">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="lightbox-nav lightbox-next">
            <i class="fas fa-chevron-right"></i>
        </button>
        <div class="lightbox-content">
            <img class="lightbox-img" src="" alt="">
            <div class="lightbox-caption"></div>
        </div>
    `;
    document.body.appendChild(lightbox);
    
    const lightboxImg = lightbox.querySelector('.lightbox-img');
    const lightboxCaption = lightbox.querySelector('.lightbox-caption');
    const lightboxClose = lightbox.querySelector('.lightbox-close');
    const lightboxPrev = lightbox.querySelector('.lightbox-prev');
    const lightboxNext = lightbox.querySelector('.lightbox-next');
    
    let currentImageIndex = 0;
    const images = Array.from(galleryViews).map(view => ({
        src: view.getAttribute('href'),
        title: view.getAttribute('data-title')
    }));
    
    galleryViews.forEach((view, index) => {
        view.addEventListener('click', function(e) {
            e.preventDefault();
            currentImageIndex = index;
            openLightbox();
        });
    });
    
    function openLightbox() {
        lightbox.classList.add('active');
        updateLightbox();
        document.body.style.overflow = 'hidden';
    }
    
    function closeLightbox() {
        lightbox.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
    
    function updateLightbox() {
        lightboxImg.src = images[currentImageIndex].src;
        lightboxCaption.textContent = images[currentImageIndex].title;
    }
    
    function showNextImage() {
        currentImageIndex = (currentImageIndex + 1) % images.length;
        updateLightbox();
    }
    
    function showPrevImage() {
        currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
        updateLightbox();
    }
    
    // Event listeners
    lightboxClose.addEventListener('click', closeLightbox);
    lightboxPrev.addEventListener('click', showPrevImage);
    lightboxNext.addEventListener('click', showNextImage);
    
    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (!lightbox.classList.contains('active')) return;
        
        switch(e.key) {
            case 'Escape':
                closeLightbox();
                break;
            case 'ArrowRight':
                showNextImage();
                break;
            case 'ArrowLeft':
                showPrevImage();
                break;
        }
    });
});
</script>

<?php include '../../includes/footer.php'; ?>