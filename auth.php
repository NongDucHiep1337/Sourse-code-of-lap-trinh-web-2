<?php
require_once __DIR__ . '/config/db.php';

$error = '';
$success = '';

// Đảm bảo tài khoản admin mẫu trên localhost có mật khẩu chuẩn là 123456
$isLocalhost = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true);
if ($isLocalhost) {
    $adminEmail = 'admin@laptopking.vn';
    $defaultAdminPass = '123456';
    $hashAdmin = password_hash($defaultAdminPass, PASSWORD_DEFAULT);

    $checkAdmin = $pdo->prepare("SELECT id, password FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1");
    $checkAdmin->execute([$adminEmail]);
    $adminRow = $checkAdmin->fetch();

    if (!$adminRow) {
        $insAdmin = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, 'admin')");
        $insAdmin->execute(['Quản Trị Viên Laptop King', $adminEmail, '0914857199', $hashAdmin]);
    } elseif (!password_verify($defaultAdminPass, $adminRow['password'])) {
        $updAdmin = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $updAdmin->execute([$hashAdmin, $adminRow['id']]);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        $isValidPassword = false;
        if ($user) {
            if (password_verify($pass, $user['password'])) {
                $isValidPassword = true;
            } elseif (hash_equals($user['password'], $pass)) {
                $isValidPassword = true;
                $rehash = password_hash($pass, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$rehash, $user['id']]);
            }
        }

        if ($user && $isValidPassword) {
            $_SESSION['user'] = [
                'id'        => $user['id'],
                'full_name' => $user['full_name'],
                'email'     => $user['email'],
                'phone'     => $user['phone'],
                'role'      => $user['role']
            ];

            if ($user['role'] === 'admin') {
                header("Location: " . BASE_URL . "/admin/index.php");
            } elseif (!empty($_SESSION['redirect_after_login'])) {
                $redir = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
                header("Location: $redir");
            } else {
                header("Location: " . BASE_URL . "/index.php");
            }
            exit;
        } else {
            $error = "Email hoặc mật khẩu không chính xác!";
        }
    }

    if ($action === 'register') {
        $fullName = trim($_POST['full_name'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $pass     = $_POST['password'] ?? '';

        if ($fullName && $phone && $email && strlen($pass) >= 6) {
            $check = $pdo->prepare("SELECT id FROM users WHERE LOWER(email) = LOWER(?)");
            $check->execute([$email]);
            if ($check->fetch()) {
                $error = "Email này đã được đăng ký!";
            } else {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $ins = $pdo->prepare("INSERT INTO users (full_name, phone, email, password, role) VALUES (?, ?, ?, ?, 'customer')");
                $ins->execute([$fullName, $phone, $email, $hash]);
                $success = "Đăng ký tài khoản thành công! Vui lòng đăng nhập.";
            }
        } else {
            $error = "Vui lòng nhập đầy đủ thông tin (Mật khẩu tối thiểu 6 ký tự).";
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'login_required'): ?>
                <div class="alert alert-warning">Vui lòng đăng nhập hoặc đăng ký tài khoản để đặt thuê Laptop!</div>
            <?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

            <div class="card border-0 shadow-lg rounded-4 p-4">
                <ul class="nav nav-pills nav-fill mb-4" id="authTabs">
                    <li class="nav-item">
                        <button class="nav-link active fw-bold" data-bs-toggle="pill" data-bs-target="#loginPane">Đăng Nhập</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-bold" data-bs-toggle="pill" data-bs-target="#registerPane">Đăng Ký Khách Hàng</button>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane fade show active" id="loginPane">
                        <form method="POST">
                            <input type="hidden" name="action" value="login">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" required placeholder=" ">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mật khẩu</label>
                                <input type="password" name="password" class="form-control" required placeholder=" ">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Đăng Nhập</button>
                            <div class="mt-3 p-2 bg-light rounded small text-muted">
                                <strong></strong><br>
                                <code></code>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="registerPane">
                        <form method="POST">
                            <input type="hidden" name="action" value="register">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Họ và tên *</label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Số điện thoại *</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mật khẩu (từ 6 ký tự) *</label>
                                <input type="password" name="password" class="form-control" minlength="6" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-bold py-2">Tạo Tài Khoản</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>