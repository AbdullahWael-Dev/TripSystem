<?php
require 'includes/auth.php';
if (is_logged_in()) redirect(dashboard_path());

$error = '';
$name = $email = $phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    require 'config/db.php';

    $name     = trim(post('name'));
    $email    = trim(post('email'));
    $phone    = trim(post('phone'));
    $password = post('password');

    $stmt = $conn->prepare("SELECT COUNT(*) FROM Users WHERE email = ?");
    $stmt->execute([$email]);

    if (!$name || !$email || !$phone || strlen($password) < 8) {
        $error = 'Fill all fields. Password must be at least 8 characters.';
    } elseif ($password !== post('confirm_password')) {
        $error = 'Passwords do not match.';
    } elseif ($stmt->fetchColumn() > 0) {
        $error = 'This email is already registered.';
    } else {
        $stmt = $conn->prepare("INSERT INTO Users (name, email, password, phone, role)
            VALUES (?, ?, ?, ?, 'user')");
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone]);
        redirect('login.php?registered=1');
    }
}

$page_title = 'Register';
$base = '';
require 'includes/navbar.php';
?>
<div class="card auth-card p-4">
    <h1 class="h4 mb-3">Create your account</h1>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label class="form-label">Name</label>
        <input class="form-control mb-3" name="name" maxlength="100" value="<?= e($name) ?>" required>
        <label class="form-label">Email</label>
        <input class="form-control mb-3" type="email" name="email" maxlength="150" value="<?= e($email) ?>" required>
        <label class="form-label">Phone</label>
        <input class="form-control mb-3" name="phone" maxlength="16" value="<?= e($phone) ?>" required>
        <label class="form-label">Password</label>
        <input class="form-control mb-3" type="password" name="password" minlength="8" required>
        <label class="form-label">Confirm Password</label>
        <input class="form-control mb-4" type="password" name="confirm_password" minlength="8" required>
        <button class="btn btn-brand w-100">Register</button>
    </form>
</div>
<?php require 'includes/footer.php'; ?>