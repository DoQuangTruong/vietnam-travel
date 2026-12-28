<?php
require_once 'includes/data.php';

$pageTitle = 'Cẩm nang Du lịch - Việt Nam Du Ký';
$pageDescription = 'Tổng hợp thời điểm đẹp theo mùa, lịch lễ hội trong năm và gợi ý tuyến đường du lịch Việt Nam.';

$seasons = [
    'xuan' => [
        'label' => 'Tháng 1 – Tháng 3 (Đầu năm & Mùa xuân)',
        'note' => 'Miền Bắc có hoa đào, hoa mận vùng cao và mùa lễ hội đầu năm. Miền Trung và miền Nam trời mát, ít mưa.',
        'slugs' => ['son-la-yen-bai', 'ninh-binh', 'thua-thien-hue', 'tphcm-dong-nam-bo']
    ],
    'ha' => [
        'label' => 'Tháng 4 – Tháng 6 (Nắng đẹp & Biển êm)',
        'note' => 'Thời điểm lý tưởng cho hang động Quảng Bình, các bãi biển miền Trung và mùa lúa chín Tam Cốc.',
        'slugs' => ['quang-binh', 'da-nang-quang-nam', 'phu-yen-binh-dinh', 'ninh-thuan']
    ],
    'thu' => [
        'label' => 'Tháng 7 – Tháng 9 (Mùa vàng & Nước nổi)',
        'note' => 'Ruộng bậc thang Tây Bắc – Đông Bắc bắt đầu vào mùa lúa chín; miền Tây bước vào đầu mùa nước nổi.',
        'slugs' => ['cao-bang', 'lao-cai', 'son-la-yen-bai', 'an-giang-tu-giac-long-xuyen']
    ],
    'dong' => [
        'label' => 'Tháng 10 – Tháng 12 (Hoa vùng cao & Mùa khô phương Nam)',
        'note' => 'Đông Bắc vào mùa hoa tam giác mạch, Tây Nguyên có dã quỳ; miền Nam và đảo Tây Nam bắt đầu mùa biển êm.',
        'slugs' => ['ha-giang', 'lam-dong', 'can-tho-dong-thap', 'kien-giang-tay-nam', 'ca-mau']
    ]
];

$festivals = [
    ['time' => 'Tháng Giêng âm lịch', 'name' => 'Lễ hội Gầu Tào, Chùa Bái Đính, Lồng Tồng, Hội xuân núi Bà Đen', 'slug' => 'lao-cai'],
    ['time' => 'Tháng 2 âm lịch', 'name' => 'Lễ hội Nghinh Ông Sông Đốc (14 – 16/2 âm)', 'slug' => 'ca-mau'],
    ['time' => 'Tháng 3 âm lịch', 'name' => 'Lễ hội Hoa Lư (8 – 10/3 âm) & Chợ tình Khâu Vai (27/3 âm)', 'slug' => 'ninh-binh'],
    ['time' => 'Tháng 4 âm lịch', 'name' => 'Lễ hội Vía Bà Chúa Xứ núi Sam (23 – 27/4 âm)', 'slug' => 'an-giang-tu-giac-long-xuyen'],
    ['time' => 'Hằng tháng (14 âm lịch)', 'name' => 'Đêm phố cổ Hội An thả hoa đăng', 'slug' => 'da-nang-quang-nam'],
    ['time' => 'Tháng 6 – 7 dương lịch', 'name' => 'Lễ hội pháo hoa Đà Nẵng (DIFF) & Ngày hội Chợ nổi Cái Răng', 'slug' => 'can-tho-dong-thap'],
    ['time' => 'Tháng 8 âm lịch', 'name' => 'Lễ hội Nguyễn Trung Trực (26 – 28/8 âm) & Đua bò Bảy Núi', 'slug' => 'kien-giang-tay-nam'],
    ['time' => 'Tháng 9 dương lịch', 'name' => 'Lễ hội Mùa vàng Mù Cang Chải & Tết Độc lập Mộc Châu', 'slug' => 'son-la-yen-bai'],
    ['time' => 'Tháng 9 – 10 dương lịch', 'name' => 'Lễ hội Katê của người Chăm (đầu tháng 7 lịch Chăm)', 'slug' => 'ninh-thuan'],
    ['time' => 'Tháng 10 – 11 dương lịch', 'name' => 'Lễ hội thác Bản Giốc & Lễ hội Hoa Tam Giác Mạch', 'slug' => 'ha-giang'],
    ['time' => 'Tháng 12 dương lịch', 'name' => 'Festival Hoa Đà Lạt (theo chu kỳ tổ chức)', 'slug' => 'lam-dong']
];

$routes = [
    [
        'title' => 'Vòng cung núi đá & thác nước Đông Bắc',
        'duration' => 'Gợi ý 4 – 5 ngày',
        'desc' => 'Kết hợp đèo Mã Pí Lèng, sông Nho Quế với thác Bản Giốc và động Ngườm Ngao. Đẹp nhất từ tháng 9 đến tháng 11.',
        'slugs' => ['ha-giang', 'cao-bang']
    ],
    [
        'title' => 'Con đường di sản & biển miền Trung',
        'duration' => 'Gợi ý 5 – 6 ngày',
        'desc' => 'Hành trình từ hệ thống hang động Phong Nha, cố đô Huế đến phố cổ Hội An và bán đảo Sơn Trà.',
        'slugs' => ['quang-binh', 'thua-thien-hue', 'da-nang-quang-nam']
    ],
    [
        'title' => 'Sông nước & biển đảo Tây Nam',
        'duration' => 'Gợi ý 4 – 5 ngày',
        'desc' => 'Xuất phát từ chợ nổi buổi sớm, qua rừng tràm mùa nước nổi rồi ra quần đảo Tây Nam hoặc xuống đất Mũi.',
        'slugs' => ['can-tho-dong-thap', 'an-giang-tu-giac-long-xuyen', 'kien-giang-tay-nam', 'ca-mau']
    ]
];

include 'includes/header.php';
?>

<section class="container guide-page">
    <div class="page-intro">
        <span class="badge-green">Cẩm nang tổng hợp</span>
        <h1>Nên đi đâu, vào mùa nào &amp; lễ hội trong năm</h1>
        <p>Tra cứu nhanh thời điểm đẹp theo từng quý, lịch lễ hội tiêu biểu và các tuyến đường kết hợp nhiều tỉnh. Để xem chi tiết từng nơi, bấm thẳng vào tên địa danh.</p>
    </div>

    <nav class="guide-jump" aria-label="Mục lục cẩm nang">
        <a href="#theo-mua">Theo mùa (4 quý)</a>
        <a href="#le-hoi">Lịch lễ hội</a>
        <a href="#tuyen-duong">Tuyến đường gợi ý</a>
    </nav>

    <section id="theo-mua" class="guide-section">
        <h2>1. Điểm đến đẹp theo từng giai đoạn trong năm</h2>
        <div class="season-grid">
            <?php foreach ($seasons as $season): ?>
                <article class="season-card">
                    <h3><?= htmlspecialchars($season['label'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($season['note'], ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="pill-list">
                        <?php foreach ($season['slugs'] as $slug): ?>
                            <?php if (isset($allDestinations[$slug])): ?>
                                <a href="destination.php?slug=<?= urlencode($slug) ?>" class="place-pill">
                                    <?= htmlspecialchars($allDestinations[$slug]['name'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="le-hoi" class="guide-section">
        <h2>2. Lịch lễ hội tiêu biểu trong năm</h2>
        <div class="table-wrap">
            <table class="festival-table">
                <thead>
                    <tr>
                        <th>Thời gian</th>
                        <th>Lễ hội / Sự kiện</th>
                        <th>Xem điểm đến</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($festivals as $f): ?>
                        <?php $target = $allDestinations[$f['slug']] ?? null; ?>
                        <tr>
                            <td class="col-time"><?= htmlspecialchars($f['time'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($f['name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?php if ($target): ?>
                                    <a href="destination.php?slug=<?= urlencode($target['slug']) ?>" class="table-link">
                                        <?= htmlspecialchars($target['name'], ENT_QUOTES, 'UTF-8') ?> →
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="guide-footnote">Thời gian lễ hội âm lịch hoặc sự kiện địa phương (như Festival Hoa Đà Lạt, DIFF) có thể thay đổi theo thông báo hằng năm của từng tỉnh.</p>
    </section>

    <section id="tuyen-duong" class="guide-section">
        <h2>3. Gợi ý tuyến đường kết hợp nhiều tỉnh</h2>
        <div class="route-grid">
            <?php foreach ($routes as $route): ?>
                <article class="route-card">
                    <span class="route-duration"><?= htmlspecialchars($route['duration'], ENT_QUOTES, 'UTF-8') ?></span>
                    <h3><?= htmlspecialchars($route['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($route['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="route-stops">
                        <?php foreach ($route['slugs'] as $i => $slug): ?>
                            <?php if (isset($allDestinations[$slug])): ?>
                                <?php if ($i > 0): ?><span class="route-arrow">→</span><?php endif; ?>
                                <a href="destination.php?slug=<?= urlencode($slug) ?>">
                                    <?= htmlspecialchars($allDestinations[$slug]['name'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</section>

<?php include 'includes/footer.php'; ?>