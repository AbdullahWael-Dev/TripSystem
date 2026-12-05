<?php
require '../includes/auth.php';
require_role('admin');
require '../config/db.php';

$search = query('search');
$from = query('from');
$to   = query('to');

$stmt = $conn->prepare("SELECT b.*, u.name, u.email, t.title
    FROM Bookings b
    INNER JOIN Users u ON u.user_id = b.user_id
    INNER JOIN Trips t ON t.trip_id = b.trip_id
    WHERE (u.name LIKE ? OR u.email LIKE ? OR t.title LIKE ?)
      AND CAST(b.created_at AS DATE) BETWEEN ? AND ?
    ORDER BY b.booking_id DESC");
$like = "%$search%";
$stmt->execute([$like, $like, $like, $from ?: '1900-01-01', $to ?: '9999-12-31']);

$page_title = 'All Bookings';
$base = '../';
require '../includes/navbar.php';
?>
<h1 class="h3 mb-3">All Bookings</h1>
<form class="row g-2 mb-3">
    <div class="col-md-5"><input class="form-control" name="search" placeholder="User, email or trip" value="<?= e($search) ?>"></div>
    <div class="col-md-3"><input class="form-control" type="date" name="from" value="<?= e($from) ?>"></div>
    <div class="col-md-3"><input class="form-control" type="date" name="to" value="<?= e($to) ?>"></div>
    <div class="col-md-1"><button class="btn btn-brand w-100">Filter</button></div>
</form>
<div class="table-responsive card">
    <table class="table table-hover mb-0">
        <tr><th>ID</th><th>User</th><th>Email</th><th>Trip</th><th>People</th><th>Total</th><th>Date</th><th>Booking</th><th>Payment</th></tr>
        <?php foreach ($stmt as $b): ?>
            <tr>
                <td><?= $b['booking_id'] ?></td>
                <td><?= e($b['name']) ?></td>
                <td><?= e($b['email']) ?></td>
                <td><?= e($b['title']) ?></td>
                <td><?= $b['number_of_people'] ?></td>
                <td><?= number_format($b['total_price'], 2) ?></td>
                <td><?= substr($b['created_at'], 0, 10) ?></td>
                <td><?= badge($b['booking_status']) ?></td>
                <td><?= badge($b['payment_status']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require '../includes/footer.php'; ?>