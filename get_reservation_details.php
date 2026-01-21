<?php
require_once 'config.php';

$reservation_id = intval($_GET['id']);

// Get reservation details
$sql = "SELECT r.*, g.*, rm.Room_Number, rt.*, e.Employee_Name,
        DATEDIFF(r.Check_out_Date, r.Check_in_Date) as Nights
        FROM RESERVATION r
        JOIN GUEST g ON r.Guest_ID = g.Guest_ID
        JOIN ROOM rm ON r.Room_ID = rm.Room_ID
        JOIN ROOM_TYPE rt ON rm.Room_Type_ID = rt.Room_Type_ID
        LEFT JOIN EMPLOYEE e ON r.Employee_ID = e.Employee_ID
        WHERE r.Reservation_ID = $reservation_id";

$result = $conn->query($sql);
$reservation = $result->fetch_assoc();

// Get booked services
$services_sql = "SELECT s.*, sb.Quantity, sb.Date
                 FROM SERVICE_BOOKING sb
                 JOIN SERVICE s ON sb.Service_ID = s.Service_ID
                 WHERE sb.Reservation_ID = $reservation_id";
$services_result = $conn->query($services_sql);

// Calculate totals
$room_total = $reservation['Price'] * $reservation['Nights'];
$services_total = 0;
?>

<div class="row">
    <div class="col-md-6">
        <h5>Reservation Information</h5>
        <table class="table table-sm">
            <tr><th>Reservation ID:</th><td>#<?php echo $reservation['Reservation_ID']; ?></td></tr>
            <tr><th>Status:</th><td><span class="badge bg-<?php 
                switch($reservation['Booking_Status']) {
                    case 'Confirmed': echo 'success'; break;
                    case 'Pending': echo 'warning'; break;
                    case 'Checked-in': echo 'primary'; break;
                    default: echo 'secondary';
                }
            ?>"><?php echo $reservation['Booking_Status']; ?></span></td></tr>
            <tr><th>Created:</th><td><?php echo $reservation['Created_At']; ?></td></tr>
        </table>
        
        <h5>Guest Information</h5>
        <table class="table table-sm">
            <tr><th>Name:</th><td><?php echo $reservation['First_Name'] . ' ' . $reservation['Last_Name']; ?></td></tr>
            <tr><th>Phone:</th><td><?php echo $reservation['Phone_Number']; ?></td></tr>
            <tr><th>Email:</th><td><?php echo $reservation['Email']; ?></td></tr>
            <tr><th>Address:</th><td><?php echo $reservation['Address']; ?></td></tr>
            <tr><th>Passport:</th><td><?php echo $reservation['Passport_ID_Number']; ?></td></tr>
        </table>
    </div>
    
    <div class="col-md-6">
        <h5>Room Information</h5>
        <table class="table table-sm">
            <tr><th>Room Number:</th><td><?php echo $reservation['Room_Number']; ?></td></tr>
            <tr><th>Room Type:</th><td><?php echo $reservation['Room_Type']; ?></td></tr>
            <tr><th>Bed Type:</th><td><?php echo $reservation['Bed_Type']; ?></td></tr>
            <tr><th>Check-in:</th><td><?php echo $reservation['Check_in_Date']; ?></td></tr>
            <tr><th>Check-out:</th><td><?php echo $reservation['Check_out_Date']; ?></td></tr>
            <tr><th>Nights:</th><td><?php echo $reservation['Nights']; ?></td></tr>
            <tr><th>Guests:</th><td><?php echo $reservation['Number_of_Guests']; ?></td></tr>
        </table>
        
        <?php if ($reservation['Employee_Name']): ?>
        <h5>Assigned Staff</h5>
        <p><?php echo $reservation['Employee_Name']; ?></p>
        <?php endif; ?>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-12">
        <h5>Booked Services</h5>
        <?php if ($services_result->num_rows > 0): ?>
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($service = $services_result->fetch_assoc()): 
                    $service_total = $service['Price'] * $service['Quantity'];
                    $services_total += $service_total;
                ?>
                <tr>
                    <td><?php echo $service['Service_Name']; ?></td>
                    <td><?php echo $service['Date']; ?></td>
                    <td><?php echo $service['Quantity']; ?></td>
                    <td>$<?php echo number_format($service['Price'], 2); ?></td>
                    <td>$<?php echo number_format($service_total, 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p class="text-muted">No services booked.</p>
        <?php endif; ?>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-12">
        <h5>Billing Summary</h5>
        <table class="table table-bordered">
            <tr>
                <th>Item</th>
                <th>Amount</th>
            </tr>
            <tr>
                <td>Room (<?php echo $reservation['Nights']; ?> nights @ $<?php echo number_format($reservation['Price'], 2); ?>)</td>
                <td>$<?php echo number_format($room_total, 2); ?></td>
            </tr>
            <?php if ($services_total > 0): ?>
            <tr>
                <td>Services</td>
                <td>$<?php echo number_format($services_total, 2); ?></td>
            </tr>
            <?php endif; ?>
            <tr class="table-active">
                <th>Total</th>
                <th>$<?php echo number_format($room_total + $services_total, 2); ?></th>
            </tr>
        </table>
    </div>
</div>