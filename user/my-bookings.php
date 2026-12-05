<?php
require '../includes/auth.php';
require_role('user');
require '../config/db.php';

$stmt = $conn->prepare("SELECT b.*, t.title, t.start_date, t.end_date,
        CASE
            WHEN t.start_date > CAST(GETDATE() AS DATE) THEN 'Upcoming'
            WHEN t.end_date < CAST(GETDATE() AS DATE) THEN 'Completed'
            ELSE 'Ongoing'
        END AS trip_status
    FROM Bookings b
    INNER JOIN Trips t ON t.trip_id = b.trip_id
    WHERE b.user_id = ?
    ORDER BY b.booking_id DESC");
$stmt->execute([$_SESSION['user_id']]);

$page_title = 'My Bookings';
$base = '../';
require '../includes/navbar.php';
?>
<h1 class="h3 mb-3">My Bookings</h1>
<?php if (isset($_GET['booked'])): ?>
    <div class="alert alert-success">Your booking is confirmed.</div>
<?php endif; ?>
<div class="table-responsive card">
    <table class="table table-hover mb-0">
        <tr><th>ID</th><th>Trip</th><th>People</th><th>Total (EGP)</th><th>Booked on</th><th>Booking</th><th>Payment</th><th>Start</th><th>End</th><th>Trip status</th></tr>
        <?php foreach ($stmt as $b): ?>
            <tr>
                <td><?= $b['booking_id'] ?></td>
                <td><a href="../trip-details.php?id=<?= $b['trip_id'] ?>"><?= e($b['title']) ?></a></td>
                <td><?= $b['number_of_people'] ?></td>
                <td><?= number_format($b['total_price'], 2) ?></td>
                <td><?= substr($b['created_at'], 0, 10) ?></td>
                <td><?= badge($b['booking_status']) ?></td>
                <td><?= badge($b['payment_status']) ?></td>
                <td><?= $b['start_date'] ?></td>
                <td><?= $b['end_date'] ?></td>
                <td><?= badge($b['trip_status']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require '../includes/footer.php'; ?>