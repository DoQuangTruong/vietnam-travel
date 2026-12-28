<?php
session_start();
require_once 'includes/data.php';

$pageTitle = 'Liên hệ - Việt Nam Du Ký';
$pageDescription = 'Gửi góp ý, bổ sung hình ảnh hoặc yêu cầu tư vấn lịch trình du lịch Việt Nam.';

if (empty($_SESSION['csrf_contact'])) {
    $_SESSION['csrf_contact'] = bin2hex(random_bytes(32));
}

$errors = [];
$success = false;
$formData = [
    'name' => '',
    'email' => '',
    'topic' => 'gop-y',
    'destination' => '',
    'message' => ''
];

$topics = [
    'gop-y' => 'Góp ý / Bổ sung hình ảnh',
    'lich-trinh' => 'Tư vấn lịch trình',
    'hop-tac' => 'Hợp tác quảng bá',
    'khac' => 'Nội dung khác'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $honeypot = trim($_POST['website'] ?? '');

    $formData['name'] = trim($_POST['name'] ?? '');
    $formData['email'] = trim($_POST['email'] ?? '');
    $formData['topic'] = $_POST['topic'] ?? 'gop-y';
    $formData['destination'] = trim($_POST['destination'] ?? '');
    $formData['message'] = trim($_POST['message'] ?? '');

    if (!hash_equals($_SESSION['csrf_contact'], $token)) {
        $errors[] = 'Phiên gửi biểu mẫu không hợp lệ. Vui lòng tải lại trang và thử lại.';
    } elseif ($honeypot !== '') {
        // Bỏ qua nếu bot tự điền ô ẩn
        $success = true;
    } else {
        if ($formData['name'] === '' || mb_strlen($formData['name'], 'UTF-8') < 2) {
            $errors[] = 'Vui lòng nhập họ và tên (tối thiểu 2 ký tự).';
        }
        if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Địa chỉ email chưa đúng định dạng.';
        }
        if (!array_key_exists($formData['topic'], $topics)) {
            $formData['topic'] = 'khac';
        }
        if ($formData['destination'] !== '' && !isset($allDestinations[$formData['destination']])) {
            $formData['destination'] = '';
        }
        if (mb_strlen($formData['message'], 'UTF-8') < 10) {
            $errors[] = 'Nội dung cần ít nhất 10 ký tự.';
        }

        if (empty($errors)) {
            $storageDir = __DIR__ . '/storage';
            if (!is_dir($storageDir)) {
                mkdir($storageDir, 0755, true);
            }
            $htaccess = $storageDir . '/.htaccess';
            if (!file_exists($htaccess)) {
                file_put_contents($htaccess, "Require all denied\n");
            }

            $entry = [
                'created_at' => date('Y-m-d H:i:s'),
                'name' => $formData['name'],
                'email' => $formData['email'],
                'topic' => $topics[$formData['topic']],
                'destination' => $formData['destination'] !== '' ? $allDestinations[$formData['destination']]['name'] : '',
                'message' => $formData['message']
            ];

            $saved = file_put_contents(
                $storageDir . '/contacts.jsonl',
                json_encode($entry, JSON_UNESCAPED_UNICODE) . PHP_EOL,
                FILE_APPEND | LOCK_EX
            );

            if ($saved === false) {
                $errors[] = 'Không thể lưu tin nhắn lúc này. Vui lòng kiểm tra quyền ghi thư mục.';
            } else {
                $success = true;
                $_SESSION['csrf_contact'] = bin2hex(random_bytes(32));
                $formData = ['name' => '', 'email' => '', 'topic' => 'gop-y', 'destination' => '', 'message' => ''];
            }
        }
    }
}

include 'includes/header.php';
?>

<section class="container contact-page">
    <div class="page-intro">
        <span class="badge-green">Liên hệ</span>
        <h1>Góp ý &amp; Tư vấn lịch trình</h1>
        <p>Gửi câu hỏi về thời điểm du lịch, đề xuất thêm địa danh hoặc chia sẻ hình ảnh thực tế của bạn.</p>
    </div>

    <div class="contact-layout">
        <div class="contact-card">
            <?php if ($success): ?>
                <div class="alert-success" role="status">
                    Đã tiếp nhận tin nhắn của bạn. Cảm ơn bạn đã liên hệ Việt Nam Du Ký.
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert-error" role="alert">
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="contact.php" method="POST" class="contact-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_contact'], ENT_QUOTES, 'UTF-8') ?>">
                <div class="hp-field" aria-hidden="true">
                    <label for="website">Website</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Họ và tên <span class="req">*</span></label>
                        <input type="text" id="name" name="name" required
                               value="<?= htmlspecialchars($formData['name'], ENT_QUOTES, 'UTF-8') ?>"
                               placeholder="Nhập tên của bạn">
                    </div>
                    <div class="form-group">
                        <label for="email">Email <span class="req">*</span></label>
                        <input type="email" id="email" name="email" required
                               value="<?= htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8') ?>"
                               placeholder="ban@example.com">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="topic">Chủ đề</label>
                        <select id="topic" name="topic">
                            <?php foreach ($topics as $key => $label): ?>
                                <option value="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= $formData['topic'] === $key ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="destination">Địa điểm quan tâm (tùy chọn)</label>
                        <select id="destination" name="destination">
                            <option value="">-- Không chọn cụ thể --</option>
                            <?php foreach ($allDestinations as $slug => $item): ?>
                                <option value="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= $formData['destination'] === $slug ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Nội dung <span class="req">*</span></label>
                    <textarea id="message" name="message" rows="5" required
                              placeholder="Mô tả câu hỏi, góp ý hoặc dự định chuyến đi của bạn..."><?= htmlspecialchars($formData['message'], ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <button type="submit" class="btn-submit">Gửi liên hệ</button>
            </form>
        </div>

        <aside class="contact-aside">
            <div class="widget-box">
                <h3>Thông tin liên hệ</h3>
                <ul class="info-list">
                    <li><strong>Email:</strong> (thay bằng email thật của bạn)</li>
                    <li><strong>Điện thoại / Zalo:</strong> (thay bằng số của bạn)</li>
                    <li><strong>Thời gian phản hồi:</strong> Trong vòng 24 giờ</li>
                </ul>
            </div>

            <div class="widget-box">
                <h3>Tra cứu nhanh</h3>
                <ul class="season-list">
                    <li><a href="guides.php">Xem cẩm nang theo mùa &amp; lễ hội →</a></li>
                    <li><a href="gallery.php">Xem thư viện ảnh ba miền →</a></li>
                </ul>
            </div>
        </aside>
    </div>
</section>

<?php include 'includes/footer.php'; ?>