<?php
// Include init.php terlebih dahulu
require_once '../../includes/init.php';

// Cek apakah parameter id tersedia
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id']; // Sudah disanitasi oleh init.php
$page_title = "Detail Berita";

try {
    // Query untuk mendapatkan detail berita
    $query = "SELECT * FROM berita WHERE id = :id AND status = 'publish'";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        header('Location: index.php');
        exit();
    }
    
    $berita = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Update jumlah dilihat
    $updateQuery = "UPDATE berita SET dilihat = dilihat + 1 WHERE id = :id";
    $updateStmt = $db->prepare($updateQuery);
    $updateStmt->bindParam(':id', $id, PDO::PARAM_INT);
    $updateStmt->execute();
    
    $page_title = $berita['judul'];
    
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
        <a href="index.php" class="breadcrumb-item">Berita</a>
        <span class="breadcrumb-divider">/</span>
        <span class="breadcrumb-item active">Detail</span>
    </nav>
    
    <div class="detail-container">
        <article class="article-detail">
            <header class="article-header">
                <div class="article-meta">
                    <span class="meta-item">
                        <i class="far fa-calendar"></i>
                        <?php echo formatDate($berita['tanggal']); ?>
                    </span>
                    <span class="meta-item">
                        <i class="far fa-user"></i>
                        <?php echo htmlspecialchars($berita['penulis'] ?: 'Admin'); ?>
                    </span>
                    <span class="meta-item">
                        <i class="far fa-eye"></i>
                        <?php echo ($berita['dilihat'] + 1); ?> kali dilihat
                    </span>
                </div>
                
                <h1 class="article-title"><?php echo htmlspecialchars($berita['judul']); ?></h1>
                
                <?php if ($berita['gambar']): ?>
                <div class="article-image">
                    <img src="<?php echo BASE_URL; ?>assets/uploads/berita/<?php echo htmlspecialchars($berita['gambar']); ?>" 
                         alt="<?php echo htmlspecialchars($berita['judul']); ?>" 
                         class="img-fluid">
                    <div class="image-caption">
                        Ilustrasi: <?php echo htmlspecialchars($berita['judul']); ?>
                    </div>
                </div>
                <?php endif; ?>
            </header>
            
            <div class="article-content">
                <?php echo nl2br(htmlspecialchars($berita['konten'])); ?>
            </div>
            
            <footer class="article-footer">
                <div class="article-tags">
                    <span class="tags-label">
                        <i class="fas fa-tags"></i> Tags:
                    </span>
                    <a href="javascript:void(0)" class="tag">Pendidikan</a>
                    <a href="javascript:void(0)" class="tag">Desa</a>
                    <a href="javascript:void(0)" class="tag">Berita</a>
                </div>
                
                <div class="share-buttons">
                    <span class="share-label">Bagikan:</span>
                    <a href="javascript:void(0)" class="share-btn facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="javascript:void(0)" class="share-btn twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="javascript:void(0)" class="share-btn whatsapp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="javascript:void(0)" class="share-btn telegram">
                        <i class="fab fa-telegram"></i>
                    </a>
                </div>
            </footer>
        </article>
        
        <!-- Related News -->
        <section class="related-news" style="margin-top: 60px;">
            <h3 class="section-subtitle">Berita Terkait</h3>
            
            <div class="card-grid" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
                <?php
                try {
                    $relatedQuery = "SELECT * FROM berita 
                                   WHERE id != :id AND status = 'publish' 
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
                                <img src="' . BASE_URL . 'assets/uploads/berita/' . htmlspecialchars($related['gambar']) . '" 
                                     alt="' . htmlspecialchars($related['judul']) . '" 
                                     class="card-img">
                                <div class="card-body">
                                    <h4 class="card-title" style="font-size: 1.1rem;">' . htmlspecialchars($related['judul']) . '</h4>
                                    <p class="card-text" style="font-size: 0.9rem;">' . htmlspecialchars($excerpt) . '</p>
                                    <a href="detail.php?id=' . $related['id'] . '" class="btn btn-sm">Baca</a>
                                </div>
                            </div>';
                        }
                    }
                } catch(PDOException $e) {
                    // Skip error untuk related news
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

.article-detail {
    background: var(--white);
    border-radius: var(--border-radius);
    padding: 40px;
    box-shadow: var(--shadow);
}

.article-header {
    margin-bottom: 30px;
}

.article-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    color: var(--text-light);
    font-size: 0.9rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 5px;
}

.article-title {
    font-size: 2.2rem;
    color: var(--primary-color);
    margin-bottom: 25px;
    line-height: 1.3;
}

.article-image {
    margin: 30px 0;
    border-radius: var(--border-radius);
    overflow: hidden;
}

.article-image img {
    width: 100%;
    height: auto;
    display: block;
}

.image-caption {
    text-align: center;
    font-style: italic;
    color: var(--text-light);
    margin-top: 10px;
    font-size: 0.9rem;
}

.article-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: var(--text-color);
}

.article-content p {
    margin-bottom: 20px;
}

.article-footer {
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.article-tags {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.tags-label {
    font-weight: 500;
    color: var(--primary-color);
}

.tag {
    background: #f0f7ff;
    color: var(--secondary-color);
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    text-decoration: none;
    transition: var(--transition);
}

.tag:hover {
    background: var(--secondary-color);
    color: white;
}

.share-buttons {
    display: flex;
    align-items: center;
    gap: 15px;
}

.share-label {
    font-weight: 500;
    color: var(--primary-color);
}

.share-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    color: white;
    text-decoration: none;
    transition: var(--transition);
}

.share-btn.facebook { background: #3b5998; }
.share-btn.twitter { background: #1da1f2; }
.share-btn.whatsapp { background: #25d366; }
.share-btn.telegram { background: #0088cc; }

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
</style>

<?php include '../../includes/footer.php'; ?>