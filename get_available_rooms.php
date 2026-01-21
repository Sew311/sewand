<?php
require_once 'config.php';

header('Content-Type: application/json');

$room_type = intval($_GET['room_type']);
$check_in = $conn->real_escape_string($_GET['check_in']);
$check_out = $conn->real_escape_string($_GET['check_out']);

// Find rooms that are not reserved for the given dates
$sql = "SELECT r.* FROM ROOM r
        WHERE r.Room_Type_ID = $room_type 
        AND r.Room_Status = 'Available'
        AND r.Room_ID NOT IN (
            SELECT Room_ID FROM RESERVATION 
            WHERE (
                (Check_in_Date <= '$check_in' AND Check_out_Date > '$check_in') OR
                (Check_in_Date < '$check_out' AND Check_out_Date >= '$check_out') OR
                (Check_in_Date >= '$check_in' AND Check_out_Date <= '$check_out')
            )
            AND Booking_Status IN ('Confirmed', 'Checked-in', 'Pending')
        )";

$result = $conn->query($sql);
$rooms = [];

while ($row = $result->fetch_assoc()) {
    $rooms[] = $row;
}

echo json_encode($rooms);
?>