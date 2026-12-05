<?php
require '../includes/auth.php';
require_role('admin');
require '../config/db.php';
require '../includes/trip_form.php';

$trip = empty_trip();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $trip = read_trip_form();
    $errors = check_trip($trip);

    if (!$errors) {
        $conn->beginTransaction();

        $stmt = $conn->prepare("INSERT INTO Trips
            (title, description, start_date, end_date, meeting_point, price, capacity, available_seats, cover_image)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$trip['title'], $trip['description'], $trip['start_date'], $trip['end_date'],
            $trip['meeting_point'], $trip['price'], $trip['capacity'], $trip['capacity'],
            $trip['cover_image'] ?: null]);

        save_images_and_places($conn, $conn->lastInsertId(), $trip);

        $conn->commit();
        redirect('manage-trips.php?msg=added');
    }
}

$page_title = 'Add Trip';
$base = '../';
require '../includes/navbar.php';
echo '<h1 class="h3 mb-3">Add Trip</h1>';
show_trip_form($trip, $errors, 'Add Trip');
require '../includes/footer.php';