<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Management - Hotel SEWANA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .room-status-available { background-color: #d4edda; }
        .room-status-occupied { background-color: #f8d7da; }
        .room-status-maintenance { background-color: #fff3cd; }
        .room-status-reserved { background-color: #d1ecf1; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <main class="col-md-10 ms-sm-auto px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Room Management</h1>
            <div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                    <i class="bi bi-plus-circle"></i> Add New Room
                </button>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addRoomTypeModal">
                    <i class="bi bi-building"></i> Add Room Type
                </button>
            </div>
        </div>

        <!-- Room Type Cards -->
        <div class="row mb-4">
            <?php
            $room_types = $conn->query("SELECT rt.*, COUNT(r.Room_ID) as room_count 
                                        FROM ROOM_TYPE rt 
                                        LEFT JOIN ROOM r ON rt.Room_Type_ID = r.Room_Type_ID 
                                        GROUP BY rt.Room_Type_ID");
            
            while ($type = $room_types->fetch_assoc()) {
                $available = $conn->query("SELECT COUNT(*) as count FROM ROOM 
                                          WHERE Room_Type_ID = {$type['Room_Type_ID']} 
                                          AND Room_Status = 'Available'")->fetch_assoc();
                
                echo "
                <div class='col-md-4 mb-3'>
                    <div class='card'>
                        <div class='card-header bg-primary text-white'>
                            <h5 class='mb-0'>{$type['Room_Type']}</h5>
                        </div>
                        <div class='card-body'>
                            <p><strong>Price:</strong> \${$type['Price']}/night</p>
                            <p><strong>Bed Type:</strong> {$type['Bed_Type']}</p>
                            <p><strong>Description:</strong> {$type['Description']}</p>
                            <p><strong>Total Rooms:</strong> {$type['room_count']}</p>
                            <p><strong>Available:</strong> {$available['count']}</p>
                            <div class='d-flex justify-content-between'>
                                <button class='btn btn-sm btn-warning' onclick='editRoomType({$type['Room_Type_ID']})'>
                                    <i class='bi bi-pencil'></i> Edit
                                </button>
                                <button class='btn btn-sm btn-danger' onclick='deleteRoomType({$type['Room_Type_ID']})'>
                                    <i class='bi bi-trash'></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>";
            }
            ?>
        </div>

        <!-- Rooms Table -->
        <div class="card">
            <div class="card-header">
                <h5>All Rooms</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Room ID</th>
                                <th>Room Number</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Price/Night</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("
                                SELECT r.*, rt.Room_Type, rt.Price 
                                FROM ROOM r
                                JOIN ROOM_TYPE rt ON r.Room_Type_ID = rt.Room_Type_ID
                                ORDER BY r.Room_Number
                            ");
                            
                            while ($row = $result->fetch_assoc()) {
                                $status_class = 'room-status-' . strtolower($row['Room_Status']);
                                $status_badge = '';
                                switch($row['Room_Status']) {
                                    case 'Available': $status_badge = 'success'; break;
                                    case 'Occupied': $status_badge = 'danger'; break;
                                    case 'Maintenance': $status_badge = 'warning'; break;
                                    case 'Reserved': $status_badge = 'info'; break;
                                }
                                
                                echo "<tr class='$status_class'>
                                    <td>{$row['Room_ID']}</td>
                                    <td><strong>{$row['Room_Number']}</strong></td>
                                    <td>{$row['Room_Type']}</td>
                                    <td><span class='badge bg-$status_badge'>{$row['Room_Status']}</span></td>
                                    <td>\${$row['Price']}</td>
                                    <td>
                                        <div class='btn-group'>
                                            <button class='btn btn-sm btn-warning' onclick='editRoom({$row['Room_ID']})'>
                                                <i class='bi bi-pencil'></i>
                                            </button>
                                            <button class='btn btn-sm btn-info' onclick='changeStatus({$row['Room_ID']})'>
                                                <i class='bi bi-arrow-repeat'></i>
                                            </button>
                                            <button class='btn btn-sm btn-danger' onclick='deleteRoom({$row['Room_ID']})'>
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

    <!-- Add Room Modal -->
    <div class="modal fade" id="addRoomModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Room</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="process_room.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_room">
                        <div class="mb-3">
                            <label>Room Number</label>
                            <input type="text" name="room_number" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Room Type</label>
                            <select name="room_type_id" class="form-control" required>
                                <?php
                                $types = $conn->query("SELECT * FROM ROOM_TYPE");
                                while ($type = $types->fetch_assoc()) {
                                    echo "<option value='{$type['Room_Type_ID']}'>{$type['Room_Type']} (\${$type['Price']})</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Initial Status</label>
                            <select name="room_status" class="form-control">
                                <option value="Available">Available</option>
                                <option value="Maintenance">Maintenance</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Room</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Room Type Modal -->
    <div class="modal fade" id="addRoomTypeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Room Type</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="process_room.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_room_type">
                        <div class="mb-3">
                            <label>Room Type Name</label>
                            <input type="text" name="room_type" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Price per Night ($)</label>
                                <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Bed Type</label>
                                <select name="bed_type" class="form-control">
                                    <option value="Single">Single</option>
                                    <option value="Double">Double</option>
                                    <option value="Queen">Queen</option>
                                    <option value="King">King</option>
                                    <option value="Twin">Twin</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Room Type</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function editRoom(id) {
        // Load room data and show edit modal
        window.location.href = 'edit_room.php?id=' + id;
    }
    
    function editRoomType(id) {
        // Load room type data and show edit modal
        window.location.href = 'edit_room_type.php?id=' + id;
    }
    
    function changeStatus(id) {
        const newStatus = prompt('Enter new status (Available, Occupied, Maintenance, Reserved):');
        if (newStatus) {
            window.location.href = 'process_room.php?action=change_status&id=' + id + '&status=' + newStatus;
        }
    }
    
    function deleteRoom(id) {
        if (confirm('Are you sure you want to delete this room?')) {
            window.location.href = 'process_room.php?action=delete_room&id=' + id;
        }
    }
    
    function deleteRoomType(id) {
        if (confirm('Are you sure you want to delete this room type? This will also delete all rooms of this type.')) {
            window.location.href = 'process_room.php?action=delete_room_type&id=' + id;
        }
    }
    </script>
</body>
</html>