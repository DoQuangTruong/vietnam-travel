<?php
require_once 'includes/data.php';

$isHomePage = true;
$pageTitle = 'Việt Nam Du Ký - Khám phá vẻ đẹp ba miền';
$pageDescription = 'Hình ảnh thực tế và cẩm nang thời điểm du lịch đẹp nhất tại Việt Nam.';

$bannerDestinations = [];
foreach ($bannerSlugs as $slug) {
    if (isset($allDestinations[$slug])) {
        $bannerDestinations[] = $allDestinations[$slug];
    }
}

$regionNames = [
    'bac' => 'Miền Bắc',
    'trung' => 'Miền Trung',
    'nam' => 'Miền Nam'
];

$keyword = trim($_GET['q'] ?? '');
$regionFilter = trim($_GET['region'] ?? '');

if ($keyword === '' && $regionFilter === '') {
    $filtered = $bannerDestinations;
} else {
    $filtered = array_filter($allDestinations, function ($item) use ($keyword, $regionFilter) {
        if ($regionFilter !== '' && $item['region_key'] !== $regionFilter) {
            return false;
        }
        if ($keyword !== '') {
            $haystack = mb_strtolower($item['name'] . ' ' . $item['region'] . ' ' . $item['category'], 'UTF-8');
            return mb_strpos($haystack, mb_strtolower($keyword, 'UTF-8')) !== false;
        }
        return true;
    });
}

include 'includes/header.php';
?>

<section class="hero-slider" id="heroSlider" aria-label="Địa điểm nổi bật">
    <div class="hero-slides">
        <?php foreach ($bannerDestinations as $index => $item): ?>
            <div class="hero-slide <?= $index === 0 ? 'active' : '' ?>">
                <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                     alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                     decoding="async"
                     onerror="this.style.display='none'">
                <div class="container hero-slide-inner">
                    <div class="hero-slide-content">
                        <span class="badge-green">
                            <?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?> • <?= htmlspecialchars($item['region'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <h1><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></h1>
                        <p><?= htmlspecialchars($item['summary'], ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="hero-slide-meta">
                            <span>Thời điểm đẹp: <strong><?= htmlspecialchars($item['best_time'], ENT_QUOTES, 'UTF-8') ?></strong></span>
                            <a href="destination.php?slug=<?= urlencode($item['slug']) ?>" class="hero-cta">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <button type="button" class="hero-arrow prev" aria-label="Địa điểm trước">&#10094;</button>
    <button type="button" class="hero-arrow next" aria-label="Địa điểm tiếp theo">&#10095;</button>

    <div class="hero-dots" aria-label="Chọn địa điểm">
        <?php foreach ($bannerDestinations as $index => $item): ?>
            <button type="button" class="hero-dot <?= $index === 0 ? 'active' : '' ?>"
                    data-index="<?= $index ?>"
                    aria-label="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"></button>
        <?php endforeach; ?>
    </div>
</section>

<section id="cam-nang" class="container main-layout">
    <div class="content-left">
        <div class="section-head">
            <h2>
                <?php if ($keyword !== ''): ?>
                    Kết quả cho "<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
                <?php elseif (isset($regionNames[$regionFilter])): ?>
                    Điểm đến <?= htmlspecialchars($regionNames[$regionFilter], ENT_QUOTES, 'UTF-8') ?> (<?= count($filtered) ?>)
                <?php else: ?>
                    Điểm đến nổi bật
                <?php endif; ?>
            </h2>
            <?php if ($keyword !== '' || $regionFilter !== ''): ?>
                <a href="index.php" class="reset-link">Xem mặc định</a>
            <?php endif; ?>
        </div>

        <?php if (empty($filtered)): ?>
            <p class="empty-note">Chưa có địa điểm phù hợp với từ khóa bạn tìm.</p>
        <?php else: ?>
            <?php foreach ($filtered as $item): ?>
                <article class="horizontal-card">
                    <a href="destination.php?slug=<?= urlencode($item['slug']) ?>" class="h-thumb">
                        <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                             alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                             loading="lazy"
                             onerror="this.style.display='none'">
                    </a>
                    <div class="h-body">
                        <h3>
                            <a href="destination.php?slug=<?= urlencode($item['slug']) ?>">
                                <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </h3>
                        <div class="meta-line">
                            <span>Mùa đẹp: <?= htmlspecialchars($item['best_time'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span>•</span>
                            <span><?= htmlspecialchars($item['region'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <p><?= htmlspecialchars($item['summary'], ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="tag-line">
                            <span>#<?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <aside class="sidebar-right">
        <div id="thu-vien" class="widget-box">
            <h3>Thư viện ảnh</h3>
            <div class="gallery-grid">
                <?php foreach (array_slice($bannerDestinations, 0, 4) as $item): ?>
                    <a href="destination.php?slug=<?= urlencode($item['slug']) ?>" class="gallery-item">
                        <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                             alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                             loading="lazy"
                             onerror="this.style.display='none'">
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="widget-box">
            <h3>Gợi ý theo mùa</h3>
            <ul class="season-list">
                <li><a href="destination.php?slug=ha-giang">Hà Giang — Mùa hoa tam giác mạch (Tháng 9 – 11)</a></li>
                <li><a href="destination.php?slug=lam-dong">Lâm Đồng — Mùa hoa dã quỳ (Tháng 10 – 12)</a></li>
                <li><a href="destination.php?slug=can-tho-dong-thap">Cần Thơ &amp; Đồng Tháp — Mùa khô sông nước (Tháng 12 – 4)</a></li>
                <li><a href="destination.php?slug=kien-giang-tay-nam">Kiên Giang — Mùa biển êm (Tháng 11 – 4)</a></li>
            </ul>
        </div>
    </aside>
</section>

<?php include 'includes/footer.php'; ?>