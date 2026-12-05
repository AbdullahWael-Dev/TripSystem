<?php
function empty_trip()
{
    return array_fill_keys(['title', 'description', 'start_date', 'end_date', 'meeting_point',
                            'price', 'capacity', 'cover_image', 'images', 'places'], '');
}

function read_trip_form()
{
    $trip = empty_trip();
    foreach ($trip as $field => $value) {
        $trip[$field] = trim(post($field));
    }
    return $trip;
}

function lines($text)
{
    return array_filter(array_map('trim', explode("\n", $text)), 'strlen');
}

function check_trip($trip, $old_start = null)
{
    $errors = [];
    if (!$trip['title'] || !$trip['meeting_point'] || !$trip['start_date'] || !$trip['end_date']) {
        $errors[] = 'Please fill all required fields.';
    }
    if ($trip['end_date'] <= $trip['start_date']) {
        $errors[] = 'End date must be after start date.';
    }
    if ($trip['start_date'] !== $old_start && $trip['start_date'] < date('Y-m-d')) {
        $errors[] = 'Start date must not be in the past.';
    }
    if (!is_numeric($trip['price']) || $trip['price'] < 0) {
        $errors[] = 'Price must be zero or more.';
    }
    if (!positive_int($trip['capacity'])) {
        $errors[] = 'Capacity must be a positive number.';
    }
    return $errors;
}

function save_images_and_places($conn, $trip_id, $trip)
{
    $stmt = $conn->prepare("INSERT INTO TripImages (trip_id, image_url) VALUES (?, ?)");
    foreach (lines($trip['images']) as $url) {
        $stmt->execute([$trip_id, $url]);
    }

    $stmt = $conn->prepare("INSERT INTO TripPlaces (trip_id, place_name) VALUES (?, ?)");
    foreach (lines($trip['places']) as $place) {
        $stmt->execute([$trip_id, $place]);
    }
}

function show_trip_form($trip, $errors, $button)
{
    foreach ($errors as $error) {
        echo '<div class="alert alert-danger">' . e($error) . '</div>';
    }
    ?>
    <form method="post" class="card p-4">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-12"><label class="form-label">Title</label>
                <input class="form-control" name="title" maxlength="150" value="<?= e($trip['title']) ?>" required></div>
            <div class="col-12"><label class="form-label">Description</label>
                <textarea class="form-control" name="description"><?= e($trip['description']) ?></textarea></div>
            <div class="col-md-6"><label class="form-label">Start Date</label>
                <input class="form-control" type="date" name="start_date" value="<?= e($trip['start_date']) ?>" required></div>
            <div class="col-md-6"><label class="form-label">End Date</label>
                <input class="form-control" type="date" name="end_date" value="<?= e($trip['end_date']) ?>" required></div>
            <div class="col-12"><label class="form-label">Meeting Point</label>
                <input class="form-control" name="meeting_point" maxlength="200" value="<?= e($trip['meeting_point']) ?>" required></div>
            <div class="col-md-6"><label class="form-label">Price (EGP)</label>
                <input class="form-control" type="number" step="0.01" min="0" name="price" value="<?= e($trip['price']) ?>" required></div>
            <div class="col-md-6"><label class="form-label">Capacity</label>
                <input class="form-control" type="number" min="1" name="capacity" value="<?= e($trip['capacity']) ?>" required></div>
            <div class="col-12"><label class="form-label">Cover Image URL</label>
                <input class="form-control" name="cover_image" maxlength="500" value="<?= e($trip['cover_image']) ?>"></div>
            <div class="col-md-6"><label class="form-label">Images (one per line)</label>
                <textarea class="form-control" name="images"><?= e($trip['images']) ?></textarea></div>
            <div class="col-md-6"><label class="form-label">Places (one per line)</label>
                <textarea class="form-control" name="places"><?= e($trip['places']) ?></textarea></div>
            <div class="col-12"><button class="btn btn-brand"><?= e($button) ?></button></div>
        </div>
    </form>
    <?php
}