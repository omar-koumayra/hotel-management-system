<?php
include 'db.php';
$msg = "";

/* ---------- UPDATE ROOM STATUS ---------- */
if (isset($_GET['action'], $_GET['id'], $_GET['status']) && $_GET['action'] === 'update') {
    $id = (int) $_GET['id'];
    $status = $_GET['status'];

    $allowed = ['Available','Occupied','Maintenance','Cleaning'];
    if (in_array($status, $allowed)) {
        $stmt = $conn->prepare("UPDATE ROOMS SET STATUS=? WHERE room_id=?");
        $stmt->bind_param("si", $status, $id);
        if ($stmt->execute()) {
            header("Location: rooms.php?msg=updated");
            exit();
        }
        $stmt->close();
    }
}

/* ---------- MESSAGES ---------- */
if (isset($_GET['msg'])) {
    if ($_GET['msg']=="updated") {
        $msg = "<div class='alert alert-success alert-dismissible fade show'>
                    <i class='bi bi-check-circle-fill me-2'></i> Room status updated
                    <button class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    } elseif ($_GET['msg']=="added") {
        $msg = "<div class='alert alert-success alert-dismissible fade show'>
                    <i class='bi bi-check-circle-fill me-2'></i> Room added successfully
                    <button class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    } elseif ($_GET['msg']=="error") {
        $msg = "<div class='alert alert-danger alert-dismissible fade show'>
                    <i class='bi bi-exclamation-triangle-fill me-2'></i> " . htmlspecialchars($_GET['details'] ?? 'Something went wrong') . "
                    <button class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    } elseif ($_GET['msg']=="deleted") {
        $msg = "<div class='alert alert-success alert-dismissible fade show'>
                    <i class='bi bi-check-circle-fill me-2'></i> Room deleted successfully
                    <button class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    }
}

/* ---------- DATA ---------- */
$types = [];
$types_result = $conn->query("SELECT * FROM ROOM_TYPES");
while ($t = $types_result->fetch_assoc()) $types[] = $t;

$sql = "SELECT r.*, rt.type_name 
        FROM ROOMS r 
        LEFT JOIN ROOM_TYPES rt ON r.type_id = rt.type_id
        ORDER BY r.floor, r.room_number";
$rooms_result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Rooms – HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background:#f5f7fa; font-family: 'Inter', sans-serif; }
.main-content { padding: 24px; }
.page-header { background:white; padding:32px; border-radius:16px; box-shadow:0 1px 3px rgba(0,0,0,0.05); margin-bottom:24px; }
.btn-new { background:linear-gradient(135deg,#a78bfa,#8b5cf6); color:white; border:none; padding:12px 24px; border-radius:12px; font-weight:600; box-shadow:0 6px 18px rgba(139,92,246,.35); }
.btn-new:hover { transform:translateY(-1px); }
.data-card { background:white; border-radius:16px; border:1px solid #e5eaf0; overflow:hidden; }
.table-modern thead { background:#f8fafc; text-transform:uppercase; font-size:.75rem; color:#64748b; }
.table-modern th, .table-modern td { padding:18px 32px; }
.table-modern tbody tr:hover { background:#fafbfc; }
.btn-action { width:40px; height:40px; border-radius:10px; border:2px solid #e2e8f0; background:white; display:flex; align-items:center; justify-content:center; color:#64748b; }
.btn-action:hover { background:#f3e8ff; color:#7c3aed; border-color:#7c3aed; }
</style>
</head>
<body>

<div class="container-fluid">
    <div class="row g-0">
        <!-- SIDEBAR -->
        <?php include 'sidebar.php'; ?>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 main-content">

            <div class="page-header d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-1">Room Management</h3>
                    <p class="text-muted mb-0">Manage hotel rooms & status</p>
                </div>
                <button class="btn-new" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                    <i class="bi bi-plus-lg"></i> Add Room
                </button>
            </div>

            <?= $msg ?>

            <div class="data-card">
                <div class="table-responsive">
                    <table class="table table-modern mb-0">
                        <thead>
                        <tr>
                            <th>Room</th>
                            <th>Type</th>
                            <th>Floor</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if ($rooms_result->num_rows): while ($r = $rooms_result->fetch_assoc()):
                            $color='secondary';
                            if ($r['status']=='Available') $color='success';
                            if ($r['status']=='Occupied') $color='danger';
                            if ($r['status']=='Cleaning') $color='info';
                            if ($r['status']=='Maintenance') $color='warning text-dark';
                        ?>
                        <tr>
                            <td>#<?= $r['room_number'] ?></td>
                            <td><?= htmlspecialchars($r['type_name']) ?></td>
                            <td><?= $r['floor'] ?></td>
                            <td><span class="badge rounded-pill bg-<?= $color ?> px-3"><?= $r['status'] ?></span></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">Status</button>
                                        <ul class="dropdown-menu">
                                            <?php foreach(['Available','Occupied','Cleaning','Maintenance'] as $s): ?>
                                                <li>
                                                    <a class="dropdown-item"
                                                       href="rooms.php?action=update&id=<?= $r['room_id'] ?>&status=<?= $s ?>">
                                                       <?= $s ?>
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>

                                    <a href="delete_room.php?id=<?= $r['room_id'] ?>"
                                       class="btn-action"
                                       onclick="return confirm('Delete room <?= $r['room_number'] ?>?')">
                                        <i class="bi bi-trash3-fill"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">No rooms found</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ADD ROOM MODAL -->
<div class="modal fade" id="addRoomModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="add_room.php" method="post">
                <div class="modal-header">
                    <h5 class="fw-bold">Add Room</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input name="room_number" class="form-control mb-3" placeholder="Room Number" required>
                    <input name="floor" type="number" class="form-control mb-3" placeholder="Floor" required>

                    <select name="type_id" class="form-control mb-3" required>
                        <option value="">Select Room Type</option>
                        <?php foreach($types as $t): ?>
                            <option value="<?= $t['type_id'] ?>"><?= htmlspecialchars($t['type_name']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select name="status" class="form-control mb-3" required>
                        <option value="">Select Status</option>
                        <?php foreach(['Available','Occupied','Cleaning','Maintenance'] as $s): ?>
                            <option value="<?= $s ?>"><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_room" class="btn-new">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
