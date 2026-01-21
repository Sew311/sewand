<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $guest_id = intval($_POST['guest_id']);
    $room_id = intval($_POST['room_id']);
    $employee_id = isset($_POST['employee_id']) ? intval($_POST['employee_id']) : null;
    $check_in = $conn->real_escape_string($_POST['check_in']);
    $check_out = $conn->real_escape_string($_POST['check_out']);
    $num_guests = intval($_POST['num_guests']);
    $status = $conn->real_escape_string($_POST['status']);
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Create reservation
        $sql = "INSERT INTO RESERVATION (Guest_ID, Room_ID, Employee_ID, Check_in_Date, 
                Check_out_Date, Number_of_Guests, Booking_Status) 
                VALUES ($guest_id, $room_id, " . ($employee_id ?: 'NULL') . ", 
                '$check_in', '$check_out', $num_guests, '$status')";
        
        if (!$conn->query($sql)) {
            throw new Exception("Error creating reservation: " . $conn->error);
        }
        
        $reservation_id = $conn->insert_id;
        
        // Update room status
        if ($status == 'Confirmed') {
            $conn->query("UPDATE ROOM SET Room_Status = 'Reserved' WHERE Room_ID = $room_id");
        }
        
        // Add services if any
        if (isset($_POST['services']) && is_array($_POST['services'])) {
            foreach ($_POST['services'] as $service_id) {
                $service_id = intval($service_id);
                $sql = "INSERT INTO SERVICE_BOOKING (Reservation_ID, Service_ID, Date, Quantity) 
                        VALUES ($reservation_id, $service_id, '$check_in', 1)";
                $conn->query($sql);
            }
        }
        
        $conn->commit();
        $_SESSION['message'] = "Reservation created successfully! Reservation ID: #$reservation_id";
        
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = $e->getMessage();
    }
    
    header('Location: reservations.php');
    exit();
}

// GET actions for check-in, check-out, cancel
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Get current reservation details
    $reservation = $conn->query("SELECT * FROM RESERVATION WHERE Reservation_ID = $id")->fetch_assoc();
    
    if (!$reservation) {
        $_SESSION['error'] = "Reservation not found!";
        header('Location: reservations.php');
        exit();
    }
    
    $conn->begin_transaction();
    
    try {
        switch ($_GET['action']) {
            case 'check_in':
                // Update reservation status
                $conn->query("UPDATE RESERVATION SET Booking_Status = 'Checked-in' WHERE Reservation_ID = $id");
                
                // Update room status
                $conn->query("UPDATE ROOM SET Room_Status = 'Occupied' WHERE Room_ID = {$reservation['Room_ID']}");
                
                $_SESSION['message'] = "Guest checked in successfully!";
                break;
                
            case 'check_out':
                // Update reservation status
                $conn->query("UPDATE RESERVATION SET Booking_Status = 'Checked-out' WHERE Reservation_ID = $id");
                
                // Update room status to available
                $conn->query("UPDATE ROOM SET Room_Status = 'Available' WHERE Room_ID = {$reservation['Room_ID']}");
                
                // Generate invoice (you can implement this separately)
                // create_invoice($id);
                
                $_SESSION['message'] = "Guest checked out successfully!";
                break;
                
            case 'cancel':
                // Update reservation status
                $conn->query("UPDATE RESERVATION SET Booking_Status = 'Cancelled' WHERE Reservation_ID = $id");
                
                // Update room status if it was reserved
                if ($reservation['Booking_Status'] == 'Confirmed') {
                    $conn->query("UPDATE ROOM SET Room_Status = 'Available' WHERE Room_ID = {$reservation['Room_ID']}");
                }
                
                $_SESSION['message'] = "Reservation cancelled successfully!";
                break;
                
            default:
                throw new Exception("Invalid action!");
        }
        
        $conn->commit();
        
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = $e->getMessage();
    }
    
    header('Location: reservations.php');
    exit();
}
?>