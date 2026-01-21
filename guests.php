<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guests Management - Hotel SEWANA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="col-md-10 ms-sm-auto px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Guest Management</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addGuestModal">
                <i class="bi bi-person-plus"></i> Add New Guest
            </button>
        </div>

        <!-- Guest List Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Passport</th>
                                <th>Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("
                                SELECT g.*, gt.Guest_Type_Name 
                                FROM GUEST g
                                LEFT JOIN GUEST_TYPE gt ON g.Guest_Type_ID = gt.Guest_Type_ID
                                ORDER BY g.Guest_ID DESC
                            ");
                            
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                    <td>{$row['Guest_ID']}</td>
                                    <td>{$row['First_Name']} {$row['Last_Name']}</td>
                                    <td>{$row['Phone_Number']}</td>
                                    <td>{$row['Email']}</td>
                                    <td>{$row['Passport_ID_Number']}</td>
                                    <td><span class='badge bg-info'>{$row['Guest_Type_Name']}</span></td>
                                    <td>
                                        <button class='btn btn-sm btn-warning' onclick='editGuest({$row['Guest_ID']})'>
                                            <i class='bi bi-pencil'></i>
                                        </button>
                                        <button class='btn btn-sm btn-danger' onclick='deleteGuest({$row['Guest_ID']})'>
                                            <i class='bi bi-trash'></i>
                                        </button>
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

    <!-- Add Guest Modal -->
    <div class="modal fade" id="addGuestModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Guest</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="process_guest.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>First Name</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Last Name</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Phone Number</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Address</label>
                            <textarea name="address" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Passport ID</label>
                            <input type="text" name="passport" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Guest Type</label>
                            <select name="guest_type" class="form-control">
                                <?php
                                $types = $conn->query("SELECT * FROM GUEST_TYPE");
                                while ($type = $types->fetch_assoc()) {
                                    echo "<option value='{$type['Guest_Type_ID']}'>{$type['Guest_Type_Name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Guest</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function editGuest(id) {
        // Load guest data and show edit modal
        alert('Edit guest ' + id + ' - Implementation needed');
    }
    
    function deleteGuest(id) {
        if (confirm('Are you sure you want to delete this guest?')) {
            window.location.href = 'process_guest.php?action=delete&id=' + id;
        }
    }
    </script>
</body>
</html>