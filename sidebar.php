<!-- sidebar.php -->
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block sidebar">
            <div class="position-sticky pt-3">
                <h4 class="text-white text-center mb-4">Hotel SEWANA</h4>
                <ul class="nav flex-column">
                    <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                        <i class="bi bi-house-door"></i> Dashboard</a></li>
                    <li><a href="guests.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'guests.php' ? 'active' : ''; ?>">
                        <i class="bi bi-people"></i> Guests</a></li>
                    <li><a href="rooms.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'rooms.php' ? 'active' : ''; ?>">
                        <i class="bi bi-door-closed"></i> Rooms</a></li>
                    <li><a href="reservations.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'reservations.php' ? 'active' : ''; ?>">
                        <i class="bi bi-calendar-check"></i> Reservations</a></li>
                    <li><a href="services.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>">
                        <i class="bi bi-tools"></i> Services</a></li>
                    <li><a href="employees.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'employees.php' ? 'active' : ''; ?>">
                        <i class="bi bi-person-badge"></i> Employees</a></li>
                    <li><a href="reports.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
                        <i class="bi bi-bar-chart"></i> Reports</a></li>
                </ul>
            </div>
        </nav>