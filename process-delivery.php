<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: deliveries.php');
    exit;
}

$member_no = strtoupper(trim($_POST['member_no'] ?? ''));
$delivery_date = trim($_POST['delivery_date'] ?? '');
$session = $_POST['session'] ?? '';
$litres = $_POST['litres'] ?? '';

$errors = [];

if (!preg_match('/^ER-[0-9]{4}$/', $member_no)) {
    $errors[] = 'Enter a valid member number, for example ER-0001.';
}

$date_object = DateTime::createFromFormat('!Y-m-d', $delivery_date);

if (!$date_object || $date_object->format('Y-m-d') !== $delivery_date) {
    $errors[] = 'Enter a valid delivery date.';
}

if (!in_array($session, ['MORNING', 'EVENING'], true)) {
    $errors[] = 'Choose a valid delivery session.';
}

if (!is_numeric($litres) || $litres <= 0 || $litres > 60) {
    $errors[] = 'Litres must be more than 0 and not exceed 60.';
}

if (!empty($errors)) {
    echo '<h2>Delivery could not be recorded</h2>';

    foreach ($errors as $error) {
        echo '<p>' . htmlspecialchars($error) . '</p>';
    }

    echo '<p><a href="deliveries.php">Return to deliveries</a></p>';
    exit;
}

$stmt = mysqli_prepare($conn,
    "SELECT farmer_id FROM farmer WHERE member_no = ?");

mysqli_stmt_bind_param($stmt, 's', $member_no);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$farmer = mysqli_fetch_assoc($result);

if (!$farmer) {
    echo '<h2>Delivery could not be recorded</h2>';
    echo '<p>' . htmlspecialchars('The member number was not found.') . '</p>';
    echo '<p><a href="deliveries.php">Return to deliveries</a></p>';
    exit;
}

$farmer_id = $farmer['farmer_id'];
$litres = (float) $litres;

$stmt = mysqli_prepare($conn,
    "INSERT INTO milk_delivery
    (farmer_id, delivery_date, session, litres)
    VALUES (?, ?, ?, ?)");

mysqli_stmt_bind_param(
    $stmt,
    'issd',
    $farmer_id,
    $delivery_date,
    $session,
    $litres
);

if (mysqli_stmt_execute($stmt)) {
    header('Location: deliveries.php?date=' . urlencode($delivery_date) . '&saved=1');
    exit;
}

if (mysqli_errno($conn) === 1062) {
    echo '<h2>Duplicate delivery</h2>';
    echo '<p>This farmer already has a delivery recorded for this date and session.</p>';
} else {
    echo '<h2>Delivery could not be recorded</h2>';
    echo '<p>An error occurred while saving the delivery.</p>';
}

echo '<p><a href="deliveries.php?date=' . htmlspecialchars(urlencode($delivery_date)) . '">Return to deliveries</a></p>';
?>