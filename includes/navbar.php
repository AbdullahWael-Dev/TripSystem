<?php
// Top of every page. Set $page_title and $base ('' or '../') before including it.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> | Trips</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-dark brand-bg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $base ?>index.php">
            <i class="fa-solid fa-plane-departure me-2"></i>Trips
        </a>
        <div class="d-flex align-items-center gap-2">
            <?php if (is_logged_in()): ?>
                <a class="btn btn-sm btn-outline-light" href="<?= $base . dashboard_path() ?>">Dashboard</a>
                <form method="post" action="<?= $base ?>logout.php">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-accent">Logout</button>
                </form>
            <?php else: ?>
                <a class="btn btn-sm btn-outline-light" href="<?= $base ?>login.php">Login</a>
                <a class="btn btn-sm btn-accent" href="<?= $base ?>register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container py-4 flex-grow-1">
<?php if ($base === '../'): // dashboard pages get a sidebar ?>
    <?php
    $links = $_SESSION['role'] === 'admin'
        ? ['dashboard.php' => 'Dashboard', 'manage-trips.php' => 'Manage Trips', 'add-trip.php' => 'Add Trip',
           'all-bookings.php' => 'All Bookings', 'all-reviews.php' => 'All Reviews']
        : ['dashboard.php' => 'Dashboard', 'my-bookings.php' => 'My Bookings', 'review.php' => 'Reviews'];
    ?>
    <div class="row g-4">
        <aside class="col-md-3 col-lg-2">
            <div class="card p-2">
                <nav class="nav nav-pills flex-md-column">
                    <?php foreach ($links as $file => $label): ?>
                        <a class="nav-link <?= basename($_SERVER['SCRIPT_NAME']) === $file ? 'active' : '' ?>" href="<?= $file ?>"><?= $label ?></a>
                    <?php endforeach; ?>
                </nav>
            </div>
        </aside>
        <section class="col-md-9 col-lg-10">
<?php endif; ?>
