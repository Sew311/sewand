<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services Management - Hotel SEWANA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="col-md-10 ms-sm-auto px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Services Management</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addServiceModal">
                <i class="bi bi-plus-circle"></i> Add New Service
            </button>
        </div>

        <!-- Services Cards -->
        <div class="row">
            <?php
            $services = $conn->query("SELECT * FROM SERVICE");
            while ($service = $services->fetch_assoc()) {
                // Get booking count for this service
                $bookings = $conn->query("SELECT COUNT(*) as count FROM SERVICE_BOOKING WHERE Service_ID = {$service['Service_ID']}")->fetch_assoc();
                
                echo "
                <div class='col-md-4 mb-3'>
                    <div class='card h-100'>
                        <div class='card-header bg-info text-white'>
                            <h5 class='mb-0'>{$service['Service_Name']}</h5>
                        </div>
                        <div class='card-body'>
                            <p class='card-text'>{$service['Description']}</p>
                            <div class='row'>
                                <div class='col-6'>
                                    <strong>Price:</strong><br>
                                    <span class='h5 text-success'>\${$service['Price']}</span>
                                </div>
                                <div class='col-6'>
                                    <strong>Bookings:</strong><br>
                                    <span class='h5'>{$bookings['count']}</span>
                                </div>
                            </div>
                        </div>
                        <div class='card-footer'>
                            <div class='d-flex justify-content-between'>
                                <button class='btn btn-sm btn-warning' onclick='editService({$service['Service_ID']})'>
                                    <i class='bi bi-pencil'></i> Edit
                                </button>
                                <button class='btn btn-sm btn-danger' onclick='deleteService({$service['Service_ID']})'>
                                    <i class='bi bi-trash'></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>";
            }
            ?>
        </div>

        <!-- Recent Service Bookings -->
        <div class="card mt-4">
            <div class="card-header">
                <h5>Recent Service Bookings</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Reservation</th>
                                <th>Service</th>
                                <th>Date</th>
                                <th>Quantity</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("
                                SELECT sb.*, s.Service_Name, s.Price, 
                                       r.Reservation_ID, g.First_Name, g.Last_Name
                                FROM SERVICE_BOOKING sb
                                JOIN SERVICE s ON sb.Service_ID = s.Service_ID
                                JOIN RESERVATION r ON sb.Reservation_ID = r.Reservation_ID
                                JOIN GUEST g ON r.Guest_ID = g.Guest_ID
                                ORDER BY sb.Booking_ID DESC LIMIT 10
                            ");
                            
                            while ($row = $result->fetch_assoc()) {
                                $amount = $row['Price'] * $row['Quantity'];
                                echo "<tr>
                                    <td>{$row['Booking_ID']}</td>
                                    <td>
                                        <div>#{$row['Reservation_ID']}</div>
                                        <small class='text-muted'>{$row['First_Name']} {$row['Last_Name']}</small>
                                    </td>
                                    <td>{$row['Service_Name']}</td>
                                    <td>{$row['Date']}</td>
                                    <td>{$row['Quantity']}</td>
                                    <td>\$" . number_format($amount, 2) . "</td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Add Service Modal -->
    <div class="modal fade" id="addServiceModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="process_service.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_service">
                        <div class="mb-3">
                            <label>Service Name</label>
                            <input type="text" name="service_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Price ($)</label>
                            <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Service</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function editService(id) {
        const newName = prompt('Enter new service name:');
        const newPrice = prompt('Enter new price:');
        
        if (newName && newPrice) {
            const newDesc = prompt('Enter new description (optional):');
            window.location.href = 'process_service.php?action=edit_service&id=' + id + 
                                  '&name=' + encodeURIComponent(newName) + 
                                  '&price=' + encodeURIComponent(newPrice) + 
                                  '&desc=' + encodeURIComponent(newDesc || '');
        }
    }
    
    function deleteService(id) {
        if (confirm('Are you sure you want to delete this service?')) {
            window.location.href = 'process_service.php?action=delete_service&id=' + id;
        }
    }
    </script>
</body>
</html>