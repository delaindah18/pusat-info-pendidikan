<?php
require_once '../../includes/init.php';

// Cek apakah parameter id tersedia
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];
$page_title = "Detail Informasi";

try {
    // Query untuk mendapatkan detail informasi
    $query = "SELECT * FROM informasi WHERE id = :id AND status = 'active'";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        header('Location: index.php');
        exit();
    }
    
    $informasi = $stmt->fetch(PDO::FETCH_ASSOC);
    $page_title = $informasi['judul'];
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit();
}
?>
<?php include '../../includes/header.php'; ?>

<div class="container" style="padding-top: 60px; padding-bottom: 60px;">
    <!-- Breadcrumb -->
    <nav class="breadcrumb" style="margin-bottom: 30px;">
        <a href="<?php echo BASE_URL; ?>index.php" class="breadcrumb-item">Beranda</a>
        <span class="breadcrumb-divider">/</span>
        <a href="index.php" class="breadcrumb-item">Informasi</a>
        <span class="breadcrumb-divider">/</span>
        <span class="breadcrumb-item active">Detail</span>
    </nav>
    
    <div class="detail-container">
        <article class="info-detail">
            <header class="info-header">
                <div class="info-meta">
                    <span class="meta-item">
                        <i class="far fa-calendar"></i>
                        <?php echo formatDate($informasi['tanggal']); ?>
                    </span>
                    <span class="meta-item">
                        <i class="fas fa-tag"></i>
                        <?php echo ucfirst($informasi['kategori']); ?>
                    </span>
                    <span class="meta-item status-<?php echo $informasi['status']; ?>">
                        <i class="fas fa-circle"></i>
                        <?php echo ucfirst($informasi['status']); ?>
                    </span>
                </div>
                
                <h1 class="info-title"><?php echo htmlspecialchars($informasi['judul']); ?></h1>
                
                <?php if ($informasi['file']): ?>
                <div class="info-file" style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid var(--secondary-color);">
                    <h4 style="margin-bottom: 10px; color: var(--primary-color);">
                        <i class="fas fa-file-pdf"></i> Dokumen Terlampir
                    </h4>
                    <a href="<?php echo BASE_URL; ?>assets/uploads/dokumen/<?php echo htmlspecialchars($informasi['file']); ?>" 
                       target="_blank" 
                       class="download-btn" 
                       style="display: inline-flex; align-items: center; gap: 10px; padding: 10px 20px; background: var(--secondary-color); color: white; text-decoration: none; border-radius: 5px; transition: all 0.3s;">
                        <i class="fas fa-download"></i>
                        Unduh Dokumen
                        <small style="font-size: 0.8rem; opacity: 0.9;">(PDF)</small>
                    </a>
                    <p style="margin-top: 10px; font-size: 0.9rem; color: #666;">
                        Klik tombol di atas untuk mengunduh dokumen terkait informasi ini.
                    </p>
                </div>
                <?php endif; ?>
            </header>
            
            <div class="info-content">
                <?php echo nl2br(htmlspecialchars($informasi['konten'])); ?>
            </div>
            
            <footer class="info-footer">
                <div class="info-actions">
                    <a href="index.php" class="back-btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px;">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                    
                    <div class="share-section" style="display: flex; align-items: center; gap: 15px;">
                        <span style="font-weight: 500; color: var(--primary-color);">Bagikan:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(BASE_URL . 'modules/informasi/detail.php?id=' . $id); ?>" 
                           target="_blank" 
                           class="share-btn facebook" 
                           style="width: 40px; height: 40px; background: #3b5998; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($informasi['judul']); ?>&url=<?php echo urlencode(BASE_URL . 'modules/informasi/detail.php?id=' . $id); ?>" 
                           target="_blank" 
                           class="share-btn twitter" 
                           style="width: 40px; height: 40px; background: #1da1f2; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://wa.me/?text=<?php echo urlencode($informasi['judul'] . ' - ' . BASE_URL . 'modules/informasi/detail.php?id=' . $id); ?>" 
                           target="_blank" 
                           class="share-btn whatsapp" 
                           style="width: 40px; height: 40px; background: #25d366; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </footer>
        </article>
        
        <!-- Related Information -->
        <section class="related-info" style="margin-top: 60px;">
            <h3 class="section-subtitle">Informasi Lainnya</h3>
            
            <div class="card-grid" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
                <?php
                try {
                    $relatedQuery = "SELECT * FROM informasi 
                                   WHERE id != :id AND status = 'active' 
                                   ORDER BY tanggal DESC 
                                   LIMIT 3";
                    $relatedStmt = $db->prepare($relatedQuery);
                    $relatedStmt->bindParam(':id', $id, PDO::PARAM_INT);
                    $relatedStmt->execute();
                    
                    if ($relatedStmt->rowCount() > 0) {
                        while ($related = $relatedStmt->fetch(PDO::FETCH_ASSOC)) {
                            $excerpt = getExcerpt($related['konten'], 80);
                            $tanggal = formatDate($related['tanggal']);
                            
                            echo '<div class="card">
                                <div class="card-body">
                                    <div class="card-meta">
                                        <span style="font-size: 0.8rem; color: var(--text-light);">
                                            <i class="far fa-calendar"></i> ' . $tanggal . '
                                        </span>
                                        <span style="font-size: 0.8rem; padding: 3px 10px; background: #e3f2fd; color: #1976d2; border-radius: 15px;">
                                            ' . ucfirst($related['kategori']) . '
                                        </span>
                                    </div>
                                    <h4 class="card-title" style="font-size: 1.1rem; margin: 10px 0;">' . htmlspecialchars($related['judul']) . '</h4>
                                    <p class="card-text" style="font-size: 0.9rem; color: var(--text-color);">' . htmlspecialchars($excerpt) . '</p>
                                    <a href="detail.php?id=' . $related['id'] . '" class="btn btn-sm" style="padding: 5px 15px; font-size: 0.85rem;">Baca</a>
                                </div>
                            </div>';
                        }
                    } else {
                        echo '<p style="text-align: center; color: var(--text-light); grid-column: 1 / -1;">Tidak ada informasi lainnya</p>';
                    }
                } catch(PDOException $e) {
                    echo '<p style="color: var(--danger-color); text-align: center; grid-column: 1 / -1;">Error loading related information</p>';
                }
                ?>
            </div>
        </section>
    </div>
</div>

<style>
.breadcrumb {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.9rem;
    color: var(--text-light);
}

.breadcrumb-item {
    color: var(--secondary-color);
    text-decoration: none;
}

.breadcrumb-item:hover {
    text-decoration: underline;
}

.breadcrumb-divider {
    color: #ccc;
}

.breadcrumb-item.active {
    color: var(--text-color);
}

.info-detail {
    background: var(--white);
    border-radius: var(--border-radius);
    padding: 40px;
    box-shadow: var(--shadow);
}

.info-header {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.info-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    color: var(--text-light);
    font-size: 0.9rem;
    flex-wrap: wrap;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    background: #f8f9fa;
    border-radius: 20px;
}

.status-active {
    background: #e8f5e9;
    color: #27ae60;
}

.status-inactive {
    background: #ffebee;
    color: #e74c3c;
}

.info-title {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 20px;
    line-height: 1.3;
}

.download-btn:hover {
    background: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.info-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: var(--text-color);
    margin: 30px 0;
}

.info-content p {
    margin-bottom: 20px;
}

.info-footer {
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.info-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.back-btn:hover {
    background: #5a6268;
}

.share-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.section-subtitle {
    font-size: 1.5rem;
    color: var(--primary-color);
    margin-bottom: 25px;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--secondary-color);
}

.card {
    background: var(--white);
    border-radius: var(--border-radius);
    padding: 20px;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.card-body {
    padding: 0;
}

.card-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.card-title {
    font-size: 1.1rem;
    color: var(--primary-color);
    margin: 10px 0;
    line-height: 1.4;
}

.btn-sm {
    padding: 5px 15px;
    background: var(--secondary-color);
    color: white;
    border: none;
    border-radius: 4px;
    text-decoration: none;
    font-size: 0.85rem;
    display: inline-block;
    transition: var(--transition);
}

.btn-sm:hover {
    background: #2980b9;
}

@media (max-width: 768px) {
    .info-detail {
        padding: 20px;
    }
    
    .info-meta {
        flex-direction: column;
        gap: 10px;
    }
    
    .info-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .share-section {
        justify-content: center;
        margin-top: 20px;
    }
}
</style>

<?php include '../../includes/footer.php'; ?>