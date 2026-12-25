<?php
include 'db.php';
$msg = "";

// --- ADD STAFF ---
if(isset($_POST['add_staff'])) {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $phone = $_POST['phone'];

    $stmt = $conn->prepare("INSERT INTO STAFF (name, position, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $position, $phone);
    if($stmt->execute()) {
        $msg = "<div class='alert alert-success alert-dismissible fade show'>
                    <i class='bi bi-check-circle-fill me-2'></i> Staff member <strong>".htmlspecialchars($name)."</strong> added successfully.
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    } else {
        $msg = "<div class='alert alert-danger alert-dismissible fade show'>
                    <i class='bi bi-exclamation-triangle-fill me-2'></i> Error: ".$conn->error."
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    }
    $stmt->close();
}

// --- DELETE STAFF ---
if(isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM STAFF WHERE staff_id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) {
        header("Location: staff.php?msg=deleted");
        exit();
    } else {
        $msg = "<div class='alert alert-danger alert-dismissible fade show'>
                    <i class='bi bi-exclamation-triangle-fill me-2'></i> Error deleting staff: ".$conn->error."
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    }
    $stmt->close();
}

// --- HANDLE MESSAGES ---
if(isset($_GET['msg'])) {
    if($_GET['msg'] == 'deleted') {
        $msg = "<div class='alert alert-success alert-dismissible fade show'>
                    <i class='bi bi-trash3-fill me-2'></i> Staff deleted successfully.
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    }
}

// --- FETCH STAFF DATA ---
$staff_result = $conn->query("SELECT * FROM STAFF ORDER BY position ASC, name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Staff Management - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .btn-status { min-width: 120px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">

        <?php include 'sidebar.php'; ?>

        <div class="col-md-10 p-4" style="height: 100vh; overflow-y: auto;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Staff Management</h2>
                    <p class="text-muted small mb-0">Manage housekeeping and other staff members</p>
                </div>
                <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                    <i class="bi bi-plus-lg me-2"></i>Add New Staff
                </button>
            </div>

            <?php echo $msg; ?>

            <!-- STAFF TABLE -->
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Position</th>
                                <th class="px-4 py-3">Phone</th>
                                <th class="px-4 py-3 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php
                            if($staff_result && $staff_result->num_rows > 0) {
                                while($s = $staff_result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td class='px-4'>" . htmlspecialchars($s['name']) . "</td>";
                                    echo "<td class='px-4'>" . htmlspecialchars($s['position']) . "</td>";
                                    echo "<td class='px-4'>" . htmlspecialchars($s['phone']) . "</td>";
                                    echo "<td class='px-4 text-end'>
                                            <a href='staff.php?delete_id=" . $s['staff_id'] . "' class='btn btn-sm btn-outline-danger' title='Delete Staff' 
                                               onclick='return confirm(\"Are you sure you want to delete " . htmlspecialchars($s['name']) . "?\");'>
                                               <i class='bi bi-trash3-fill'></i></a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center py-4 text-muted'>No staff found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Add Staff Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add New Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Position</label>
                        <select name="position" class="form-select" required>
                            <option value="Maid">Maid</option>
                            <option value="Receptionist">Receptionist</option>
                            <option value="Manager">Manager</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_staff" class="btn btn-success">Add Staff</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
