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

$pageTitle = 'Đăng nhập - Việt Nam Du Ký';
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $email = mb_strtolower(trim($_POST['email'] ?? ''), 'UTF-8');
    $password = $_POST['password'] ?? '';

    if (!hash_equals($_SESSION['csrf_auth'], $token)) {
        $error = 'Phiên đăng nhập không hợp lệ. Vui lòng tải lại trang.';
    } else {
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int)$user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ];
            $_SESSION['csrf_auth'] = bin2hex(random_bytes(32));
            header('Location: index.php');
            exit;
        } else {
            $error = 'Email hoặc mật khẩu chưa đúng.';
        }
    }
}

include 'includes/header.php';
?>

<section class="container auth-page">
    <div class="auth-card">
        <h1>Đăng nhập</h1>
        <p class="auth-sub">Nhập email và mật khẩu để truy cập tài khoản của bạn.</p>

        <?php if ($error !== ''): ?>
            <div class="alert-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="contact-form" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_auth'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required
                       value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="ban@example.com">
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn-submit btn-full">Đăng nhập</button>
        </form>

        <p class="auth-switch">Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>