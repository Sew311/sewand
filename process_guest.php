<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        $first_name = $conn->real_escape_string($_POST['first_name']);
        $last_name = $conn->real_escape_string($_POST['last_name']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $email = $conn->real_escape_string($_POST['email']);
        $address = $conn->real_escape_string($_POST['address']);
        $passport = $conn->real_escape_string($_POST['passport']);
        $guest_type = intval($_POST['guest_type']);
        
        $sql = "INSERT INTO GUEST (First_Name, Last_Name, Phone_Number, Email, Address, Passport_ID_Number, Guest_Type_ID) 
                VALUES ('$first_name', '$last_name', '$phone', '$email', '$address', '$passport', $guest_type)";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Guest added successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $conn->error;
        }
    }
    
    header('Location: guests.php');
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM GUEST WHERE Guest_ID = $id";
    
    if ($conn->query($sql)) {
        $_SESSION['message'] = "Guest deleted successfully!";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }
    
    header('Location: guests.php');
    exit();
}
?>