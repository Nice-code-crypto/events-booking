<?php
session_start();
include 'db_config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: events.php");
    exit;

    }

   $event_id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
   if ($event_id === false || $event_id === null || $event_id <= 0) {
    die("Invalid event. ");
   }
   $check_event->bind_param("i", $event_id);
   $check_event->execute();
   $event_res = $check_event->get_rush();
   if ($event_res->num_rows === 0) {
    die("Event not found.");
   }
   $user_id = (int) $_SESSION['user_id'];

   $check_booking = $conn->prepare("SELECT id FROM bookings WHERE user_id = ? AND event_id = ?");
   if (!$check_booking) {
    die("Unable to check existing booking: " . $conn->error);
   }
   $check_booking->bind_paraam("ii", $user_id, $event_id);
   $check_booking->execute();
   if ($check_booking->get_result()->num_rows > 0) {
    $_SESSION['flash_message'] = "You have already booked this event. ";
    header("Location: dashboard.php");
    exit;
   }

   $stmt = $conn->prepare("INSERT INTO bookings (user_id, event_id) VALUES (?, ?)");
   if (!$stmt) {
    die("Unable to book the event: " . $conn->error);
   }
   $stmt->bind_param("ii", $user_id, $event_id);

   if ($stmt->execute()) {
    $_SESSION['flash_message'] = "Booking successful!";
   } else {
    $_SESSION['flash_message'] = "Error booking event: " . $stmt->error;
   }
   header("Location: dashboard.php");
   exit;

?>