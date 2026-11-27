<?php
session_start();
include 'db_config.php';

$sql = "SELECT id, title, description, price, image_path, date,venue FROM events ORDER BY date ASC";
$result = $conn->query($sql);
if (!$result) {
    die("Unable to load events: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Events</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <main class="container">
        <div class="hero">
            <h1>Upcoming Events</h1>
            <p>Select an event to reserve your booking.</p>
        </div>

        <div class="event-grid">
            <?php while ($row = $result->fetch_assoc()): ?>
                <?php
                $img = !empty($row['image_path']) ? $row['image_path'] : 'assets/images/default-event.jpg';
                ?>
                <article class="event-card">
                    <img
                        src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?>"
                        onerror="this.onerror=null;this.src='assets/images/default-event.jpg';"
                    >
                    <div class="event-card-body">
                        <h2><?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p><?= htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="event-meta">
                            <?= htmlspecialchars($row['location'], ENT_QUOTES, 'UTF-8') ?> &middot;
                            <?= htmlspecialchars($row['event_date'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <div class="event-price">$<?= htmlspecialchars(number_format((float)$row['price'], 2), ENT_QUOTES, 'UTF-8') ?></div>
                        <a class="btn" href="book_event.php?id=<?= (int)$row['id'] ?>">Book Now</a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    </main>
</body>
</html>