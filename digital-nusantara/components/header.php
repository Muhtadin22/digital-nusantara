<?php
// Trik Senior: Mendapatkan nama file yang sedang dibuka untuk fitur 'Active Menu'
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title : 'PT. Digital Nusantara | Solusi IT Enterprise'; ?></title>
    
    <meta name="description" content="<?= isset($meta_desc) ? $meta_desc : 'PT. Digital Nusantara menyediakan solusi IT, pengembangan web, dan aplikasi mobile enterprise terpercaya di Indonesia.'; ?>">
    <meta name="keywords" content="<?= isset($meta_keywords) ? $meta_keywords : 'software house, web development, aplikasi mobile, IT consulting, digital agency jakarta'; ?>">
    <meta name="author" content="PT. Digital Nusantara">
    <meta name="robots" content="index, follow">

    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.digitalnusantara.com/">
    <meta property="og:title" content="<?= isset($page_title) ? $page_title : 'PT. Digital Nusantara'; ?>">
    <meta property="og:description" content="<?= isset($meta_desc) ? $meta_desc : 'Solusi transformasi digital untuk masa depan bisnis Anda.'; ?>">
    <meta property="og:image" content="<?= isset($og_image) ? $og_image : 'assets/img/default-og-image.jpg'; ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="css/global.css">
    <?php if(isset($page_css)): ?>
        <link rel="stylesheet" href="<?= $page_css; ?>">
    <?php endif; ?>
</head>
<body>

<div class="top-bar bg-dark text-white py-2 d-none d-lg-block border-bottom border-primary border-2">
    <div class="container d-flex justify-content-between align-items-center small fw-semibold opacity-75">
        <div class="d-flex gap-4">
            <span>✉️ hello@digitalnusantara.com</span>
            <span>📞 +62 21 8000 9000</span>
        </div>
        <div>
            <span>🕒 Jam Operasional: Senin - Jumat (09:00 - 17:00 WIB)</span>
        </div>
    </div>
</div>

<header id="mainNav" class="sticky-top bg-white transition-all shadow-sm">
    <nav class="navbar navbar-expand-lg py-3">
        <div class="container">
            
            <a class="navbar-brand" href="index.php">
    <img src="assets/img/LOGO2.png" alt="Logo PT. Digital Nusantara" style="height: 70px; width: auto; object-fit: contain; transition: all 0.3s ease;">
</a>
            
            <button class="navbar-toggler border-0 shadow-none px-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= ($current_page == 'tentang.php') ? 'active' : ''; ?>" href="tentang.php">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= ($current_page == 'layanan.php') ? 'active' : ''; ?>" href="layanan.php">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 <?= ($current_page == 'kontak.php') ? 'active' : ''; ?>" href="kontak.php">Kontak</a>
                    </li>
                    <li class="nav-item mt-3 mt-lg-0 ms-lg-3">
                        <a class="btn btn-primary text-white px-4 py-2 rounded-pill fw-bold shadow-sm btn-hover d-block d-lg-inline-block" href="kontak.php">
                            Hubungi Kami
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main>