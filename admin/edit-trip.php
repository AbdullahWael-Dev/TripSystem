<?php
require '../includes/auth.php';
require_role('admin');
require '../config/db.php';
require '../includes/trip_form.php';

$trip_id = positive_int(query('id'));
$errors = [];

$stmt = $conn->prepare("SELECT * FROM Trips WHERE trip_id = ?");
$stmt->execute([$trip_id]);
$saved = $stmt->fetch();
if (!$saved) die('Trip not found.');
$trip = array_merge(empty_trip(), $saved);

$stmt = $conn->prepare("SELECT image_url FROM TripImages WHERE trip_id = ?");
$stmt->execute([$trip_id]);
$trip['images'] = implode("\n", $stmt->fetchAll(PDO::FETCH_COLUMN));

$stmt = $conn->prepare("SELECT place_name FROM TripPlaces WHERE trip_id = ?");
$stmt->execute([$trip_id]);
$trip['places'] = implode("\n", $stmt->fetchAll(PDO::FETCH_COLUMN));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $trip = read_trip_form();
    $errors = check_trip($trip, $saved['start_date']);

    $booked = $saved['capacity'] - $saved['available_seats'];
    if ($trip['capacity'] < $booked) {
        $errors[] = 'Capacity cannot be less than the booked seats.';
    }

    if (!$errors) {
        $conn->beginTransaction();

        $stmt = $conn->prepare("UPDATE Trips SET title = ?, description = ?, start_date = ?, end_date = ?,
            meeting_point = ?, price = ?, capacity = ?, available_seats = ?, cover_image = ?
            WHERE trip_id = ?");
        $stmt->execute([$trip['title'], $trip['description'], $trip['start_date'], $trip['end_date'],
            $trip['meeting_point'], $trip['price'], $trip['capacity'], $trip['capacity'] - $booked,
            $trip['cover_image'] ?: null, $trip_id]);

        $stmt = $conn->prepare("DELETE FROM TripImages WHERE trip_id = ?");
        $stmt->execute([$trip_id]);

        $stmt = $conn->prepare("DELETE FROM TripPlaces WHERE trip_id = ?");
        $stmt->execute([$trip_id]);

        save_images_and_places($conn, $trip_id, $trip);

        $conn->commit();
        redirect('manage-trips.php?msg=updated');
    }
}

$page_title = 'Edit Trip';
$base = '../';
require '../includes/navbar.php';
echo '<h1 class="h3 mb-3">Edit Trip</h1>';
show_trip_form($trip, $errors, 'Save Changes');
require '../includes/footer.php';