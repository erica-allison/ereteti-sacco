<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: deliveries.php');
    exit;
}

$delivery_id = filter_input(INPUT_POST, 'delivery_id', FILTER_VALIDATE_INT);
$date = $_POST['date'] ?? '2026-10-12';

if (!$delivery_id) {
    header('Location: deliveries.php?date=' . urlencode($date));
    exit;
}

$stmt = mysqli_prepare($conn,
    "DELETE FROM milk_delivery WHERE delivery_id = ?");

mysqli_stmt_bind_param($stmt, 'i', $delivery_id);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    header('Location: deliveries.php?date=' . urlencode($date) . '&deleted=1');
    exit;
}

echo '<h2>Unable to delete delivery</h2>';
echo '<p>The delivery may not exist or could not be deleted.</p>';
echo '<p><a href="deliveries.php?date=' . htmlspecialchars(urlencode($date)) . '">Return to deliveries</a></p>';
?>