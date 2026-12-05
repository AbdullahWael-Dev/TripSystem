<?php
require '../includes/auth.php';
require_role('admin');
require '../config/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $trip_id = positive_int(post('delete_id'));

    $stmt = $conn->prepare("SELECT
        (SELECT COUNT(*) FROM Bookings WHERE trip_id = ?) +
        (SELECT COUNT(*) FROM Reviews WHERE trip_id = ?)");
    $stmt->execute([$trip_id, $trip_id]);

    if ($stmt->fetchColumn() > 0) {
        $error = 'This trip has bookings or reviews, so it cannot be deleted.';
    } else {
        $stmt = $conn->prepare("DELETE FROM Trips WHERE trip_id = ?");
        $stmt->execute([$trip_id]);
        redirect('manage-trips.php?msg=deleted');
    }
}

$trips = $conn->query("SELECT * FROM Trips ORDER BY start_date DESC");

$page_title = 'Manage Trips';
$base = '../';
require '../includes/navbar.php';
?>
<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Manage Trips</h1>
    <a class="btn btn-accent align-self-center" href="add-trip.php">Add Trip</a>
</div>
<?php if (query('msg')): ?>
    <div class="alert alert-success">Trip <?= e(query('msg')) ?>.</div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>
<div class="table-responsive card">
    <table class="table table-hover align-middle mb-0">
        <tr><th>ID</th><th>Title</th><th>Start</th><th>End</th><th>Price</th><th>Seats left</th><th>Actions</th></tr>
        <?php foreach ($trips as $t): ?>
            <tr>
                <td><?= $t['trip_id'] ?></td>
                <td><?= e($t['title']) ?></td>
                <td><?= $t['start_date'] ?></td>
                <td><?= $t['end_date'] ?></td>
                <td><?= number_format($t['price'], 2) ?></td>
                <td><?= $t['available_seats'] ?> / <?= $t['capacity'] ?></td>
                <td class="d-flex gap-1">
                    <a class="btn btn-sm btn-outline-secondary" href="../trip-details.php?id=<?= $t['trip_id'] ?>">View</a>
                    <a class="btn btn-sm btn-outline-primary" href="edit-trip.php?id=<?= $t['trip_id'] ?>">Edit</a>
                    <form method="post" onsubmit="return confirm('Delete this trip?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="delete_id" value="<?= $t['trip_id'] ?>">
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require '../includes/footer.php'; ?>