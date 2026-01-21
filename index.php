<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel SEWANA Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
        }
        .sidebar a {
            color: #fff;
            padding: 15px;
            display: block;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #495057;
        }
        .sidebar a.active {
            background: #007bff;
        }
        .stat-card {
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <h4 class="text-white text-center mb-4">Hotel SEWANA</h4>
                    <ul class="nav flex-column">
                        <li><a href="index.php" class="active"><i class="bi bi-house-door"></i> Dashboard</a></li>
                        <li><a href="guests.php"><i class="bi bi-people"></i> Guests</a></li>
                        <li><a href="rooms.php"><i class="bi bi-door-closed"></i> Rooms</a></li>
                        <li><a href="reservations.php"><i class="bi bi-calendar-check"></i> Reservations</a></li>
                        <li><a href="services.php"><i class="bi bi-tools"></i> Services</a></li>
                        <li><a href="employees.php"><i class="bi bi-person-badge"></i> Employees</a></li>
                        <li><a href="reports.php"><i class="bi bi-bar-chart"></i> Reports</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-10 ms-sm-auto px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="text-muted"><?php echo date('F j, Y'); ?></span>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary stat-card">
                            <div class="card-body">
                                <h5 class="card-title">Total Rooms</h5>
                                <?php
                                $result = $conn->query("SELECT COUNT(*) as total FROM ROOM");
                                $row = $result->fetch_assoc();
                                echo "<h2 class='card-text'>" . $row['total'] . "</h2>";
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success stat-card">
                            <div class="card-body">
                                <h5 class="card-title">Available Rooms</h5>
                                <?php
                                $result = $conn->query("SELECT COUNT(*) as total FROM ROOM WHERE Room_Status = 'Available'");
                                $row = $result->fetch_assoc();
                                echo "<h2 class='card-text'>" . $row['total'] . "</h2>";
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning stat-card">
                            <div class="card-body">
                                <h5 class="card-title">Active Reservations</h5>
                                <?php
                                $result = $conn->query("SELECT COUNT(*) as total FROM RESERVATION WHERE Booking_Status IN ('Confirmed', 'Checked-in')");
                                $row = $result->fetch_assoc();
                                echo "<h2 class='card-text'>" . $row['total'] . "</h2>";
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-info stat-card">
                            <div class="card-body">
                                <h5 class="card-title">Total Guests</h5>
                                <?php
                                $result = $conn->query("SELECT COUNT(*) as total FROM GUEST");
                                $row = $result->fetch_assoc();
                                echo "<h2 class='card-text'>" . $row['total'] . "</h2>";
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <a href="new_reservation.php" class="btn btn-primary w-100">
                                            <i class="bi bi-plus-circle"></i> New Reservation
                                        </a>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <a href="guests.php?add_guest=1" class="btn btn-success w-100">
                                            <i class="bi bi-person-plus"></i> Add Guest
                                        </a>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <a href="reservations.php?check_in=1" class="btn btn-warning w-100">
                                            <i class="bi bi-door-open"></i> Check-in
                                        </a>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <a href="reservations.php?check_out=1" class="btn btn-danger w-100">
                                            <i class="bi bi-door-closed"></i> Check-out
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Reservations -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Recent Reservations</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Guest</th>
                                                <th>Room</th>
                                                <th>Check-in</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $result = $conn->query("
                                                SELECT r.*, g.First_Name, g.Last_Name, rm.Room_Number 
                                                FROM RESERVATION r
                                                JOIN GUEST g ON r.Guest_ID = g.Guest_ID
                                                JOIN ROOM rm ON r.Room_ID = rm.Room_ID
                                                ORDER BY r.Created_At DESC LIMIT 5
                                            ");
                                            
                                            while ($row = $result->fetch_assoc()) {
                                                $status_color = '';
                                                switch($row['Booking_Status']) {
                                                    case 'Confirmed': $status_color = 'success'; break;
                                                    case 'Pending': $status_color = 'warning'; break;
                                                    case 'Checked-in': $status_color = 'primary'; break;
                                                    default: $status_color = 'secondary';
                                                }
                                                
                                                echo "<tr>
                                                    <td>{$row['Reservation_ID']}</td>
                                                    <td>{$row['First_Name']} {$row['Last_Name']}</td>
                                                    <td>{$row['Room_Number']}</td>
                                                    <td>{$row['Check_in_Date']}</td>
                                                    <td><span class='badge bg-$status_color'>{$row['Booking_Status']}</span></td>
                                                </tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>