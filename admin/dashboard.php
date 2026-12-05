<?php
require '../includes/auth.php';
require_role('admin');
require '../config/db.php';

$cards = $conn->query("SELECT
    (SELECT COUNT(*) FROM Users) AS [Total Users],
    (SELECT COUNT(*) FROM Trips) AS [Total Trips],
    (SELECT COUNT(*) FROM Bookings) AS [Total Bookings],
    (SELECT COUNT(*) FROM Reviews) AS [Total Reviews],
    (SELECT ISNULL(SUM(total_price), 0) FROM Bookings WHERE booking_status = 'confirmed') AS [Booking Revenue (EGP)],
    (SELECT CONCAT(MIN(price), ' - ', MAX(price)) FROM Trips) AS [Trip prices (EGP)]")->fetch();

$by_trip = $conn->query("SELECT t.title, COUNT(*) AS bookings,
        SUM(b.number_of_people) AS people, SUM(b.total_price) AS revenue
    FROM Trips t
    INNER JOIN Bookings b ON b.trip_id = t.trip_id
    GROUP BY t.trip_id, t.title
    ORDER BY revenue DESC");

$page_title = 'Admin Dashboard';
$base = '../';
require '../includes/navbar.php';
?>
<h1 class="h3 mb-3">Admin Dashboard</h1>
<div class="row g-3 mb-4">
    <?php foreach ($cards as $label => $value): ?>
        <div class="col-sm-6 col-lg-4"><div class="card p-3 h-100"><div class="stat"><?= $value ?></div><?= $label ?></div></div>
    <?php endforeach; ?>
</div>
<h2 class="h5">Bookings by trip</h2>
<div class="table-responsive card">
    <table class="table mb-0">
        <tr><th>Trip</th><th>Bookings</th><th>People</th><th>Revenue (EGP)</th></tr>
        <?php foreach ($by_trip as $row): ?>
            <tr><td><?= e($row['title']) ?></td><td><?= $row['bookings'] ?></td><td><?= $row['people'] ?></td><td><?= number_format($row['revenue'], 2) ?></td></tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require '../includes/footer.php'; ?>