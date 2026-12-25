<?php
include 'db.php';

// Ensure ID is provided
if (!isset($_GET['id'])) {
    header("Location: room_types.php");
    exit();
}

$type_id = intval($_GET['id']);

// 1. GET TYPE NAME (For display)
$stmt = $conn->prepare("SELECT type_name FROM ROOM_TYPES WHERE type_id = ?");
$stmt->bind_param("i", $type_id);
$stmt->execute();
$stmt->bind_result($type_name);
$stmt->fetch();
$stmt->close();

if(!$type_name) {
    header("Location: room_types.php");
    exit();
}

// 2. CHECK DEPENDENCIES
// We need to check ROOMS (physical rooms) and RESERVATIONS
$count_rooms = 0;
$count_reservations = 0;

// Check Rooms
$stmt = $conn->prepare("SELECT COUNT(*) FROM ROOMS WHERE type_id = ?");
$stmt->bind_param("i", $type_id);
$stmt->execute();
$stmt->bind_result($count_rooms);
$stmt->fetch();
$stmt->close();

// Check Reservations
$stmt = $conn->prepare("SELECT COUNT(*) FROM RESERVATIONS WHERE room_type_id = ?");
$stmt->bind_param("i", $type_id);
$stmt->execute();
$stmt->bind_result($count_reservations);
$stmt->fetch();
$stmt->close();

$total_dependencies = $count_rooms + $count_reservations;

// 3. HANDLE DELETION
if ($total_dependencies == 0 || (isset($_POST['confirm']) && $_POST['confirm'] == 'yes')) {
    
    $conn->begin_transaction();

    try {
        // NUCLEAR OPTION: Disable Foreign Key Checks
        // This allows us to delete the Room Type even if deep records (Payments, Housekeeping) exist.
        // Those records will become 'orphans' (safe for this project).
        $conn->query("SET FOREIGN_KEY_CHECKS=0");

        // Step A: Delete Reservations
        $stmt = $conn->prepare("DELETE FROM RESERVATIONS WHERE room_type_id = ?");
        $stmt->bind_param("i", $type_id);
        $stmt->execute();
        $stmt->close();

        // Step B: Delete Rooms
        $stmt = $conn->prepare("DELETE FROM ROOMS WHERE type_id = ?");
        $stmt->bind_param("i", $type_id);
        $stmt->execute();
        $stmt->close();

        // Step C: Delete the Room Type
        $stmt = $conn->prepare("DELETE FROM ROOM_TYPES WHERE type_id = ?");
        $stmt->bind_param("i", $type_id);
        $stmt->execute();
        $stmt->close();

        // Re-enable Checks
        $conn->query("SET FOREIGN_KEY_CHECKS=1");

        $conn->commit();
        header("Location: room_types.php?msg=deleted");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        $conn->query("SET FOREIGN_KEY_CHECKS=1"); // Ensure we turn it back on
        header("Location: room_types.php?msg=error&details=" . urlencode($e->getMessage()));
        exit();
    }
}

// 4. SHOW WARNING PAGE
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Delete Room Type - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="card shadow-lg border-0 rounded-3" style="max-width: 550px; width: 100%;">
        <div class="card-body p-5 text-center">
            
            <div class="mb-4">
                <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="bi bi-tags-fill fs-1"></i>
                </div>
            </div>

            <h3 class="fw-bold text-dark mb-3">Delete "<?php echo htmlspecialchars($type_name); ?>"?</h3>
            
            <div class="alert alert-danger text-start mb-4">
                <h5 class="alert-heading fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> Force Delete Warning</h5>
                <p class="mb-0 small">This category has linked data. We will <strong>force delete</strong> the following:</p>
            </div>
            
            <ul class="list-group list-group-flush text-start mb-4 bg-light rounded">
                <li class="list-group-item bg-transparent d-flex justify-content-between">
                    <span><i class="bi bi-door-open me-2"></i> Physical Rooms</span>
                    <span class="badge bg-danger rounded-pill"><?php echo $count_rooms; ?></span>
                </li>
                <li class="list-group-item bg-transparent d-flex justify-content-between">
                    <span><i class="bi bi-calendar-check me-2"></i> Reservations</span>
                    <span class="badge bg-danger rounded-pill"><?php echo $count_reservations; ?></span>
                </li>
                <li class="list-group-item bg-transparent text-muted small fst-italic">
                    * Plus any linked payments, housekeeping logs, etc.
                </li>
            </ul>

            <form method="POST" action="">
                <input type="hidden" name="confirm" value="yes">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-danger py-2 fw-bold">
                        Yes, Force Delete Everything
                    </button>
                    <a href="room_types.php" class="btn btn-light py-2">Cancel</a>
                </div>
            </form>
            
        </div>
    </div>

</body>
</html>