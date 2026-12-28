<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

require_once 'includes/db.php';

if (empty($_SESSION['csrf_auth'])) {
    $_SESSION['csrf_auth'] = bin2hex(random_bytes(32));
}

$pageTitle = 'Đăng ký tài khoản - Việt Nam Du Ký';
$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $email = mb_strtolower(trim($_POST['email'] ?? ''), 'UTF-8');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';

    if (!hash_equals($_SESSION['csrf_auth'], $token)) {
        $errors[] = 'Phiên gửi biểu mẫu không hợp lệ. Vui lòng tải lại trang.';
    } else {
        if (mb_strlen($name, 'UTF-8') < 2) {
            $errors[] = 'Vui lòng nhập họ và tên (tối thiểu 2 ký tự).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email chưa đúng định dạng.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Mật khẩu cần tối thiểu 6 ký tự.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Mật khẩu xác nhận không khớp.';
        }

        if (empty($errors)) {
            $check = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $check->execute([$email]);

            if ($check->fetch()) {
                $errors[] = 'Email này đã được đăng ký.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
                $insert->execute([$name, $email, $hash]);

                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => (int)$pdo->lastInsertId(),
                    'name' => $name,
                    'email' => $email
                ];
                $_SESSION['csrf_auth'] = bin2hex(random_bytes(32));
                header('Location: index.php');
                exit;
            }
        }
    }
}

include 'includes/header.php';
?>

<section class="container auth-page">
    <div class="auth-card">
        <h1>Đăng ký tài khoản</h1>
        <p class="auth-sub">Tạo tài khoản để quản lý trải nghiệm trên Việt Nam Du Ký.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert-error" role="alert">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST" class="contact-form" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_auth'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-group">
                <label for="name">Họ và tên</label>
                <input type="text" id="name" name="name" required
                       value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="Nhập tên của bạn">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required
                       value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="ban@example.com">
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu (tối thiểu 6 ký tự)</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirm">Nhập lại mật khẩu</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>

            <button type="submit" class="btn-submit btn-full">Tạo tài khoản</button>
        </form>

        <p class="auth-switch">Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>