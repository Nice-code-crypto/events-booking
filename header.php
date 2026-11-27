<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header class="navbar">
    <a class="brand" href="index.php">EventBooking</a>
    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="events.php">Browse Events</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">My Bookings</a>
            <a href="logout.php">Log Out</a>
            <?php else: ?>
                <a href="login.php">Log In</a>
                <a href="register.php">Register</a>
                <?php endif; ?>

            </nav>
            </header>