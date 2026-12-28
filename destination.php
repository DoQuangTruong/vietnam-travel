<?php
require_once 'includes/data.php';

$slug = trim($_GET['slug'] ?? '');
$place = $allDestinations[$slug] ?? null;

if (!$place) {
    http_response_code(404);
    $pageTitle = 'Không tìm thấy địa điểm - Việt Nam Du Ký';
    include 'includes/header.php';
    ?>
    <section class="container detail-page">
        <h1>Không tìm thấy địa điểm</h1>
        <p class="empty-note">Địa điểm bạn truy cập không tồn tại hoặc đã thay đổi đường dẫn.</p>
        <a href="index.php" class="back-link">← Quay lại trang chủ</a>
    </section>
    <?php
    include 'includes/footer.php';
    exit;
}

$related = array_filter($allDestinations, function ($item) use ($place) {
    return $item['region_key'] === $place['region_key'] && $item['slug'] !== $place['slug'];
});

$pageTitle = $place['name'] . ' - Việt Nam Du Ký';
$pageDescription = $place['summary'];
include 'includes/header.php';
?>

<section class="container detail-page">
    <a href="index.php?region=<?= urlencode($place['region_key']) ?>" class="back-link">
        ← Xem tất cả điểm đến <?= htmlspecialchars($place['region'], ENT_QUOTES, 'UTF-8') ?>
    </a>
    <div class="detail-head">
        <span class="badge-green"><?= htmlspecialchars($place['category'], ENT_QUOTES, 'UTF-8') ?></span>
        <h1><?= htmlspecialchars($place['name'], ENT_QUOTES, 'UTF-8') ?></h1>
    </div>

    <div class="tabs" role="tablist">
        <button type="button" class="tab-btn active" role="tab" onclick="openTab('overview', this)">Hình ảnh &amp; Tổng quan</button>
        <button type="button" class="tab-btn" role="tab" onclick="openTab('guide', this)">Cẩm nang: Tháng đi &amp; Lễ hội</button>
    </div>

    <div id="overview" class="tab-panel active">
        <div class="detail-grid">
            <div class="detail-photo">
                <img src="<?= htmlspecialchars($place['image'], ENT_QUOTES, 'UTF-8') ?>"
                     alt="<?= htmlspecialchars($place['name'], ENT_QUOTES, 'UTF-8') ?>"
                     onerror="this.style.display='none'">
            </div>
            <div class="detail-info">
                <p class="lead-text"><?= htmlspecialchars($place['summary'], ENT_QUOTES, 'UTF-8') ?></p>
                <div class="quick-facts">
                    <div><strong>Vùng miền:</strong> <?= htmlspecialchars($place['region'], ENT_QUOTES, 'UTF-8') ?></div>
                    <div><strong>Thời điểm đẹp nhất:</strong> <?= htmlspecialchars($place['best_time'], ENT_QUOTES, 'UTF-8') ?></div>
                    <div><strong>Lễ hội tiêu biểu:</strong> <?= htmlspecialchars($place['festival'], ENT_QUOTES, 'UTF-8') ?></div>
                    <div><strong>Lưu ý thời tiết:</strong> <?= htmlspecialchars($place['weather_note'], ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            </div>
        </div>

        <div class="detail-extras">
            <?php if (!empty($place['highlights'])): ?>
                <div class="extra-card">
                    <h3>Cảnh quan &amp; điểm dừng đáng chú ý</h3>
                    <div class="story-list">
                        <?php foreach ($place['highlights'] as $spot): ?>
                            <div class="story-item">
                                <strong><?= htmlspecialchars($spot['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <p><?= htmlspecialchars($spot['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($place['cuisine'])): ?>
                <div class="extra-card">
                    <h3>Ẩm thực đặc trưng</h3>
                    <div class="story-list">
                        <?php foreach ($place['cuisine'] as $dish): ?>
                            <div class="story-item">
                                <strong><?= htmlspecialchars($dish['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <p><?= htmlspecialchars($dish['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="guide" class="tab-panel">
        <div class="guide-box">
            <h3>Nên đi vào tháng mấy?</h3>
            <p><?= htmlspecialchars($place['guide_months'], ENT_QUOTES, 'UTF-8') ?></p>
            <h3>Lễ hội &amp; sự kiện theo thời gian</h3>
            <p><?= htmlspecialchars($place['guide_festivals'], ENT_QUOTES, 'UTF-8') ?></p>
            <h3>Lưu ý thời tiết</h3>
            <p><?= htmlspecialchars($place['weather_note'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php if (!empty($place['tips'])): ?>
                <h3>Kinh nghiệm di chuyển &amp; chuẩn bị</h3>
                <p><?= htmlspecialchars($place['tips'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($related)): ?>
        <div class="related-section">
            <h2>Địa điểm khác tại <?= htmlspecialchars($place['region'], ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="related-grid">
                <?php foreach ($related as $item): ?>
                    <a href="destination.php?slug=<?= urlencode($item['slug']) ?>" class="related-card">
                        <div class="related-thumb">
                            <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                                 alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                                 loading="lazy"
                                 onerror="this.style.display='none'">
                        </div>
                        <div class="related-body">
                            <strong><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <small><?= htmlspecialchars($item['best_time'], ENT_QUOTES, 'UTF-8') ?></small>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</section>

<script>
function openTab(tabId, btn) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(tabId).classList.add('active');
    btn.classList.add('active');
}
</script>

<?php include 'includes/footer.php'; ?>