<?php
require 'includes/auth.php';
require 'config/db.php';
$trip_id = positive_int(query('id'));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_SESSION['role'] ?? '') !== 'user') redirect('login.php');
    check_csrf();
    $people = positive_int(post('number_of_people'));

    $conn->beginTransaction();
    $stmt = $conn->prepare("UPDATE Trips SET available_seats = available_seats - ?
        WHERE trip_id = ? AND available_seats >= ? AND start_date > CAST(GETDATE() AS DATE)");
    $stmt->execute([$people, $trip_id, $people]);

    if ($people && $stmt->rowCount()) {
        $stmt = $conn->prepare("INSERT INTO Bookings (user_id, trip_id, number_of_people, total_price)
            SELECT ?, trip_id, ?, price * ? FROM Trips WHERE trip_id = ?");
        $stmt->execute([$_SESSION['user_id'], $people, $people, $trip_id]);
        $conn->commit();
        redirect('user/my-bookings.php?booked=1');
    }
    $conn->rollBack();
    $error = 'Booking failed.';
}

function get_all($sql)
{
    global $conn, $trip_id;
    $stmt = $conn->prepare($sql);
    $stmt->execute([$trip_id]);
    return $stmt->fetchAll();
}

$trip = get_all("SELECT * FROM Trips WHERE trip_id = ?")[0] ?? die('Trip not found.');
$images = get_all("SELECT image_url FROM TripImages WHERE trip_id = ?");
$places = get_all("SELECT place_name FROM TripPlaces WHERE trip_id = ?");
$rating = get_all("SELECT AVG(rating * 1.0) AS avg_rating, COUNT(*) AS total FROM Reviews WHERE trip_id = ?")[0];

$page_title = $trip['title'];
$base = '';
require 'includes/navbar.php';
?>
<?= trip_image($trip['cover_image'], $base, 'cover-img mb-4') ?>
<div class="row g-4">
    <div class="col-lg-8">
        <h1><?= e($trip['title']) ?></h1>
        <p><i class="fa-solid fa-star text-warning me-1"></i>
            <?= $rating['total'] ? number_format($rating['avg_rating'], 1) . ' / 5 (' . $rating['total'] . ' reviews)' : 'No reviews yet' ?></p>
        <p><?= nl2br(e($trip['description'])) ?></p>

        <h2 class="h5 mt-4">Places included</h2>
        <ul>
            <?php foreach ($places as $place): ?>
                <li><?= e($place['place_name']) ?></li>
            <?php endforeach; ?>
        </ul>

        <h2 class="h5 mt-4">Gallery</h2>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($images as $image): ?>
                <?= trip_image($image['image_url'], $base, 'thumb') ?>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4">
            <div class="stat"><?= number_format($trip['price'], 2) ?> <small class="fs-6">EGP / person</small></div>
            <p class="mb-1"><strong>Start:</strong> <?= $trip['start_date'] ?></p>
            <p class="mb-1"><strong>End:</strong> <?= $trip['end_date'] ?></p>
            <p class="mb-1"><strong>Meeting point:</strong> <?= e($trip['meeting_point']) ?></p>
            <p><strong>Available seats:</strong> <?= $trip['available_seats'] ?></p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <?php if ($trip['start_date'] <= date('Y-m-d') || $trip['available_seats'] < 1): ?>
                <div class="alert alert-secondary">Booking is closed.</div>
            <?php elseif (!is_logged_in()): ?>
                <a class="btn btn-accent" href="login.php">Login to book</a>
            <?php elseif ($_SESSION['role'] === 'user'): ?>
                <form method="post">
                    <?= csrf_field() ?>
                    <label class="form-label">Number of people</label>
                    <input class="form-control mb-3" type="number" name="number_of_people" min="1" max="<?= $trip['available_seats'] ?>" value="1" required>
                    <button class="btn btn-accent w-100">Book Trip</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require 'includes/footer.php'; ?>