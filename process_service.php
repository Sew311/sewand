<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'add_service') {
        $service_name = $conn->real_escape_string($_POST['service_name']);
        $description = $conn->real_escape_string($_POST['description']);
        $price = floatval($_POST['price']);
        
        $sql = "INSERT INTO SERVICE (Service_Name, Description, Price) 
                VALUES ('$service_name', '$description', $price)";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Service added successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $conn->error;
        }
        
        header('Location: services.php');
        exit();
    }
}

// GET actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    
    if ($action == 'edit_service' && isset($_GET['id']) && isset($_GET['name']) && isset($_GET['price'])) {
        $id = intval($_GET['id']);
        $service_name = $conn->real_escape_string($_GET['name']);
        $price = floatval($_GET['price']);
        $description = isset($_GET['desc']) ? $conn->real_escape_string($_GET['desc']) : '';
        
        $sql = "UPDATE SERVICE SET 
                Service_Name = '$service_name',
                Description = '$description',
                Price = $price
                WHERE Service_ID = $id";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Service updated successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $conn->error;
        }
        
        header('Location: services.php');
        exit();
    }
    
    if ($action == 'delete_service' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        
        // Check if service has bookings
        $check = $conn->query("SELECT * FROM SERVICE_BOOKING WHERE Service_ID = $id");
        
        if ($check->num_rows > 0) {
            $_SESSION['error'] = "Cannot delete service that has bookings!";
        } else {
            $sql = "DELETE FROM SERVICE WHERE Service_ID = $id";
            if ($conn->query($sql)) {
                $_SESSION['message'] = "Service deleted successfully!";
            } else {
                $_SESSION['error'] = "Error: " . $conn->error;
            }
        }
        
        header('Location: services.php');
        exit();
    }
}
?>