<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - <?php echo $page_title ?? 'Beranda'; ?></title>
    <meta name="description" content="<?php echo SITE_DESCRIPTION; ?>">
    <meta name="author" content="<?php echo SITE_AUTHOR; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>assets/images/logo.png">
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/responsive.css?v=<?php echo time(); ?>">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
      /* Top Info Bar */
.top-info-bar {
    background-color: #2c3e50;
    color: #ecf0f1;
    padding: 8px 0;
    font-size: 14px;
    border-bottom: 1px solid #34495e;
}

.top-info-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.contact-info {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.info-item i {
    color: #3498db;
    font-size: 12px;
}

/* Login Button */
.login-btn {
    background-color: #3498db;
    color: white;
    padding: 6px 15px;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
}

.login-btn:hover {
    background-color: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Responsive Styles */
@media (max-width: 768px) {
    .top-info-content {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
    
    .contact-info {
        flex-direction: column;
        gap: 5px;
    }
    
    .info-item {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .top-info-bar {
        font-size: 12px;
        padding: 6px 0;
    }
    
    .login-btn {
        padding: 5px 12px;
        font-size: 13px;
    }
}
    </style>
</head>
<body>
    <!-- Loading Animation -->
    <div class="loader">
        <div class="spinner"></div>
    </div>
    
    <!-- Top Info Bar -->
    <div class="top-info-bar">
        <div class="container">
            <div class="top-info-content">
                <div class="contact-info">
                    <span class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        Ofa Padang Mahondang, Kec. Pulo Rakyat, Kab. Asahan
                    </span>
                    <span class="info-item">
                        <i class="fas fa-envelope"></i>
                        pendidikan@ofa-padang.desa.id
                    </span>
                    <span class="info-item">
                        <i class="fas fa-phone"></i>
                        (0623) 456789
                    </span>
                </div>
                <div class="top-actions">
                    <a href="<?php echo BASE_URL; ?>admin/login.php" class="login-btn">
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="<?php echo BASE_URL; ?>index.php">
                        <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="Logo Desa">
                        <div class="logo-text">
                            <h1>Pusat Informasi Pendidikan</h1>
                            <p>Desa Ofa Padang Mahondang</p>
                        </div>
                    </a>
                </div>
                
                <div class="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </div>
                
                <?php include 'navigation.php'; ?>
            </div>
        </div>
    </header>
    
    <main class="main-content">