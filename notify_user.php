<?php
include("connect.php");

$subject = "DIPMAS Smart Parking - Booking Reminder";
$result = $conn->query("SELECT * FROM bookings WHERE status='Parked'");

while ($row = $result->fetch_assoc()) {
    $to = $row['contact_type'] == 'email' ? $row['contact'] : null;
    if ($to) {
        $message = "Hello! Your booking for slot {$row['slot_id']} is still active.";
        $headers = "From: no-reply@dipmas.local";
        mail($to, $subject, $message, $headers);
    }
}
$conn->close();
?>
