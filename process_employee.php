
<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'add_employee') {
        $employee_name = $conn->real_escape_string($_POST['employee_name']);
        $phone_number = $conn->real_escape_string($_POST['phone_number']);
        $employee_rank = intval($_POST['employee_rank']);
        $status = $conn->real_escape_string($_POST['status']);
        
        $sql = "INSERT INTO EMPLOYEE (Employee_Name, Phone_Number, Employee_Rank_ID, Status) 
                VALUES ('$employee_name', '$phone_number', $employee_rank, '$status')";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Employee added successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $conn->error;
        }
        
        header('Location: employees.php');
        exit();
    }
    
    if ($action == 'add_rank') {
        $rank_level = $conn->real_escape_string($_POST['rank_level']);
        
        $sql = "INSERT INTO EMPLOYEE_RANK (Rank_Level) VALUES ('$rank_level')";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Rank added successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $conn->error;
        }
        
        header('Location: employees.php');
        exit();
    }
}

// GET actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    
    if ($action == 'edit_rank' && isset($_GET['id']) && isset($_GET['rank'])) {
        $id = intval($_GET['id']);
        $rank = $conn->real_escape_string($_GET['rank']);
        
        $sql = "UPDATE EMPLOYEE_RANK SET Rank_Level = '$rank' WHERE Employee_Rank_ID = $id";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Rank updated successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $conn->error;
        }
        
        header('Location: employees.php');
        exit();
    }
    
    if ($action == 'change_status' && isset($_GET['id']) && isset($_GET['status'])) {
        $id = intval($_GET['id']);
        $status = $conn->real_escape_string($_GET['status']);
        
        $sql = "UPDATE EMPLOYEE SET Status = '$status' WHERE Employee_ID = $id";
        
        if ($conn->query($sql)) {
            $_SESSION['message'] = "Employee status updated successfully!";
        } else {
            $_SESSION['error'] = "Error: " . $conn->error;
        }
        
        header('Location: employees.php');
        exit();
    }
    
    if ($action == 'delete_employee' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        
        // Check if employee has assigned reservations
        $check = $conn->query("SELECT * FROM RESERVATION WHERE Employee_ID = $id");
        
        if ($check->num_rows > 0) {
            $_SESSION['error'] = "Cannot delete employee with assigned reservations!";
        } else {
            $sql = "DELETE FROM EMPLOYEE WHERE Employee_ID = $id";
            if ($conn->query($sql)) {
                $_SESSION['message'] = "Employee deleted successfully!";
            } else {
                $_SESSION['error'] = "Error: " . $conn->error;
            }
        }
        
        header('Location: employees.php');
        exit();
    }
    
    if ($action == 'delete_rank' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        
        // Check if rank has employees
        $check = $conn->query("SELECT * FROM EMPLOYEE WHERE Employee_Rank_ID = $id");
        
        if ($check->num_rows > 0) {
            $_SESSION['error'] = "Cannot delete rank that has employees assigned!";
        } else {
            $sql = "DELETE FROM EMPLOYEE_RANK WHERE Employee_Rank_ID = $id";
            if ($conn->query($sql)) {
                $_SESSION['message'] = "Rank deleted successfully!";
            } else {
                $_SESSION['error'] = "Error: " . $conn->error;
            }
        }
        
        header('Location: employees.php');
        exit();
    }
}
?>