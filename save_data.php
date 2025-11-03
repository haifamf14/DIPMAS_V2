<?php
include("connect.php");

if (isset($_POST['slot_id']) && isset($_POST['slot_number']) && isset($_POST['status'])) {
    $slot_id = $_POST['slot_id'];
    $status  = $_POST['status'];

    if ($status == 'Parked') {
        $sql = "UPDATE bookings 
                SET status='Parked', entry_time=NOW() 
                WHERE slot_id='$slot_id' AND status='Booked'";
    } elseif ($status == 'Completed') {
        $sql = "UPDATE bookings 
                SET status='Completed', exit_time=NOW() 
                WHERE slot_id='$slot_id' AND status='Parked'";
    } else {
        echo "❌ Invalid status.";
        exit;
    }

    if (mysqli_query($conn, $sql)) echo "✅ Data updated for Slot $slot_id ($status)";
    else echo "❌ Error: " . mysqli_error($conn);
} else {
    echo "❌ Missing required fields!";
}
?>
