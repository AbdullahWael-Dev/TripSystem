<?php
require '../includes/auth.php';
require_role('admin');
require '../config/db.php';

$page_title = 'All Reviews';
$base = '../';
require '../includes/navbar.php';

$averages = $conn->query("SELECT t.title, AVG(r.rating * 1.0) AS avg_rating, COUNT(*) AS total
    FROM Reviews r
    INNER JOIN Trips t ON t.trip_id = r.trip_id
    GROUP BY t.trip_id, t.title
    ORDER BY avg_rating DESC");
?>
<h1 class="h3 mb-3">All Reviews</h1>
<div class="d-flex flex-wrap gap-2 mb-3">
    <?php foreach ($averages as $a): ?>
        <span class="badge text-bg-light border p-2"><?= e($a['title']) ?>: <?= number_format($a['avg_rating'], 1) ?> / 5 (<?= $a['total'] ?>)</span>
    <?php endforeach; ?>
</div>
<?php
$reviews = $conn->query("SELECT r.*, u.name, t.title
    FROM Reviews r
    INNER JOIN Users u ON u.user_id = r.user_id
    INNER JOIN Trips t ON t.trip_id = r.trip_id
    ORDER BY r.created_at DESC");
?>
<div class="table-responsive card">
    <table class="table table-hover mb-0">
        <tr><th>ID</th><th>User</th><th>Trip</th><th>Rating</th><th>Comment</th><th>Date</th></tr>
        <?php foreach ($reviews as $r): ?>
            <tr>
                <td><?= $r['review_id'] ?></td>
                <td><?= e($r['name']) ?></td>
                <td><?= e($r['title']) ?></td>
                <td><?= $r['rating'] ?> / 5</td>
                <td class="wrap"><?= e($r['comment']) ?></td>
                <td><?= substr($r['created_at'], 0, 10) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require '../includes/footer.php'; ?>