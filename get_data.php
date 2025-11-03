<?php
include("connect.php");
header('Content-Type: application/json');

$sql = "SELECT *, 
        TIMESTAMPDIFF(HOUR, entry_time, 
        IFNULL(exit_time, NOW())) AS duration 
        FROM bookings ORDER BY id DESC";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    // Calculate fee
    $hours = (int)$row['duration'];
    $fee = 0;
    if ($hours > 2 && $hours <= 6) $fee = ($hours - 2);
    if ($hours > 6) $fee = 23;
    $row['fee'] = $fee;
    $data[] = $row;
}
echo json_encode($data);
$conn->close();
?>
