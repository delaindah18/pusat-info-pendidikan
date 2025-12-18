<?php
require_once '../../config/config.php';

// Include functions.php jika belum
if (!function_exists('getExcerpt')) {
    // Coba include functions.php
    if (file_exists('../../includes/functions.php')) {
        require_once '../../includes/functions.php';
    } else {
        // Jika tidak ada, definisikan fungsi yang diperlukan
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
            if (empty($date)) return '-';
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
}

$page_title = "Berita Pendidikan";
?>
<?php include '../../includes/header.php'; ?>

<div class="container" style="padding-top: 60px; padding-bottom: 60px;">
    <div class="page-header" style="margin: 60px 0 40px;">
        <h1 style="font-size: 2.5rem; color: var(--primary-color);">Berita Pendidikan</h1>
        <p style="color: var(--text-light);">Informasi terkini seputar kegiatan dan perkembangan pendidikan di desa</p>
    </div>
    
    <!-- Search Bar -->
    <div class="search-bar" style="margin-bottom: 40px;">
        <form method="GET" action="" class="search-form">
            <div class="form-group" style="display: flex;">
                <input type="text" name="cari" class="form-control" placeholder="Cari berita..." 
                       value="<?php echo isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>"
                       style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                <button type="submit" class="btn btn-primary" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>
    </div>
    
    <div class="card-grid">
        <?php
        $search = isset($_GET['cari']) ? sanitize($_GET['cari']) : '';
        
        try {
            if (!empty($search)) {
                $query = "SELECT * FROM berita WHERE status = 'publish' AND (judul LIKE :search OR konten LIKE :search) ORDER BY tanggal DESC";
                $stmt = $db->prepare($query);
                $stmt->bindValue(':search', "%$search%");
            } else {
                $query = "SELECT * FROM berita WHERE status = 'publish' ORDER BY tanggal DESC";
                $stmt = $db->prepare($query);
            }
            
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $excerpt = getExcerpt($row['konten'], 120);
                    $tanggal = formatDate($row['tanggal']);
                    
                    // Default image
                    $image = !empty($row['gambar']) ? 
                        BASE_URL . 'assets/uploads/berita/' . $row['gambar'] : 
                        BASE_URL . 'assets/images/default-news.jpg';
                    
                    echo '<div class="card">
                        <img src="' . $image . '" alt="' . htmlspecialchars($row['judul']) . '" class="card-img">
                        <div class="card-body">
                            <div class="card-meta">
                                <span><i class="far fa-calendar"></i> ' . $tanggal . '</span>
                                <span><i class="far fa-eye"></i> ' . $row['dilihat'] . 'x</span>
                            </div>
                            <h3 class="card-title">' . htmlspecialchars($row['judul']) . '</h3>
                            <p class="card-text">' . htmlspecialchars($excerpt) . '</p>
                            <a href="detail.php?id=' . $row['id'] . '" class="btn btn-primary">Baca Selengkapnya</a>
                        </div>
                    </div>';
                }
            } else {
                echo '<div class="col-12">
                    <div class="alert alert-info" style="text-align: center;">
                        <i class="fas fa-info-circle"></i> ' . 
                        (!empty($search) ? 'Tidak ada berita ditemukan untuk pencarian "' . htmlspecialchars($search) . '"' : 'Belum ada berita tersedia.') . '
                    </div>
                </div>';
            }
        } catch(PDOException $e) {
            echo '<div class="alert alert-error">Error: ' . $e->getMessage() . '</div>';
        }
        ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>