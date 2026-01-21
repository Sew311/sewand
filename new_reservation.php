<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Reservation - Hotel SEWANA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="col-md-10 ms-sm-auto px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">New Reservation</h1>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="process_reservation.php" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Guest</label>
                            <select name="guest_id" class="form-control" required>
                                <option value="">Select Guest</option>
                                <?php
                                $guests = $conn->query("SELECT * FROM GUEST ORDER BY Last_Name, First_Name");
                                while ($guest = $guests->fetch_assoc()) {
                                    echo "<option value='{$guest['Guest_ID']}'>{$guest['First_Name']} {$guest['Last_Name']} ({$guest['Email']})</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Room Type</label>
                            <select name="room_type" class="form-control" id="roomTypeSelect" required>
                                <option value="">Select Room Type</option>
                                <?php
                                $room_types = $conn->query("SELECT * FROM ROOM_TYPE");
                                while ($type = $room_types->fetch_assoc()) {
                                    echo "<option value='{$type['Room_Type_ID']}' data-price='{$type['Price']}'>
                                            {$type['Room_Type']} - \${$type['Price']}/night
                                          </option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Check-in Date</label>
                            <input type="date" name="check_in" class="form-control" id="checkInDate" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Check-out Date</label>
                            <input type="date" name="check_out" class="form-control" id="checkOutDate" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Available Rooms</label>
                            <select name="room_id" class="form-control" id="roomSelect" required>
                                <option value="">Select Room</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Number of Guests</label>
                            <input type="number" name="num_guests" class="form-control" min="1" max="4" value="1">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Assigned Employee</label>
                            <select name="employee_id" class="form-control">
                                <option value="">Select Employee</option>
                                <?php
                                $employees = $conn->query("SELECT * FROM EMPLOYEE WHERE Status = 'Active'");
                                while ($emp = $employees->fetch_assoc()) {
                                    echo "<option value='{$emp['Employee_ID']}'>{$emp['Employee_Name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Booking Status</label>
                            <select name="status" class="form-control">
                                <option value="Confirmed">Confirmed</option>
                                <option value="Pending">Pending</option>
                            </select>
                        </div>
                    </div>

                    <!-- Services Selection -->
                    <div class="mb-3">
                        <label>Additional Services</label>
                        <div class="row">
                            <?php
                            $services = $conn->query("SELECT * FROM SERVICE");
                            while ($service = $services->fetch_assoc()) {
                                echo "
                                <div class='col-md-3 mb-2'>
                                    <div class='form-check'>
                                        <input class='form-check-input service-checkbox' type='checkbox' 
                                               name='services[]' value='{$service['Service_ID']}' 
                                               data-price='{$service['Price']}'>
                                        <label class='form-check-label'>
                                            {$service['Service_Name']} (\${$service['Price']})
                                        </label>
                                    </div>
                                </div>";
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Price Summary -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5>Price Summary</h5>
                        </div>
                        <div class="card-body">
                            <p>Room Price: $<span id="roomPrice">0.00</span>/night</p>
                            <p>Services: $<span id="servicesPrice">0.00</span></p>
                            <p>Total Estimate: $<span id="totalPrice">0.00</span></p>
                            <p id="nightsCount">Nights: 0</p>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Create Reservation</button>
                    <a href="reservations.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
    // Date pickers
    flatpickr("#checkInDate", {
        minDate: "today",
        onChange: function(selectedDates, dateStr) {
            updateRooms();
            calculatePrice();
        }
    });
    
    flatpickr("#checkOutDate", {
        minDate: "today",
        onChange: function(selectedDates, dateStr) {
            updateRooms();
            calculatePrice();
        }
    });

    // Update available rooms based on selection
    document.getElementById('roomTypeSelect').addEventListener('change', updateRooms);
    document.getElementById('checkInDate').addEventListener('change', updateRooms);
    document.getElementById('checkOutDate').addEventListener('change', updateRooms);

    function updateRooms() {
        const roomType = document.getElementById('roomTypeSelect').value;
        const checkIn = document.getElementById('checkInDate').value;
        const checkOut = document.getElementById('checkOutDate').value;
        
        if (roomType && checkIn && checkOut) {
            // AJAX call to get available rooms
            fetch(`get_available_rooms.php?room_type=${roomType}&check_in=${checkIn}&check_out=${checkOut}`)
                .then(response => response.json())
                .then(data => {
                    const roomSelect = document.getElementById('roomSelect');
                    roomSelect.innerHTML = '<option value="">Select Room</option>';
                    
                    data.forEach(room => {
                        const option = document.createElement('option');
                        option.value = room.Room_ID;
                        option.textContent = `Room ${room.Room_Number} (${room.Room_Status})`;
                        roomSelect.appendChild(option);
                    });
                });
        }
    }

    // Price calculation
    document.getElementById('roomTypeSelect').addEventListener('change', calculatePrice);
    document.querySelectorAll('.service-checkbox').forEach(cb => {
        cb.addEventListener('change', calculatePrice);
    });

    function calculatePrice() {
        const roomTypeSelect = document.getElementById('roomTypeSelect');
        const selectedOption = roomTypeSelect.options[roomTypeSelect.selectedIndex];
        const roomPrice = selectedOption ? parseFloat(selectedOption.dataset.price) || 0 : 0;
        
        const checkIn = new Date(document.getElementById('checkInDate').value);
        const checkOut = new Date(document.getElementById('checkOutDate').value);
        const nights = checkIn && checkOut ? Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24)) : 0;
        
        let servicesPrice = 0;
        document.querySelectorAll('.service-checkbox:checked').forEach(cb => {
            servicesPrice += parseFloat(cb.dataset.price);
        });
        
        const totalPrice = (roomPrice * nights) + servicesPrice;
        
        document.getElementById('roomPrice').textContent = roomPrice.toFixed(2);
        document.getElementById('servicesPrice').textContent = servicesPrice.toFixed(2);
        document.getElementById('totalPrice').textContent = totalPrice.toFixed(2);
        document.getElementById('nightsCount').textContent = `Nights: ${nights}`;
    }
    </script>
</body>
</html>