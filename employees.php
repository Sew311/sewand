<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management - Hotel SEWANA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="col-md-10 ms-sm-auto px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Employee Management</h1>
            <div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                    <i class="bi bi-person-plus"></i> Add Employee
                </button>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addRankModal">
                    <i class="bi bi-star"></i> Add Rank
                </button>
            </div>
        </div>

        <!-- Employee Ranks -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Employee Ranks</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php
                    $ranks = $conn->query("SELECT * FROM EMPLOYEE_RANK");
                    while ($rank = $ranks->fetch_assoc()) {
                        $count = $conn->query("SELECT COUNT(*) as count FROM EMPLOYEE WHERE Employee_Rank_ID = {$rank['Employee_Rank_ID']}")->fetch_assoc();
                        
                        echo "
                        <div class='col-md-3 mb-3'>
                            <div class='card'>
                                <div class='card-body'>
                                    <h5>{$rank['Rank_Level']}</h5>
                                    <p class='text-muted'>Employees: {$count['count']}</p>
                                    <div class='d-flex justify-content-between'>
                                        <button class='btn btn-sm btn-warning' onclick='editRank({$rank['Employee_Rank_ID']})'>
                                            <i class='bi bi-pencil'></i>
                                        </button>
                                        <button class='btn btn-sm btn-danger' onclick='deleteRank({$rank['Employee_Rank_ID']})'>
                                            <i class='bi bi-trash'></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Employees Table -->
        <div class="card">
            <div class="card-header">
                <h5>All Employees</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Rank</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("
                                SELECT e.*, er.Rank_Level 
                                FROM EMPLOYEE e
                                JOIN EMPLOYEE_RANK er ON e.Employee_Rank_ID = er.Employee_Rank_ID
                                ORDER BY e.Employee_ID DESC
                            ");
                            
                            while ($row = $result->fetch_assoc()) {
                                $status_color = '';
                                switch($row['Status']) {
                                    case 'Active': $status_color = 'success'; break;
                                    case 'Inactive': $status_color = 'danger'; break;
                                    case 'On Leave': $status_color = 'warning'; break;
                                }
                                
                                echo "<tr>
                                    <td>{$row['Employee_ID']}</td>
                                    <td>{$row['Employee_Name']}</td>
                                    <td>{$row['Phone_Number']}</td>
                                    <td><span class='badge bg-info'>{$row['Rank_Level']}</span></td>
                                    <td><span class='badge bg-$status_color'>{$row['Status']}</span></td>
                                    <td>
                                        <div class='btn-group'>
                                            <button class='btn btn-sm btn-warning' onclick='editEmployee({$row['Employee_ID']})'>
                                                <i class='bi bi-pencil'></i>
                                            </button>
                                            <button class='btn btn-sm btn-info' onclick='changeEmployeeStatus({$row['Employee_ID']})'>
                                                <i class='bi bi-arrow-repeat'></i>
                                            </button>
                                            <button class='btn btn-sm btn-danger' onclick='deleteEmployee({$row['Employee_ID']})'>
                                                <i class='bi bi-trash'></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Employee Modal -->
    <div class="modal fade" id="addEmployeeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="process_employee.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_employee">
                        <div class="mb-3">
                            <label>Employee Name</label>
                            <input type="text" name="employee_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Phone Number</label>
                            <input type="text" name="phone_number" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Rank</label>
                            <select name="employee_rank" class="form-control" required>
                                <?php
                                $ranks = $conn->query("SELECT * FROM EMPLOYEE_RANK");
                                while ($rank = $ranks->fetch_assoc()) {
                                    echo "<option value='{$rank['Employee_Rank_ID']}'>{$rank['Rank_Level']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Initial Status</label>
                            <select name="status" class="form-control">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                                <option value="On Leave">On Leave</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Rank Modal -->
    <div class="modal fade" id="addRankModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Rank</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="process_employee.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_rank">
                        <div class="mb-3">
                            <label>Rank Level/Title</label>
                            <input type="text" name="rank_level" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Rank</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function editEmployee(id) {
        window.location.href = 'edit_employee.php?id=' + id;
    }
    
    function editRank(id) {
        const newRank = prompt('Enter new rank name:');
        if (newRank) {
            window.location.href = 'process_employee.php?action=edit_rank&id=' + id + '&rank=' + encodeURIComponent(newRank);
        }
    }
    
    function changeEmployeeStatus(id) {
        const newStatus = prompt('Enter new status (Active, Inactive, On Leave):');
        if (newStatus) {
            window.location.href = 'process_employee.php?action=change_status&id=' + id + '&status=' + newStatus;
        }
    }
    
    function deleteEmployee(id) {
        if (confirm('Are you sure you want to delete this employee?')) {
            window.location.href = 'process_employee.php?action=delete_employee&id=' + id;
        }
    }
    
    function deleteRank(id) {
        if (confirm('Are you sure you want to delete this rank?')) {
            window.location.href = 'process_employee.php?action=delete_rank&id=' + id;
        }
    }
    </script>
</body>
</html>