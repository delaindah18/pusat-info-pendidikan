<nav class="main-nav">
    <ul class="nav-list">
        <li><a href="<?php echo BASE_URL; ?>index.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], '/modules/') === false) ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> Beranda
        </a></li>
        <li><a href="<?php echo BASE_URL; ?>modules/berita/index.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'berita') !== false ? 'active' : ''; ?>">
            <i class="fas fa-newspaper"></i> Berita
        </a></li>
        <li><a href="<?php echo BASE_URL; ?>modules/galeri/index.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'galeri') !== false ? 'active' : ''; ?>">
            <i class="fas fa-images"></i> Galeri
        </a></li>
        <li><a href="<?php echo BASE_URL; ?>modules/prestasi/index.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'prestasi') !== false ? 'active' : ''; ?>">
            <i class="fas fa-trophy"></i> Prestasi
        </a></li>
        <li><a href="<?php echo BASE_URL; ?>modules/informasi/index.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'informasi') !== false ? 'active' : ''; ?>">
            <i class="fas fa-info-circle"></i> Informasi
        </a></li>
        <li><a href="<?php echo BASE_URL; ?>modules/kontak/index.php" class="<?php echo strpos($_SERVER['REQUEST_URI'], 'kontak') !== false ? 'active' : ''; ?>">
            <i class="fas fa-envelope"></i> Kontak
        </a></li>
    </ul>
</nav>