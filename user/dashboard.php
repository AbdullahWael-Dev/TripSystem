<?php
require '../includes/auth.php';
require_role('user');
require '../config/db.php';
$id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT
    (SELECT COUNT(*) FROM Bookings WHERE user_id = ?) AS [Total Bookings],
    (SELECT COUNT(*) FROM Trips WHERE start_date > CAST(GETDATE() AS DATE)
        AND trip_id IN (SELECT trip_id FROM Bookings WHERE user_id = ?)) AS [Upcoming Trips],
    (SELECT COUNT(*) FROM Trips WHERE end_date < CAST(GETDATE() AS DATE)
        AND trip_id IN (SELECT trip_id FROM Bookings WHERE user_id = ?)) AS [Completed Trips],
    (SELECT COUNT(*) FROM Reviews WHERE user_id = ?) AS [Total Reviews]");
$stmt->execute([$id, $id, $id, $id]);
$cards = $stmt->fetch();

$page_title = 'User Dashboard';
$base = '../';
require '../includes/navbar.php';
?>
<h1 class="h3 mb-3">Welcome, <?= e($_SESSION['name']) ?></h1>
<div class="row g-3">
    <?php foreach ($cards as $label => $value): ?>
        <div class="col-6 col-lg-3"><div class="card p-3"><div class="stat"><?= $value ?></div><?= $label ?></div></div>
    <?php endforeach; ?>
</div>
<a class="btn btn-accent mt-4" href="../index.php">Browse trips</a>
<?php require '../includes/footer.php'; ?>