<?php
include 'db.php';
$msg = "";

// --- HANDLE ADD PAYMENT ---
if(isset($_POST['add_payment'])) {
    $reservation_id = intval($_POST['reservation_id']);
    $amount = floatval($_POST['amount']);
    $method = $_POST['method'];
    $status = $_POST['status'];

    // Check if reservation exists
    $res_check = $conn->prepare("SELECT reservation_id FROM RESERVATIONS WHERE reservation_id=? AND status IN ('Confirmed','Upcoming','Ongoing')");
    $res_check->bind_param("i", $reservation_id);
    $res_check->execute();
    $res_check->store_result();
    if($res_check->num_rows == 0){
        $msg = "<div class='alert alert-danger alert-dismissible fade show'>Error: Selected reservation does not exist.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        // Insert payment with current date
        $stmt = $conn->prepare("INSERT INTO PAYMENTS (reservation_id, amount, payment_date, method, status) VALUES (?, ?, NOW(), ?, ?)");
        $stmt->bind_param("idss", $reservation_id, $amount, $method, $status);
        if($stmt->execute()) {
            $msg = "<div class='alert alert-success alert-dismissible fade show'>
                        Payment added successfully.
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
        } else {
            $msg = "<div class='alert alert-danger alert-dismissible fade show'>
                        Error: " . $conn->error . "
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
        }
        $stmt->close();
    }
    $res_check->close();



}

// --- HANDLE STATUS UPDATE ---
if(isset($_GET['action']) && isset($_GET['id']) && isset($_GET['status'])) {
    $payment_id = intval($_GET['id']);
    $status = $_GET['status'];
    $allowed_statuses = ['Pending', 'Completed', 'Failed'];
    if(in_array($status, $allowed_statuses)) {
        $stmt = $conn->prepare("UPDATE PAYMENTS SET status=? WHERE payment_id=?");
        $stmt->bind_param("si", $status, $payment_id);
        if($stmt->execute()) {
            header("Location: payments.php?msg=updated");
            exit();
        }
        $stmt->close();
    }
}

// --- HANDLE DELETE PAYMENT ---
if(isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM PAYMENTS WHERE payment_id=?");
    $stmt->bind_param("i", $delete_id);
    if($stmt->execute()) {
        header("Location: payments.php?msg=deleted");
        exit();
    }
}

// --- HANDLE MESSAGES ---
if(isset($_GET['msg'])) {
    if($_GET['msg']=='updated') {
        $msg = "<div class='alert alert-success alert-dismissible fade show'>Payment status updated<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } elseif($_GET['msg']=='deleted') {
        $msg = "<div class='alert alert-success alert-dismissible fade show'>Payment deleted successfully<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}

// --- FETCH DATA ---
$sql = "SELECT p.*, g.name AS guest_name
        FROM PAYMENTS p
        LEFT JOIN RESERVATIONS r ON p.reservation_id = r.reservation_id
        LEFT JOIN GUESTS g ON r.guest_id = g.guest_id
        ORDER BY p.payment_date DESC";
$payments_result = $conn->query($sql);

// Fetch only current and upcoming reservations for Add Payment
$reservations_result = $conn->query("
    SELECT r.reservation_id, g.name 
    FROM RESERVATIONS r
    JOIN GUESTS g ON r.guest_id = g.guest_id
    WHERE r.status IN ('Confirmed','Upcoming','Ongoing')
");
$reservations = [];
if($reservations_result) {
    while($r = $reservations_result->fetch_assoc()) $reservations[] = $r;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Payments - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .badge-status { font-size: 0.85rem; }
        .table-hover tbody tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">

        <?php include 'sidebar.php'; ?>

        <div class="col-md-10 p-4" style="height: 100vh; overflow-y: auto;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Payments Dashboard</h2>
                    <p class="text-muted small mb-0">Manage payments for reservations</p>
                </div>
                <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                    <i class="bi bi-plus-lg me-2"></i>Add Payment
                </button>
            </div>

            <?php echo $msg; ?>

            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="px-4 py-3">Payment #</th>
                                <th class="px-4 py-3">Reservation</th>
                                <th class="px-4 py-3">Guest Name</th>
                                <th class="px-4 py-3">Amount</th>
                                <th class="px-4 py-3">Method</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php
                            if ($payments_result && $payments_result->num_rows > 0) {
                                while($row = $payments_result->fetch_assoc()) {
                                    $badge = 'secondary';
                                    if($row['status'] == 'Completed') $badge = 'success';
                                    if($row['status'] == 'Pending') $badge = 'warning text-dark';
                                    if($row['status'] == 'Failed') $badge = 'danger';

                                    echo "<tr>
                                        <td class='px-4'>{$row['payment_id']}</td>
                                        <td class='px-4'>{$row['reservation_id']}</td>
                                        <td class='px-4'>" . htmlspecialchars($row['guest_name']) . "</td>
                                        <td class='px-4'>$" . number_format($row['amount'],2) . "</td>
                                        <td class='px-4'>{$row['method']}</td>
                                        <td class='px-4'><span class='badge bg-$badge badge-status'>{$row['status']}</span></td>
                                        <td class='px-4'>" . date("Y-m-d H:i", strtotime($row['payment_date'])) . "</td>
                                        <td class='px-4 text-end'>
                                            <div class='d-flex justify-content-end gap-2'>
                                                <div class='dropdown'>
                                                    <button class='btn btn-light btn-sm border dropdown-toggle' type='button' data-bs-toggle='dropdown'>Update Status</button>
                                                    <ul class='dropdown-menu'>
                                                        <li><a class='dropdown-item text-success' href='payments.php?id={$row['payment_id']}&status=Completed&action=update'>Completed</a></li>
                                                        <li><a class='dropdown-item text-warning' href='payments.php?id={$row['payment_id']}&status=Pending&action=update'>Pending</a></li>
                                                        <li><a class='dropdown-item text-danger' href='payments.php?id={$row['payment_id']}&status=Failed&action=update'>Failed</a></li>
                                                    </ul>
                                                </div>
                                                <a href='payments.php?delete_id={$row['payment_id']}' onclick='return confirm(\"Are you sure you want to delete this payment?\");' class='btn btn-sm btn-outline-danger'><i class='bi bi-trash3-fill'></i></a>
                                            </div>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8' class='text-center py-4 text-muted'>No payments found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Add Payment Modal -->
<div class="modal fade" id="addPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Reservation</label>
                        <select name="reservation_id" class="form-select" required>
                            <?php if(count($reservations) > 0): ?>
                                <?php foreach($reservations as $r): ?>
                                    <option value="<?php echo $r['reservation_id']; ?>">
                                        <?php echo htmlspecialchars($r['name']) . " (ID: " . $r['reservation_id'] . ")"; ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="">No active reservations</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount ($)</label>
                        <input type="number" name="amount" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select name="method" class="form-select" required>
                            <option value="Cash">Cash</option>
                            <option value="Card">Card</option>
                            <option value="Online">Online</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Pending">Pending</option>
                            <option value="Completed">Completed</option>
                            <option value="Failed">Failed</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_payment" class="btn btn-success">Save Payment</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    if (window.location.hash === "#addPaymentModal") {
        const modal = new bootstrap.Modal(
            document.getElementById("addPaymentModal")
        );
        modal.show();
    }
});
</script>

</body>
</html>
