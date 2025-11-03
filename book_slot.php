<?php
include("connect.php");

if (isset($_POST['slot_id']) && isset($_POST['plate_number']) && isset($_POST['contact'])) {
    $slot_id = $_POST['slot_id'];
    $plate   = $_POST['plate_number'];
    $contact = $_POST['contact'];
    $contact_type = "email";
    $parking_type = "Standard";

    $sql = "INSERT INTO bookings (slot_id, plate_number, contact, contact_type, parking_type, status, entry_time)
            VALUES ('$slot_id', '$plate', '$contact', '$contact_type', '$parking_type', 'Booked', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Slot booked successfully!";
    } else {
        echo "❌ SQL Error: " . $conn->error;
    }
} else {
    echo "❌ Missing data.";
}
$conn->close();
?>
