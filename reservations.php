<?php 
include 'db.php'; 
$msg = "";

// Handle Messages (Success/Error)
if(isset($_GET['msg'])) {
    if($_GET['msg']=='deleted') {
        $msg = "<div class='alert alert-success alert-dismissible fade show border-0 shadow-sm'>
                    <i class='bi bi-check-circle-fill me-2'></i>Reservation deleted successfully. 
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    }
    if($_GET['msg']=='error') {
        $msg = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'>
                    <i class='bi bi-exclamation-triangle-fill me-2'></i>Error deleting reservation. 
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    }
}

// Build SQL query with search filters - Simple version
$sql = "SELECT r.reservation_id, g.name, rt.type_name, r.check_in_date, r.check_out_date, r.total_amount, r.status
        FROM reservations r
        JOIN guests g ON r.guest_id = g.guest_id
        JOIN room_types rt ON r.room_type_id = rt.type_id
        WHERE 1=1";

// Search by name
if(isset($_GET['search_name']) && trim($_GET['search_name']) != '') {
    $search_name = $conn->real_escape_string(trim($_GET['search_name']));
    $sql .= " AND g.name LIKE '%" . $search_name . "%'";
}

// Filter by arrival date
if(isset($_GET['arrival_date']) && trim($_GET['arrival_date']) != '') {
    $arrival_date = $conn->real_escape_string(trim($_GET['arrival_date']));
    $sql .= " AND r.check_in_date = '" . $arrival_date . "'";
}

// Filter by status
if(isset($_GET['status']) && trim($_GET['status']) != '') {
    $status = $conn->real_escape_string(trim($_GET['status']));
    $sql .= " AND r.status = '" . $status . "'";
}

$sql .= " ORDER BY r.reservation_id DESC";

// Execute query
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { 
            background: #f5f7fa;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        /* CONTENT AREA */
        .content-area {
            padding: 32px 40px;
        }

        .page-header {
            background: white;
            padding: 32px 40px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin: -20px -20px 32px -20px;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1a1f37;
            margin: 0;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 0.95rem;
            margin-top: 4px;
            margin-bottom: 0;
        }

        .btn-new {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border: none;
            color: white;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-new:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
            color: white;
        }

        .btn-export {
            background: white;
            border: 2px solid #e2e8f0;
            color: #64748b;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-export:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #1a1f37;
        }

        /* SEARCH FILTERS */
        .search-filters-card {
            background: white;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
            margin-bottom: 24px;
        }

        .filter-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a1f37;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-title i {
            color: #4f46e5;
        }

        .search-input {
            height: 48px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0 16px;
            font-size: 0.95rem;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .search-input:focus {
            outline: none;
            border-color: #4f46e5;
            background: white;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .search-input::placeholder {
            color: #94a3b8;
        }

        .select-input {
            height: 48px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0 16px;
            font-size: 0.95rem;
            transition: all 0.3s;
            background: #f8fafc;
            cursor: pointer;
        }

        .select-input:focus {
            outline: none;
            border-color: #4f46e5;
            background: white;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .btn-search {
            height: 48px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border: none;
            color: white;
            padding: 0 32px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .btn-search:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }

        .btn-clear {
            height: 48px;
            background: white;
            border: 2px solid #e2e8f0;
            color: #64748b;
            padding: 0 24px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-clear:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #1a1f37;
        }

        .data-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        /* TABLE STYLES */
        .table-modern {
            margin: 0;
            width: 100%;
        }

        .table-modern thead th {
            background: #f8fafc;
            border: none;
            padding: 18px 32px;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            white-space: nowrap;
        }

        .table-modern tbody td {
            padding: 24px 32px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }

        .table-modern tbody tr {
            transition: all 0.2s;
        }

        .table-modern tbody tr:hover {
            background: #fafbfc;
        }

        .table-modern tbody tr:last-child td {
            border-bottom: none;
        }

        .reservation-id {
            font-weight: 700;
            color: #4f46e5;
            font-size: 0.95rem;
        }

        .guest-name {
            font-weight: 600;
            color: #1a1f37;
            font-size: 0.95rem;
        }

        .room-type {
            color: #64748b;
            font-size: 0.9rem;
        }

        .date-range {
            font-size: 0.9rem;
        }

        .date-from {
            color: #1a1f37;
            display: block;
        }

        .date-to {
            color: #94a3b8;
            font-size: 0.85rem;
            display: block;
        }

        .amount {
            font-weight: 700;
            color: #1a1f37;
            font-size: 1rem;
        }

        /* BADGES */
        .badge-modern {
            padding: 6px 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.75rem;
            letter-spacing: 0.025em;
            display: inline-block;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-info {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-secondary {
            background: #f1f5f9;
            color: #475569;
        }

        /* ACTION BUTTON */
        .btn-delete {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 2px solid #fee2e2;
            background: white;
            color: #ef4444;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-delete:hover {
            background: #fee2e2;
            border-color: #fecaca;
            color: #dc2626;
            transform: scale(1.1);
        }

        /* ALERTS */
        .alert {
            border-radius: 12px;
            padding: 16px 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .alert i {
            font-size: 1.2rem;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }

        .empty-state i {
            font-size: 4rem;
            color: #cbd5e1;
            margin-bottom: 20px;
        }

        .empty-state-text {
            color: #64748b;
            font-size: 1.1rem;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .search-filters-card, .data-card {
            animation: fadeIn 0.5s ease-out;
        }

        .data-card {
            animation-delay: 0.1s;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <!-- Include Original Sidebar -->
        <?php include 'sidebar.php'; ?>

        <div class="col-md-10 p-4" style="height: 100vh; overflow-y: auto;">
            
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Reservation History</h2>
                    <p class="text-muted small mb-0">View all past and upcoming bookings</p>
                </div>
                <div>
                    <a href="add_reservation.php" class="btn btn-new me-2">
                        <i class="bi bi-plus-lg"></i> New Reservation
                    </a>
                    <button class="btn btn-export">
                        <i class="bi bi-download"></i> Export
                    </button>
                </div>
            </div>

            <?php echo $msg; ?>

            <!-- SEARCH FILTERS -->
            <div class="search-filters-card">
                <h3 class="filter-title">
                    <i class="bi bi-funnel"></i>
                    Search & Filter Reservations
                </h3>
                <form method="GET" action="reservations.php">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold mb-2">GUEST NAME</label>
                            <input type="text" 
                                   name="search_name" 
                                   class="form-control search-input" 
                                   placeholder="Search by guest name..." 
                                   value="<?php echo isset($_GET['search_name']) ? htmlspecialchars($_GET['search_name']) : ''; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold mb-2">ARRIVAL DATE</label>
                            <input type="date" 
                                   name="arrival_date" 
                                   class="form-control search-input" 
                                   value="<?php echo isset($_GET['arrival_date']) ? htmlspecialchars($_GET['arrival_date']) : ''; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold mb-2">STATUS</label>
                            <select name="status" class="form-select select-input">
                                <option value="">All Statuses</option>
                                <option value="Confirmed" <?php echo (isset($_GET['status']) && $_GET['status']=='Confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="Pending" <?php echo (isset($_GET['status']) && $_GET['status']=='Pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="Cancelled" <?php echo (isset($_GET['status']) && $_GET['status']=='Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                <option value="Completed" <?php echo (isset($_GET['status']) && $_GET['status']=='Completed') ? 'selected' : ''; ?>>Completed</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn-search flex-grow-1">
                                    <i class="bi bi-search me-2"></i>Search
                                </button>
                                <a href="reservations.php" class="btn-clear" title="Clear filters">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- RESULTS TABLE -->
            <div class="data-card">
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Res ID</th>
                                <th>Guest Name</th>
                                <th>Room Type</th>
                                <th>Stay Duration</th>
                                <th>Total Cost</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query($sql);

                            if ($result && $result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td><span class='reservation-id'>RES-" . $row['reservation_id'] . "</span></td>";
                                    echo "<td><span class='guest-name'>" . htmlspecialchars($row['name']) . "</span></td>"; 
                                    echo "<td><span class='room-type'>" . $row['type_name'] . "</span></td>";
                                    echo "<td>
                                            <div class='date-range'>
                                                <span class='date-from'>" . date('M d, Y', strtotime($row['check_in_date'])) . "</span>
                                                <span class='date-to'>to " . date('M d, Y', strtotime($row['check_out_date'])) . "</span>
                                            </div>
                                          </td>";
                                    echo "<td><span class='amount'>$" . number_format($row['total_amount'], 2) . "</span></td>";
                                    
                                    // Status Badge Logic
                                    $color = 'secondary';
                                    if($row['status'] == 'Confirmed') $color = 'success';
                                    if($row['status'] == 'Pending') $color = 'warning';
                                    if($row['status'] == 'Cancelled') $color = 'danger';
                                    if($row['status'] == 'Completed') $color = 'info';

                                    echo "<td><span class='badge-modern badge-$color'>" . $row['status'] . "</span></td>";
                                    
                                    // Delete Button
                                    echo "<td class='text-end'>
                                            <a href='delete_reservation.php?id=" . $row['reservation_id'] . "' 
                                               onclick='return confirm(\"Are you sure you want to delete this reservation?\");' 
                                               class='btn-delete' title='Delete Reservation'>
                                                <i class='bi bi-trash-fill'></i>
                                            </a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='7'>
                                            <div class='empty-state'>
                                                <i class='bi bi-search d-block'></i>
                                                <p class='empty-state-text'>No reservations found matching your criteria</p>
                                                <a href='reservations.php' class='btn-clear mt-3'>Clear all filters</a>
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
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>