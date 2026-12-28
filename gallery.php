<?php
require_once 'includes/data.php';

$pageTitle = 'Thư viện ảnh - Việt Nam Du Ký';
$pageDescription = 'Bộ sưu tập hình ảnh thực tế các địa điểm du lịch ba miền Việt Nam.';

$availablePhotos = array_values(array_filter($allDestinations, function ($item) {
    return file_exists(__DIR__ . '/' . $item['image']);
}));

$activeRegion = $_GET['region'] ?? 'all';
if (!in_array($activeRegion, ['all', 'bac', 'trung', 'nam'], true)) {
    $activeRegion = 'all';
}

include 'includes/header.php';
?>

<section class="container gallery-page">
    <div class="page-intro">
        <span class="badge-green">Thư viện ảnh</span>
        <h1>Khoảnh khắc ba miền Việt Nam</h1>
        <p>Đang hiển thị <strong><?= count($availablePhotos) ?> / <?= count($allDestinations) ?></strong> địa danh đã có ảnh. Bấm vào từng ảnh để phóng to.</p>
    </div>

    <div class="gallery-filters" role="group" aria-label="Lọc ảnh theo vùng miền">
        <button type="button" class="filter-btn <?= $activeRegion === 'all' ? 'active' : '' ?>" data-filter="all">Tất cả</button>
        <button type="button" class="filter-btn <?= $activeRegion === 'bac' ? 'active' : '' ?>" data-filter="bac">Miền Bắc</button>
        <button type="button" class="filter-btn <?= $activeRegion === 'trung' ? 'active' : '' ?>" data-filter="trung">Miền Trung</button>
        <button type="button" class="filter-btn <?= $activeRegion === 'nam' ? 'active' : '' ?>" data-filter="nam">Miền Nam</button>
    </div>

    <?php if (empty($availablePhotos)): ?>
        <p class="empty-note">Chưa tìm thấy tệp ảnh nào trong thư mục <code>assets/images/</code>.</p>
    <?php else: ?>
        <div class="photo-grid" id="photoGrid">
            <?php foreach ($availablePhotos as $item): ?>
                <?php $hidden = ($activeRegion !== 'all' && $item['region_key'] !== $activeRegion); ?>
                <figure class="photo-card <?= $hidden ? 'is-hidden' : '' ?>"
                        data-region="<?= htmlspecialchars($item['region_key'], ENT_QUOTES, 'UTF-8') ?>"
                        data-src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                        data-name="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                        data-meta="<?= htmlspecialchars($item['region'] . ' • ' . $item['best_time'], ENT_QUOTES, 'UTF-8') ?>"
                        data-link="destination.php?slug=<?= urlencode($item['slug']) ?>"
                        tabindex="0"
                        role="button"
                        aria-label="Xem ảnh <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>">
                    <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
                         alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                         loading="lazy">
                    <figcaption class="photo-caption">
                        <strong><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <small><?= htmlspecialchars($item['region'], ENT_QUOTES, 'UTF-8') ?></small>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
        <p id="filterEmpty" class="empty-note" hidden>Chưa có ảnh thuộc vùng miền này.</p>
    <?php endif; ?>
</section>

<!-- Khung phóng to ảnh (Lightbox) -->
<div id="lightbox" class="lightbox" hidden aria-modal="true" role="dialog" aria-label="Xem ảnh phóng to">
    <button type="button" class="lb-close" id="lbClose" aria-label="Đóng">&times;</button>
    <button type="button" class="lb-arrow lb-prev" id="lbPrev" aria-label="Ảnh trước">&#10094;</button>
    <div class="lb-content">
        <img id="lbImg" src="" alt="">
        <div class="lb-bar">
            <div>
                <strong id="lbTitle"></strong>
                <small id="lbMeta"></small>
            </div>
            <a id="lbLink" href="#" class="hero-cta">Xem chi tiết</a>
        </div>
    </div>
    <button type="button" class="lb-arrow lb-next" id="lbNext" aria-label="Ảnh tiếp theo">&#10095;</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const cards = Array.from(document.querySelectorAll('.photo-card'));
    const filterEmpty = document.getElementById('filterEmpty');

    const lightbox = document.getElementById('lightbox');
    const lbImg = document.getElementById('lbImg');
    const lbTitle = document.getElementById('lbTitle');
    const lbMeta = document.getElementById('lbMeta');
    const lbLink = document.getElementById('lbLink');
    const lbClose = document.getElementById('lbClose');
    const lbPrev = document.getElementById('lbPrev');
    const lbNext = document.getElementById('lbNext');

    let currentIndex = 0;

    function getVisibleCards() {
        return cards.filter(c => !c.classList.contains('is-hidden'));
    }

    // Lọc theo vùng miền
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const region = btn.dataset.filter;
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            cards.forEach(card => {
                const match = region === 'all' || card.dataset.region === region;
                card.classList.toggle('is-hidden', !match);
            });

            if (filterEmpty) {
                filterEmpty.hidden = getVisibleCards().length > 0;
            }
        });
    });

    function showLightboxAt(index) {
        const visible = getVisibleCards();
        if (!visible.length) return;
        currentIndex = (index + visible.length) % visible.length;
        const card = visible[currentIndex];
        lbImg.src = card.dataset.src;
        lbImg.alt = card.dataset.name;
        lbTitle.textContent = card.dataset.name;
        lbMeta.textContent = card.dataset.meta;
        lbLink.href = card.dataset.link;
        lightbox.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lightbox.hidden = true;
        lbImg.src = '';
        document.body.style.overflow = '';
    }

    cards.forEach(card => {
        card.addEventListener('click', () => {
            const visible = getVisibleCards();
            showLightboxAt(visible.indexOf(card));
        });
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                const visible = getVisibleCards();
                showLightboxAt(visible.indexOf(card));
            }
        });
    });

    if (lbClose) lbClose.addEventListener('click', closeLightbox);
    if (lbPrev) lbPrev.addEventListener('click', () => showLightboxAt(currentIndex - 1));
    if (lbNext) lbNext.addEventListener('click', () => showLightboxAt(currentIndex + 1));

    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLightbox();
    });

    document.addEventListener('keydown', (e) => {
        if (lightbox.hidden) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') showLightboxAt(currentIndex - 1);
        if (e.key === 'ArrowRight') showLightboxAt(currentIndex + 1);
    });
});
</script>

<?php include 'includes/footer.php'; ?>