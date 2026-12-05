<?php
require 'includes/auth.php';
require 'config/db.php';
$search = query('search');

$stmt = $conn->prepare("SELECT t.*,
        (SELECT AVG(rating * 1.0) FROM Reviews r WHERE r.trip_id = t.trip_id) AS avg_rating
    FROM Trips t
    WHERE t.start_date > CAST(GETDATE() AS DATE) AND t.available_seats > 0 AND t.title LIKE ?
    ORDER BY t.start_date");
$stmt->execute(["%$search%"]);
$trips = $stmt->fetchAll();

$page_title = 'Home';
$base = '';
require 'includes/navbar.php';
?>
<div class="hero text-white text-center p-5 mb-4">
    <h1 class="display-5 fw-bold">Discover your next adventure</h1>
    <p class="lead">Browse trips across Egypt and book your seat in minutes.</p>
    <form class="row g-2 justify-content-center">
        <div class="col-8 col-md-5">
            <input class="form-control" name="search" placeholder="Search by title" value="<?= e($search) ?>">
        </div>
        <div class="col-auto"><button class="btn btn-accent">Search</button></div>
    </form>
</div>

<h2 class="h4 mb-3">Available trips</h2>
<?php if (!$trips): ?>
    <div class="alert alert-info">No trips found.</div>
<?php endif; ?>
<div class="row g-4">
    <?php foreach ($trips as $trip): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <?= trip_image($trip['cover_image'], $base, 'trip-img') ?>
                <div class="card-body d-flex flex-column">
                    <h3 class="h5"><?= e($trip['title']) ?></h3>
                    <p class="mb-1"><i class="fa-regular fa-calendar me-1"></i><?= $trip['start_date'] ?> to <?= $trip['end_date'] ?></p>
                    <p class="mb-1"><i class="fa-solid fa-chair me-1"></i><?= $trip['available_seats'] ?> seats left</p>
                    <p class="mb-3"><i class="fa-solid fa-star text-warning me-1"></i><?= $trip['avg_rating'] ? number_format($trip['avg_rating'], 1) : 'No reviews yet' ?></p>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <strong><?= number_format($trip['price'], 2) ?> EGP</strong>
                        <a class="btn btn-brand btn-sm" href="trip-details.php?id=<?= $trip['trip_id'] ?>">View Details</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require 'includes/footer.php'; ?>