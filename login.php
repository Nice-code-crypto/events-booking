<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'db_config.php';

$flash = $_SESSION['flash_message'] ?? '';
unset($_SESSION['flash_message']);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['cancel_booking_id'])) {
    $booking_id = filter_var($_POST['cancel_booking_id'], FILTER_VALIDATE_INT);
    if ($booking_id) {
        $del = $conn->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
        if ($del) {
            $del->bind_param("ii", $booking_id, $_SESSION['user_id']);
            $del->execute();
            $flash = "Booking cancelled.";
        }
    }
}

$stmt = $conn->prepare(
    "SELECT bookings.id AS booking_id, bookings.booked_at, events.title, events.event_date, events.location
     FROM bookings
     JOIN events ON bookings.event_id = events.id
     WHERE bookings.user_id = ?
     ORDER BY bookings.booked_at DESC"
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
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <main class="container">
        <h1>My Bookings</h1>

        <?php if ($flash !== ''): ?>
            <div class="alert"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if ($result->num_rows === 0): ?>
            <p class="alert">You have no bookings yet. <a href="events.php">Browse events</a> to book one.</p>
        <?php else: ?>
            <div class="booking-list">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="booking-item">
                        <div>
                            <strong><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <div class="event-meta">
                                <?= htmlspecialchars($row['location'], ENT_QUOTES, 'UTF-8') ?> &middot;
                                <?= htmlspecialchars($row['event_date'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        </div>
                        <form method="post" action="dashboard.php">
                            <input type="hidden" name="cancel_booking_id" value="<?= (int)$row['booking_id'] ?>">
                            <button type="submit" class="btn">Cancel</button>
                        </form>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>