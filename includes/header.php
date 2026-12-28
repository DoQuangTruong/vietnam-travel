<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentUser = $_SESSION['user'] ?? null;
$title = $pageTitle ?? 'Việt Nam Du Ký - Thiên nhiên, Văn hóa, Trải nghiệm';
$desc  = $pageDescription ?? 'Quảng bá hình ảnh các địa điểm du lịch, cẩm nang thời điểm đi và lễ hội tại Việt Nam.';
$keyword = trim($_GET['q'] ?? '');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="assets/css/style.css?v=12">
</head>
<body>

<header class="brand-header">
    <div class="container brand-inner">
        <a href="index.php" class="brand-logo">
            <span class="logo-mark" aria-hidden="true">VN</span>
            <span class="brand-text">
                <strong>Việt Nam Du Ký</strong>
                <small>Thiên nhiên, Văn hóa, Trải nghiệm</small>
            </span>
        </a>
    </div>
</header>

<div class="nav-wrapper <?= !empty($isHomePage) ? 'nav-overlay' : '' ?>">
    <nav class="container main-nav" aria-label="Điều hướng chính">
        <div class="nav-links">
            <a href="index.php">Trang chủ</a>

            <div class="nav-dropdown">
                <a href="index.php?region=bac">Miền Bắc ▾</a>
                <div class="dropdown-menu">
                    <a href="destination.php?slug=cao-bang">Cao Bằng</a>
                    <a href="destination.php?slug=ha-giang">Hà Giang</a>
                    <a href="destination.php?slug=lao-cai">Lào Cai</a>
                    <a href="destination.php?slug=son-la-yen-bai">Sơn La &amp; Yên Bái</a>
                    <a href="destination.php?slug=ninh-binh">Ninh Bình</a>
                </div>
            </div>

            <div class="nav-dropdown">
                <a href="index.php?region=trung">Miền Trung ▾</a>
                <div class="dropdown-menu">
                    <a href="destination.php?slug=quang-binh">Quảng Bình</a>
                    <a href="destination.php?slug=thua-thien-hue">Thừa Thiên Huế</a>
                    <a href="destination.php?slug=da-nang-quang-nam">Đà Nẵng &amp; Quảng Nam</a>
                    <a href="destination.php?slug=phu-yen-binh-dinh">Phú Yên &amp; Bình Định</a>
                    <a href="destination.php?slug=ninh-thuan">Ninh Thuận</a>
                    <a href="destination.php?slug=lam-dong">Lâm Đồng</a>
                </div>
            </div>

            <div class="nav-dropdown">
                <a href="index.php?region=nam">Miền Nam ▾</a>
                <div class="dropdown-menu">
                    <a href="destination.php?slug=tphcm-dong-nam-bo">Thành phố Hồ Chí Minh &amp; Đông Nam Bộ</a>
                    <a href="destination.php?slug=an-giang-tu-giac-long-xuyen">An Giang &amp; Vùng Tứ giác Long Xuyên</a>
                    <a href="destination.php?slug=can-tho-dong-thap">Cần Thơ &amp; Đồng Tháp</a>
                    <a href="destination.php?slug=kien-giang-tay-nam">Kiên Giang &amp; Biển đảo Tây Nam</a>
                    <a href="destination.php?slug=ca-mau">Cà Mau</a>
                </div>
            </div>

            <a href="guides.php">Cẩm nang</a>
            <a href="gallery.php">Thư viện ảnh</a>
            <a href="contact.php">Liên hệ</a>
        </div>

        <div class="nav-actions">
            <?php if ($currentUser): ?>
                <span class="user-greeting"><?= htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8') ?></span>
                <a href="logout.php" class="btn-login">Đăng xuất</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                    </svg>
                    <span>Đăng nhập</span>
                </a>
            <?php endif; ?>

            <div class="search-wrapper">
                <button type="button" id="searchToggle" class="search-icon-btn" aria-label="Mở tìm kiếm" aria-expanded="false">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
                <div id="searchPopover" class="search-popover" hidden>
                    <form action="index.php" method="GET" class="search-form">
                        <input type="text" id="headerSearchInput" name="q"
                               value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
                               placeholder="Tìm điểm đến, vùng miền...">
                        <button type="submit">Tìm kiếm</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
</div>

<main>