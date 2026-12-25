<?php
include 'db.php';
$msg = "";

// --- HANDLE STATUS UPDATE ---
if(isset($_GET['action']) && isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];

    $allowed_statuses = ['Available', 'Occupied', 'Cleaning', 'Maintenance'];
    if(in_array($status, $allowed_statuses)) {
        $stmt = $conn->prepare("UPDATE ROOMS SET status = ? WHERE room_id = ?");
        $stmt->bind_param("si", $status, $id);
        if($stmt->execute()) {
            header("Location: housekeeping.php?msg=updated");
            exit();
        }
        $stmt->close();
    }
}

// --- HANDLE ASSIGN STAFF ---
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['room_id'], $_POST['staff_id'])) {
    $room_id = intval($_POST['room_id']);
    $staff_id = intval($_POST['staff_id']);

    $stmt = $conn->prepare("UPDATE ROOMS SET assigned_staff = ? WHERE room_id = ?");
    $stmt->bind_param("ii", $staff_id, $room_id);
    if($stmt->execute()) {
        header("Location: housekeeping.php?msg=assigned");
        exit();
    }
    $stmt->close();
}

// --- HANDLE UNASSIGN STAFF ---
if(isset($_GET['action']) && $_GET['action'] == 'unassign' && isset($_GET['id'])) {
    $room_id = intval($_GET['id']);

    $stmt = $conn->prepare("UPDATE ROOMS SET assigned_staff = NULL WHERE room_id = ?");
    $stmt->bind_param("i", $room_id);
    if($stmt->execute()) {
        header("Location: housekeeping.php?msg=unassigned");
        exit();
    }
    $stmt->close();
}

// --- HANDLE MESSAGES ---
if(isset($_GET['msg'])) {
    switch($_GET['msg']) {
        case 'updated':
            $msg = "<div class='alert alert-success alert-dismissible fade show'>
                        <i class='bi bi-check-circle-fill me-2'></i> Room status updated successfully.
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
            break;
        case 'assigned':
            $msg = "<div class='alert alert-success alert-dismissible fade show'>
                        <i class='bi bi-check-circle-fill me-2'></i> Staff assigned successfully.
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
            break;
        case 'unassigned':
            $msg = "<div class='alert alert-success alert-dismissible fade show'>
                        <i class='bi bi-check-circle-fill me-2'></i> Staff unassigned successfully.
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
            break;
    }
}

// --- FETCH DATA ---
// Rooms with assigned staff names
$sql = "SELECT r.*, rt.type_name, s.name AS staff_name
        FROM ROOMS r
        LEFT JOIN ROOM_TYPES rt ON r.type_id = rt.type_id
        LEFT JOIN STAFF s ON r.assigned_staff = s.staff_id
        ORDER BY r.floor ASC, r.room_number ASC";
$rooms_result = $conn->query($sql);

// Housekeeping staff
$staff_result = $conn->query("SELECT * FROM STAFF WHERE position='Maid'");
$staff = [];
if($staff_result) {
    while($s = $staff_result->fetch_assoc()) $staff[] = $s;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Housekeeping - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .status-btn { font-size: 0.8rem; }
        .badge-status { min-width: 90px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">

        <?php include 'sidebar.php'; ?>

        <div class="col-md-10 p-4" style="height: 100vh; overflow-y: auto;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Housekeeping Dashboard</h2>
                    <p class="text-muted small mb-0">Track cleaning, maintenance, and staff assignment</p>
                </div>
            </div>

            <?php echo $msg; ?>

            <!-- HOUSEKEEPING TABLE -->
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="px-4 py-3">Room #</th>
                                <th class="px-4 py-3">Type</th>
                                <th class="px-4 py-3">Floor</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Assigned Staff</th>
                                <th class="px-4 py-3 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php
                            if ($rooms_result && $rooms_result->num_rows > 0) {
                                while($row = $rooms_result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td class='px-4 fw-bold text-dark fs-5'>" . htmlspecialchars($row['room_number']) . "</td>";
                                    echo "<td class='px-4 text-muted'>" . htmlspecialchars($row['type_name'] ?? 'Unknown') . "</td>";
                                    echo "<td class='px-4 text-muted'>" . $row['floor'] . "</td>";

                                    // Status badge
                                    $badge = 'secondary';
                                    if($row['status'] == 'Available') $badge = 'success';
                                    if($row['status'] == 'Occupied') $badge = 'danger';
                                    if($row['status'] == 'Cleaning') $badge = 'info text-dark';
                                    if($row['status'] == 'Maintenance') $badge = 'warning text-dark';

                                    echo "<td class='px-4'><span class='badge bg-$badge rounded-pill px-3 badge-status'>" . $row['status'] . "</span></td>";

                                    // Assigned staff
                                    echo "<td class='px-4'>" . ($row['staff_name'] ?? '-') . "</td>";

                                    // Actions
                                    echo "<td class='px-4 text-end'>
                                            <div class='d-flex justify-content-end gap-2'>
                                                <div class='dropdown'>
                                                    <button class='btn btn-light btn-sm border dropdown-toggle' type='button' data-bs-toggle='dropdown'>
                                                        Update Status
                                                    </button>
                                                    <ul class='dropdown-menu'>
                                                        <li><a class='dropdown-item text-success' href='housekeeping.php?id=" . $row['room_id'] . "&status=Available&action=update'><i class='bi bi-check-circle me-2'></i>Available</a></li>
                                                        <li><a class='dropdown-item text-danger' href='housekeeping.php?id=" . $row['room_id'] . "&status=Occupied&action=update'><i class='bi bi-slash-circle me-2'></i>Occupied</a></li>
                                                        <li><a class='dropdown-item text-info' href='housekeeping.php?id=" . $row['room_id'] . "&status=Cleaning&action=update'><i class='bi bi-bucket me-2'></i>Cleaning</a></li>
                                                        <li><a class='dropdown-item text-warning' href='housekeeping.php?id=" . $row['room_id'] . "&status=Maintenance&action=update'><i class='bi bi-tools me-2'></i>Maintenance</a></li>
                                                    </ul>
                                                </div>
                                                <button class='btn btn-sm btn-outline-primary' data-bs-toggle='modal' data-bs-target='#assignStaffModal' data-room='" . $row['room_id'] . "'>
                                                    <i class='bi bi-person-plus-fill'></i>
                                                </button>";
                                    if($row['assigned_staff']) {
                                        echo "<a href='housekeeping.php?action=unassign&id=" . $row['room_id'] . "' class='btn btn-sm btn-outline-secondary' title='Unassign Staff' 
                                              onclick='return confirm(\"Unassign staff from Room " . $row['room_number'] . "?\");'>
                                              <i class='bi bi-person-x-fill'></i></a>";
                                    }
                                    echo "</div></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center py-4 text-muted'>No rooms found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Assign Staff Modal -->
<div class="modal fade" id="assignStaffModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Assign Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="room_id" id="modalRoomId">
                    <div class="mb-3">
                        <label class="form-label">Housekeeping Staff</label>
                        <select name="staff_id" class="form-select" required>
                            <?php foreach($staff as $s): ?>
                                <option value="<?php echo $s['staff_id']; ?>">
                                    <?php echo htmlspecialchars($s['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Assign Staff</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var assignModal = document.getElementById('assignStaffModal');
    assignModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var roomId = button.getAttribute('data-room');
        assignModal.querySelector('#modalRoomId').value = roomId;
    });
</script>
</body>
</html>
