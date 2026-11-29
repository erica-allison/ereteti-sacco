<?php
require_once 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delivery_id = filter_input(INPUT_POST, 'delivery_id', FILTER_VALIDATE_INT);
    $litres = $_POST['litres'] ?? '';
    $accepted = isset($_POST['accepted']) ? 1 : 0;
    if (!$delivery_id || !is_numeric($litres) || $litres <= 0 || $litres > 60) {
        echo '<h2>Invalid delivery information</h2>';
        echo '<p>Enter a valid delivery ID and litres between 0 and 60.</p>';
        echo '<p><a href="deliveries.php">Return to deliveries</a></p>';
        exit;
    }
    $litres = (float) $litres;
    $stmt = mysqli_prepare($conn,
        "UPDATE milk_delivery
         SET litres = ?, accepted = ?
         WHERE delivery_id = ?");
    mysqli_stmt_bind_param($stmt, 'dii', $litres, $accepted, $delivery_id);
    if (mysqli_stmt_execute($stmt)) {
        $lookup = mysqli_prepare($conn,
            "SELECT delivery_date FROM milk_delivery WHERE delivery_id = ?");
        mysqli_stmt_bind_param($lookup, 'i', $delivery_id);
        mysqli_stmt_execute($lookup);
        $result = mysqli_stmt_get_result($lookup);
        $delivery = mysqli_fetch_assoc($result);
        if ($delivery) {
            header('Location: deliveries.php?date=' .
                urlencode($delivery['delivery_date']) . '&updated=1');
            exit;
        }
    }
    echo '<h2>Unable to update delivery</h2>';
    echo '<p><a href="deliveries.php">Return to deliveries</a></p>';
    exit;
}
$delivery_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$delivery_id) {
    header('Location: deliveries.php');
    exit;
}
$stmt = mysqli_prepare($conn,
    "SELECT d.delivery_id, d.delivery_date, d.session, d.litres,
            d.accepted, f.member_no, f.first_name, f.last_name
     FROM milk_delivery d
     JOIN farmer f ON f.farmer_id = d.farmer_id
     WHERE d.delivery_id = ?");

mysqli_stmt_bind_param($stmt, 'i', $delivery_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$delivery = mysqli_fetch_assoc($result);
if (!$delivery) {
    echo '<h2>Delivery not found</h2>';
    echo '<p><a href="deliveries.php">Return to deliveries</a></p>';
    exit;
}
$page_title = 'Edit Delivery';
include 'includes/header.php';
?>
<main>
<h2>Edit Delivery</h2>
<p>
    Farmer:
    <?php echo htmlspecialchars($delivery['first_name'] . ' ' . $delivery['last_name']); ?>
</p>
<p>
    Member number:
    <?php echo htmlspecialchars($delivery['member_no']); ?>
</p>
<p>
    Date:
    <?php echo htmlspecialchars($delivery['delivery_date']); ?>
</p>

<p>
    Session:
    <?php echo htmlspecialchars(ucfirst(strtolower($delivery['session']))); ?>
</p>

<form action="edit-delivery.php" method="post">

    <input type="hidden" name="delivery_id"
           value="<?php echo htmlspecialchars($delivery['delivery_id']); ?>">

    <label for="litres">Litres</label>
    <input type="number" id="litres" name="litres"
           step="0.01" min="0.01" max="60"
           value="<?php echo htmlspecialchars($delivery['litres']); ?>"
           required>

    <label for="accepted">
        <input type="checkbox" id="accepted" name="accepted"
               value="1"
               <?php echo $delivery['accepted'] == 1 ? 'checked' : ''; ?>>
        Accepted
    </label>

    <button type="submit">Save Changes</button>

</form>

<p>
    <a href="deliveries.php?date=<?php echo urlencode($delivery['delivery_date']); ?>">
        Cancel
    </a>
</p>

</main>

<?php include 'includes/footer.php'; ?>