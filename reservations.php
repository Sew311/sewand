<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Management - Hotel SEWANA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="col-md-10 ms-sm-auto px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Reservation Management</h1>
            <a href="new_reservation.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> New Reservation
            </a>
        </div>

        <!-- Filter Section -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label>Status</label>
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            <option value="">All Statuses</option>
                            <option value="Confirmed" <?php echo isset($_GET['status']) && $_GET['status'] == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="Pending" <?php echo isset($_GET['status']) && $_GET['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="Checked-in" <?php echo isset($_GET['status']) && $_GET['status'] == 'Checked-in' ? 'selected' : ''; ?>>Checked-in</option>
                            <option value="Checked-out" <?php echo isset($_GET['status']) && $_GET['status'] == 'Checked-out' ? 'selected' : ''; ?>>Checked-out</option>
                            <option value="Cancelled" <?php echo isset($_GET['status']) && $_GET['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>From Date</label>
                        <input type="date" name="from_date" class="form-control" value="<?php echo $_GET['from_date'] ?? ''; ?>" onchange="this.form.submit()">
                    </div>
                    <div class="col-md-3">
                        <label>To Date</label>
                        <input type="date" name="to_date" class="form-control" value="<?php echo $_GET['to_date'] ?? ''; ?>" onchange="this.form.submit()">
                    </div>
                    <div class="col-md-3">
                        <label>Search Guest</label>
                        <input type="text" name="search" class="form-control" placeholder="Guest name..." value="<?php echo $_GET['search'] ?? ''; ?>">
                    </div>
                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="reservations.php" class="btn btn-secondary">Clear</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Reservations Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Reservation ID</th>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Nights</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Build query with filters
                            $where = [];
                            $params = [];
                            
                            if (isset($_GET['status']) && $_GET['status'] != '') {
                                $where[] = "r.Booking_Status = ?";
                                $params[] = $_GET['status'];
                            }
                            
                            if (isset($_GET['from_date']) && $_GET['from_date'] != '') {
                                $where[] = "r.Check_in_Date >= ?";
                                $params[] = $_GET['from_date'];
                            }
                            
                            if (isset($_GET['to_date']) && $_GET['to_date'] != '') {
                                $where[] = "r.Check_out_Date <= ?";
                                $params[] = $_GET['to_date'];
                            }
                            
                            if (isset($_GET['search']) && $_GET['search'] != '') {
                                $search = "%{$_GET['search']}%";
                                $where[] = "(g.First_Name LIKE ? OR g.Last_Name LIKE ?)";
                                $params[] = $search;
                                $params[] = $search;
                            }
                            
                            $where_clause = '';
                            if (!empty($where)) {
                                $where_clause = 'WHERE ' . implode(' AND ', $where);
                            }
                            
                            // Prepare statement
                            $sql = "SELECT r.*, g.First_Name, g.Last_Name, g.Phone_Number, 
                                   rm.Room_Number, rt.Price as Room_Price,
                                   DATEDIFF(r.Check_out_Date, r.Check_in_Date) as Nights
                                   FROM RESERVATION r
                                   JOIN GUEST g ON r.Guest_ID = g.Guest_ID
                                   JOIN ROOM rm ON r.Room_ID = rm.Room_ID
                                   JOIN ROOM_TYPE rt ON rm.Room_Type_ID = rt.Room_Type_ID
                                   $where_clause
                                   ORDER BY r.Created_At DESC";
                            
                            if (!empty($params)) {
                                $stmt = $conn->prepare($sql);
                                $types = str_repeat('s', count($params));
                                $stmt->bind_param($types, ...$params);
                                $stmt->execute();
                                $result = $stmt->get_result();
                            } else {
                                $result = $conn->query($sql);
                            }
                            
                            while ($row = $result->fetch_assoc()) {
                                // Calculate total
                                $room_total = $row['Room_Price'] * $row['Nights'];
                                
                                // Get services total
                                $services_result = $conn->query("
                                    SELECT SUM(s.Price * sb.Quantity) as services_total
                                    FROM SERVICE_BOOKING sb
                                    JOIN SERVICE s ON sb.Service_ID = s.Service_ID
                                    WHERE sb.Reservation_ID = {$row['Reservation_ID']}
                                ");
                                $services_row = $services_result->fetch_assoc();
                                $services_total = $services_row['services_total'] ?? 0;
                                
                                $total = $room_total + $services_total;
                                
                                // Status badge
                                $status_color = '';
                                switch($row['Booking_Status']) {
                                    case 'Confirmed': $status_color = 'success'; break;
                                    case 'Pending': $status_color = 'warning'; break;
                                    case 'Checked-in': $status_color = 'primary'; break;
                                    case 'Checked-out': $status_color = 'secondary'; break;
                                    case 'Cancelled': $status_color = 'danger'; break;
                                }
                                
                                echo "<tr>
                                    <td><strong>#{$row['Reservation_ID']}</strong></td>
                                    <td>
                                        <div>{$row['First_Name']} {$row['Last_Name']}</div>
                                        <small class='text-muted'>{$row['Phone_Number']}</small>
                                    </td>
                                    <td>Room {$row['Room_Number']}</td>
                                    <td>{$row['Check_in_Date']}</td>
                                    <td>{$row['Check_out_Date']}</td>
                                    <td>{$row['Nights']}</td>
                                    <td><span class='badge bg-$status_color'>{$row['Booking_Status']}</span></td>
                                    <td>\$" . number_format($total, 2) . "</td>
                                    <td>
                                        <div class='btn-group'>
                                            <button class='btn btn-sm btn-info' onclick='viewReservation({$row['Reservation_ID']})'>
                                                <i class='bi bi-eye'></i>
                                            </button>
                                            <button class='btn btn-sm btn-warning' onclick='editReservation({$row['Reservation_ID']})'>
                                                <i class='bi bi-pencil'></i>
                                            </button>
                                            ";
                                
                                // Check-in/Check-out buttons
                                if ($row['Booking_Status'] == 'Confirmed') {
                                    echo "<button class='btn btn-sm btn-success' onclick='checkIn({$row['Reservation_ID']})'>
                                            <i class='bi bi-door-open'></i> Check-in
                                          </button>";
                                }
                                
                                if ($row['Booking_Status'] == 'Checked-in') {
                                    echo "<button class='btn btn-sm btn-danger' onclick='checkOut({$row['Reservation_ID']})'>
                                            <i class='bi bi-door-closed'></i> Check-out
                                          </button>";
                                }
                                
                                echo "<button class='btn btn-sm btn-danger' onclick='cancelReservation({$row['Reservation_ID']})'>
                                        <i class='bi bi-x-circle'></i>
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

    <!-- Reservation Details Modal -->
    <div class="modal fade" id="reservationModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reservation Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="reservationDetails">
                    <!-- Details will be loaded here via AJAX -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
    function viewReservation(id) {
        fetch('get_reservation_details.php?id=' + id)
            .then(response => response.text())
            .then(data => {
                document.getElementById('reservationDetails').innerHTML = data;
                const modal = new bootstrap.Modal(document.getElementById('reservationModal'));
                modal.show();
            });
    }
    
    function editReservation(id) {
        window.location.href = 'edit_reservation.php?id=' + id;
    }
    
    function checkIn(id) {
        if (confirm('Check in this guest?')) {
            window.location.href = 'process_reservation.php?action=check_in&id=' + id;
        }
    }
    
    function checkOut(id) {
        if (confirm('Check out this guest?')) {
            window.location.href = 'process_reservation.php?action=check_out&id=' + id;
        }
    }
    
    function cancelReservation(id) {
        if (confirm('Cancel this reservation?')) {
            window.location.href = 'process_reservation.php?action=cancel&id=' + id;
        }
    }
    
    // Auto-refresh page every 60 seconds for real-time updates
    setInterval(() => {
        if (!document.hidden) {
            window.location.reload();
        }
    }, 60000);
    </script>
</body>
</html>