<?php
require 'includes/auth.php';
if (is_logged_in()) redirect(dashboard_path());
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    require 'config/db.php';
    $email = trim(post('email'));

    $stmt = $conn->prepare("SELECT * FROM Users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify(post('password'), $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['role']    = $user['role'];
        redirect(dashboard_path());
    }
    $error = 'Wrong email or password.';
}

$page_title = 'Login';
$base = '';
require 'includes/navbar.php';
?>
<div class="card auth-card p-4">
    <h1 class="h4 mb-3">Welcome back</h1>
    <?php if (isset($_GET['registered'])): ?>
        <div class="alert alert-success">Account created. You can log in now.</div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label class="form-label">Email</label>
        <input class="form-control mb-3" type="email" name="email" value="<?= e($email) ?>" required>
        <label class="form-label">Password</label>
        <input class="form-control mb-4" type="password" name="password" required>
        <button class="btn btn-brand w-100">Login</button>
    </form>
</div>
<?php require 'includes/footer.php'; ?>