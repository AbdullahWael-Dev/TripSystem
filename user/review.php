<?php
require '../includes/auth.php';
require_role('user');
require '../config/db.php';
$user_id = $_SESSION['user_id'];
$error = '';

$stmt = $conn->prepare("SELECT * FROM Trips
    WHERE end_date < CAST(GETDATE() AS DATE)
      AND trip_id IN (SELECT trip_id FROM Bookings WHERE user_id = ? AND booking_status = 'confirmed')
      AND trip_id NOT IN (SELECT trip_id FROM Reviews WHERE user_id = ?)
    ORDER BY end_date DESC");
$stmt->execute([$user_id, $user_id]);
$trips = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $trip_id = post('trip_id');
    $rating  = positive_int(post('rating'));

    if (in_array($trip_id, array_column($trips, 'trip_id')) && $rating >= 1 && $rating <= 5) {
        $stmt = $conn->prepare("INSERT INTO Reviews (user_id, trip_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $trip_id, $rating, trim(post('comment')) ?: null]);
        redirect('review.php?saved=1');
    }
    $error = 'The review could not be saved.';
}

$page_title = 'Reviews';
$base = '../';
require '../includes/navbar.php';
?>
<h1 class="h3 mb-3">Review your trips</h1>
<?php if (isset($_GET['saved'])): ?>
    <div class="alert alert-success">Your review was saved.</div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>
<?php if (!$trips): ?>
    <div class="alert alert-info">No trips to review.</div>
<?php endif; ?>

<?php foreach ($trips as $trip): ?>
    <form method="post" class="card p-3 mb-3">
        <?= csrf_field() ?>
        <input type="hidden" name="trip_id" value="<?= $trip['trip_id'] ?>">
        <h2 class="h5"><?= e($trip['title']) ?></h2>
        <p class="text-muted">Ended on <?= $trip['end_date'] ?></p>
        <select class="form-select mb-2" name="rating" required>
            <option value="">Choose a rating</option>
            <?php for ($i = 5; $i >= 1; $i--): ?>
                <option value="<?= $i ?>"><?= $i ?> / 5</option>
            <?php endfor; ?>
        </select>
        <textarea class="form-control mb-2" name="comment" maxlength="500" placeholder="Comment (optional)"></textarea>
        <button class="btn btn-brand align-self-start">Submit review</button>
    </form>
<?php endforeach; ?>
<?php require '../includes/footer.php'; ?>