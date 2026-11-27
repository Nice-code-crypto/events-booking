
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'db_config.php';

$stmt = $conn->prepare(
    "SELECT events.title
    FROM bookings
    JOIN events ON bookings.event_id = events.id
    WHERE bookings.user_id = ?"
);
if (!$stmt) {
    die("Unable to load your bookings: " . $conn->error);
}

$stmt->bind_param("i", $_SESSION['user_id']);
if (!$stmt->execute()) {
    die("Unable to load your bookings: " . $stmt->error);
}

$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
</head>
<body>
    <h1>My Bookings</h1>
    <?php if ($result->num_rows === 0): ?>
        <p>You have no bookings yet.</p>
    <?php else: ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <p><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endwhile; ?>
    <?php endif; ?>
</body>
</html>