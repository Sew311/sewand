<?php
require_once 'config.php';

// Default date range (last 30 days)
$end_date = date('Y-m-d');
$start_date = date('Y-m-d', strtotime('-30 days'));

if (isset($_GET['start_date']) && $_GET['start_date'] != '') {
    $start_date = $_GET['start_date'];
}

if (isset($_GET['end_date']) && $_GET['end_date'] != '') {
    $end_date = $_GET['end_date'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Hotel SEWANA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="col-md-10 ms-sm-auto px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Reports & Analytics</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print Report
                </button>
            </div>
        </div>

        <!-- Date Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label>From Date</label>
                        <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                    </div>
                    <div class="col-md-3">
                        <label>To Date</label>
                        <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                    </div>
                    <div class="col-md-3">
                        <label>Report Type</label>
                        <select name="report_type" class="form-control">
                            <option value="overview">Overview</option>
                            <option value="revenue">Revenue</option>
                            <option value="occupancy">Occupancy</option>
                        </select>
                    </div>
                    <div class="col-md-3 align-self-end">
                        <button type="submit" class="btn btn-primary w-100">Generate Report</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <?php
            // Total Revenue
            $revenue_sql = "SELECT SUM(rt.Price * DATEDIFF(r.Check_out_Date, r.Check_in_Date)) as room_revenue,
                                   COALESCE(SUM(s.Price * sb.Quantity), 0) as service_revenue
                            FROM RESERVATION r
                            JOIN ROOM rm ON r.Room_ID = rm.Room_ID
                            JOIN ROOM_TYPE rt ON rm.Room_Type_ID = rt.Room_Type_ID
                            LEFT JOIN SERVICE_BOOKING sb ON r.Reservation_ID = sb.Reservation_ID
                            LEFT JOIN SERVICE s ON sb.Service_ID = s.Service_ID
                            WHERE r.Booking_Status IN ('Checked-in', 'Checked-out', 'Confirmed')
                            AND r.Check_in_Date BETWEEN '$start_date' AND '$end_date'";
            
            $revenue_result = $conn->query($revenue_sql);
            $revenue = $revenue_result->fetch_assoc();
            $total_revenue = ($revenue['room_revenue'] ?? 0) + ($revenue['service_revenue'] ?? 0);
            
            // Occupancy Rate
            $rooms_total = $conn->query("SELECT COUNT(*) as total FROM ROOM")->fetch_assoc()['total'];
            $occupied_days = $conn->query("
                SELECT SUM(DATEDIFF(Check_out_Date, Check_in_Date)) as days
                FROM RESERVATION 
                WHERE Booking_Status IN ('Checked-in', 'Checked-out', 'Confirmed')
                AND Check_in_Date BETWEEN '$start_date' AND '$end_date'
            ")->fetch_assoc()['days'] ?? 0;
            
            $total_days = $rooms_total * (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24);
            $occupancy_rate = $total_days > 0 ? round(($occupied_days / $total_days) * 100, 1) : 0;
            
            // Total Bookings
            $bookings = $conn->query("
                SELECT COUNT(*) as total 
                FROM RESERVATION 
                WHERE Created_At BETWEEN '$start_date' AND '$end_date'
            ")->fetch_assoc()['total'];
            
            // Average Stay Length
            $avg_stay = $conn->query("
                SELECT AVG(DATEDIFF(Check_out_Date, Check_in_Date)) as avg_stay
                FROM RESERVATION 
                WHERE Booking_Status IN ('Checked-in', 'Checked-out', 'Confirmed')
                AND Check_in_Date BETWEEN '$start_date' AND '$end_date'
            ")->fetch_assoc()['avg_stay'] ?? 0;
            ?>
            
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title">Total Revenue</h5>
                        <h2 class="card-text">$<?php echo number_format($total_revenue, 2); ?></h2>
                        <small>Period: <?php echo $start_date; ?> to <?php echo $end_date; ?></small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">Occupancy Rate</h5>
                        <h2 class="card-text"><?php echo $occupancy_rate; ?>%</h2>
                        <small><?php echo $occupied_days; ?> occupied room-days</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5 class="card-title">Total Bookings</h5>
                        <h2 class="card-text"><?php echo $bookings; ?></h2>
                        <small>New reservations</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5 class="card-title">Avg Stay Length</h5>
                        <h2 class="card-text"><?php echo round($avg_stay, 1); ?> days</h2>
                        <small>Average duration per stay</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Revenue by Room Type</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Reservations by Status</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Reports -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Top Services</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Service</th>
                                        <th>Bookings</th>
                                        <th>Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $top_services = $conn->query("
                                        SELECT s.Service_Name, 
                                               COUNT(sb.Booking_ID) as bookings,
                                               SUM(s.Price * sb.Quantity) as revenue
                                        FROM SERVICE s
                                        LEFT JOIN SERVICE_BOOKING sb ON s.Service_ID = sb.Service_ID
                                        LEFT JOIN RESERVATION r ON sb.Reservation_ID = r.Reservation_ID
                                        WHERE r.Created_At BETWEEN '$start_date' AND '$end_date'
                                        OR sb.Date IS NULL
                                        GROUP BY s.Service_ID
                                        ORDER BY revenue DESC LIMIT 5
                                    ");
                                    
                                    while ($service = $top_services->fetch_assoc()) {
                                        echo "<tr>
                                            <td>{$service['Service_Name']}</td>
                                            <td>{$service['bookings']}</td>
                                            <td>\$" . number_format($service['revenue'] ?? 0, 2) . "</td>
                                        </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Recent Check-ins</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Guest</th>
                                        <th>Room</th>
                                        <th>Check-in</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $checkins = $conn->query("
                                        SELECT g.First_Name, g.Last_Name, rm.Room_Number, 
                                               r.Check_in_Date, r.Booking_Status
                                        FROM RESERVATION r
                                        JOIN GUEST g ON r.Guest_ID = g.Guest_ID
                                        JOIN ROOM rm ON r.Room_ID = rm.Room_ID
                                        WHERE r.Check_in_Date BETWEEN '$start_date' AND '$end_date'
                                        ORDER BY r.Check_in_Date DESC LIMIT 5
                                    ");
                                    
                                    while ($checkin = $checkins->fetch_assoc()) {
                                        echo "<tr>
                                            <td>{$checkin['First_Name']} {$checkin['Last_Name']}</td>
                                            <td>{$checkin['Room_Number']}</td>
                                            <td>{$checkin['Check_in_Date']}</td>
                                            <td><span class='badge bg-primary'>{$checkin['Booking_Status']}</span></td>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Revenue by Room Type Chart
    <?php
    $revenue_by_type = $conn->query("
        SELECT rt.Room_Type, 
               SUM(rt.Price * DATEDIFF(r.Check_out_Date, r.Check_in_Date)) as revenue
        FROM RESERVATION r
        JOIN ROOM rm ON r.Room_ID = rm.Room_ID
        JOIN ROOM_TYPE rt ON rm.Room_Type_ID = rt.Room_Type_ID
        WHERE r.Booking_Status IN ('Checked-in', 'Checked-out', 'Confirmed')
        AND r.Check_in_Date BETWEEN '$start_date' AND '$end_date'
        GROUP BY rt.Room_Type_ID
    ");
    
    $room_types = [];
    $revenues = [];
    while ($row = $revenue_by_type->fetch_assoc()) {
        $room_types[] = $row['Room_Type'];
        $revenues[] = $row['revenue'];
    }
    ?>
    
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($room_types); ?>,
            datasets: [{
                label: 'Revenue ($)',
                data: <?php echo json_encode($revenues); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
    
    // Reservations by Status Chart
    <?php
    $status_counts = $conn->query("
        SELECT Booking_Status, COUNT(*) as count
        FROM RESERVATION
        WHERE Created_At BETWEEN '$start_date' AND '$end_date'
        GROUP BY Booking_Status
    ");
    
    $statuses = [];
    $counts = [];
    $colors = [];
    
    while ($row = $status_counts->fetch_assoc()) {
        $statuses[] = $row['Booking_Status'];
        $counts[] = $row['count'];
        
        // Assign colors based on status
        switch($row['Booking_Status']) {
            case 'Confirmed': $colors[] = 'rgba(75, 192, 192, 0.5)'; break;
            case 'Pending': $colors[] = 'rgba(255, 205, 86, 0.5)'; break;
            case 'Checked-in': $colors[] = 'rgba(54, 162, 235, 0.5)'; break;
            case 'Checked-out': $colors[] = 'rgba(201, 203, 207, 0.5)'; break;
            case 'Cancelled': $colors[] = 'rgba(255, 99, 132, 0.5)'; break;
            default: $colors[] = 'rgba(153, 102, 255, 0.5)';
        }
    }
    ?>
    
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($statuses); ?>,
            datasets: [{
                label: 'Reservations',
                data: <?php echo json_encode($counts); ?>,
                backgroundColor: <?php echo json_encode($colors); ?>,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true
        }
    });
    </script>
</body>
</html>