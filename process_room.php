<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'add_room') {
        $room_number = $conn->real_escape_string($_POST['room_number']);
        $room_type_id = intval($_POST['room_type_id']);
        $room_status = $conn->real_escape_string($_POST['room_status']);
        
        // Check if room number already exists
        $check = $conn->query("SELECT * FROM ROOM WHERE Room_Number = '$room_number'");
        if ($check->num_rows > 0) {
            $_SESSION['error'] = "Room number already exists!";
        } else {
            $sql = "INSERT INTO ROOM (Room_Number, Room_Type_ID, Room_Status) 
                    VALUES ('$room_number', $room_type_id, '$room_status')";
            
            if ($conn->query($sql)) {
                $_SESSION['message'] = "Room added successfully!";
            } else {
                $_SESSION['error'] = "Error: " . $conn->error;
            }
        }
        
        header('Location: rooms.php');
        exit();
    }
    
    if ($action == 'add_room_type') {
        $room_type = $conn->real_escape_string($_POST['room_type']);
        $description = $conn->real_escape_string($_POST['description']);
        $price = floatval($_POST['price']);
        $bed_type = $conn->real_escape_string($_POST['bed_type']);
        
        $sql = "INSERT INTO ROOM_TYPE (Room_Type, Description, Price, Bed_Type) 
                VALUES ('$room_type', '$description', $price, '$bed_type')";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Room type added successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $conn->error;
        }
        
        header('Location: rooms.php');
        exit();
    }
    
    if ($action == 'update_room_type') {
        $id = intval($_POST['id']);
        $room_type = $conn->real_escape_string($_POST['room_type']);
        $description = $conn->real_escape_string($_POST['description']);
        $price = floatval($_POST['price']);
        $bed_type = $conn->real_escape_string($_POST['bed_type']);
        
        $sql = "UPDATE ROOM_TYPE SET 
                Room_Type = '$room_type',
                Description = '$description',
                Price = $price,
                Bed_Type = '$bed_type'
                WHERE Room_Type_ID = $id";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Room type updated successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $conn->error;
        }
        
        header('Location: rooms.php');
        exit();
    }
}

// GET actions
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'change_status' && isset($_GET['id']) && isset($_GET['status'])) {
        $id = intval($_GET['id']);
        $status = $conn->real_escape_string($_GET['status']);
        
        $sql = "UPDATE ROOM SET Room_Status = '$status' WHERE Room_ID = $id";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Room status updated successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $conn->error;
        }
        
        header('Location: rooms.php');
        exit();
    }
    
    if ($_GET['action'] == 'delete_room' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        
        // Check if room has active reservations
        $check = $conn->query("SELECT * FROM RESERVATION 
                              WHERE Room_ID = $id 
                              AND Booking_Status IN ('Confirmed', 'Checked-in', 'Pending')");
        
        if ($check->num_rows > 0) {
            $_SESSION['error'] = "Cannot delete room with active reservations!";
        } else {
            $sql = "DELETE FROM ROOM WHERE Room_ID = $id";
            if ($conn->query($sql)) {
                $_SESSION['message'] = "Room deleted successfully!";
            } else {
                $_SESSION['error'] = "Error: " . $conn->error;
            }
        }
        
        header('Location: rooms.php');
        exit();
    }
    
    if ($_GET['action'] == 'delete_room_type' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        
        // Check if any rooms are using this type
        $check = $conn->query("SELECT * FROM ROOM WHERE Room_Type_ID = $id");
        
        if ($check->num_rows > 0) {
            $_SESSION['error'] = "Cannot delete room type that is in use!";
        } else {
            $sql = "DELETE FROM ROOM_TYPE WHERE Room_Type_ID = $id";
            if ($conn->query($sql)) {
                $_SESSION['message'] = "Room type deleted successfully!";
            } else {
                $_SESSION['error'] = "Error: " . $conn->error;
            }
        }
        
        header('Location: rooms.php');
        exit();
    }
}
?>