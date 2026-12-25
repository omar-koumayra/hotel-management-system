<?php 
include 'db.php'; 

// Check for messages from delete_guest.php
$alert = "";
if(isset($_GET['msg'])) {
    if($_GET['msg'] == 'deleted') {
        $alert = "<div class='alert alert-success alert-dismissible fade show border-0 shadow-sm'>
                    <i class='bi bi-check-circle-fill me-2'></i>Guest deleted successfully.
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                  </div>";
    } elseif($_GET['msg'] == 'error') {
        $details = isset($_GET['details']) ? htmlspecialchars($_GET['details']) : '';
        $alert = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'>
                    <i class='bi bi-exclamation-triangle-fill me-2'></i>
                    <strong>Could not delete guest.</strong> They likely have existing reservations or history.
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                  </div>";
    }
}

// Build SQL query with search filters
$sql = "SELECT * FROM GUESTS WHERE 1=1";

// Search by name
if(isset($_GET['search_name']) && trim($_GET['search_name']) != '') {
    $search_name = $conn->real_escape_string(trim($_GET['search_name']));
    $sql .= " AND name LIKE '%" . $search_name . "%'";
}

// Search by email
if(isset($_GET['search_email']) && trim($_GET['search_email']) != '') {
    $search_email = $conn->real_escape_string(trim($_GET['search_email']));
    $sql .= " AND email LIKE '%" . $search_email . "%'";
}

// Filter by VIP status
if(isset($_GET['vip_status']) && trim($_GET['vip_status']) != '') {
    $vip_status = $conn->real_escape_string(trim($_GET['vip_status']));
    $sql .= " AND vip_status = '" . $vip_status . "'";
}

$sql .= " ORDER BY guest_id DESC";

// Execute query
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guests - HMS</title>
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
            background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 100%);
            border: none;
            color: white;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-new:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.4);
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
            color: #8b5cf6;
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
            border-color: #8b5cf6;
            background: white;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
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
            border-color: #8b5cf6;
            background: white;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
        }

        .btn-search {
            height: 48px;
            background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 100%);
            border: none;
            color: white;
            padding: 0 32px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
        }

        .btn-search:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.4);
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

        .guest-id {
            font-weight: 700;
            color: #8b5cf6;
            font-size: 0.95rem;
        }

        .guest-avatar {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(135deg, #a78bfa, #8b5cf6);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            margin-right: 12px;
        }

        .guest-name {
            font-weight: 600;
            color: #1a1f37;
            font-size: 0.95rem;
        }

        .contact-info {
            font-size: 0.85rem;
            color: #64748b;
        }

        .contact-info i {
            font-size: 0.75rem;
            opacity: 0.7;
        }

        /* VIP BADGES */
        .badge-vip {
            padding: 6px 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.75rem;
            letter-spacing: 0.025em;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-regular {
            background: #f1f5f9;
            color: #475569;
        }

        .badge-gold {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #92400e;
        }

        .badge-platinum {
            background: linear-gradient(135deg, #e5e7eb, #d1d5db);
            color: #1f2937;
        }

        /* ACTION BUTTONS */
        .btn-action {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            background: white;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            margin: 0 4px;
        }

        .btn-action:hover {
            border-color: #8b5cf6;
            background: #f3e8ff;
            color: #8b5cf6;
            transform: scale(1.1);
        }

        .btn-delete {
            border-color: #fee2e2;
            color: #ef4444;
        }

        .btn-delete:hover {
            background: #fee2e2;
            border-color: #fecaca;
            color: #dc2626;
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
                    <h2 class="fw-bold text-dark mb-1">Guest Management</h2>
                    <p class="text-muted small mb-0">Manage guest profiles and history</p>
                </div>
                <div>
                    <button class="btn btn-export me-2">
                        <i class="bi bi-download"></i> Export
                    </button>
                    <a href="add_guest.php" class="btn btn-new">
                        <i class="bi bi-plus-lg"></i> Add New Guest
                    </a>
                </div>
            </div>

            <!-- Alert Message Area -->
            <?php echo $alert; ?>

            <!-- SEARCH FILTERS -->
            <div class="search-filters-card">
                <h3 class="filter-title">
                    <i class="bi bi-funnel"></i>
                    Search & Filter Guests
                </h3>
                <form method="GET" action="guests.php">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold mb-2">GUEST NAME</label>
                            <input type="text" 
                                   name="search_name" 
                                   class="form-control search-input" 
                                   placeholder="Search by name..." 
                                   value="<?php echo isset($_GET['search_name']) ? htmlspecialchars($_GET['search_name']) : ''; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold mb-2">EMAIL ADDRESS</label>
                            <input type="text" 
                                   name="search_email" 
                                   class="form-control search-input" 
                                   placeholder="Search by email..." 
                                   value="<?php echo isset($_GET['search_email']) ? htmlspecialchars($_GET['search_email']) : ''; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold mb-2">VIP STATUS</label>
                            <select name="vip_status" class="form-select select-input">
                                <option value="">All Statuses</option>
                                <option value="Regular" <?php echo (isset($_GET['vip_status']) && $_GET['vip_status']=='Regular') ? 'selected' : ''; ?>>Regular</option>
                                <option value="Gold" <?php echo (isset($_GET['vip_status']) && $_GET['vip_status']=='Gold') ? 'selected' : ''; ?>>Gold</option>
                                <option value="Platinum" <?php echo (isset($_GET['vip_status']) && $_GET['vip_status']=='Platinum') ? 'selected' : ''; ?>>Platinum</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn-search flex-grow-1">
                                    <i class="bi bi-search me-2"></i>Search
                                </button>
                                <a href="guests.php" class="btn-clear" title="Clear filters">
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
                                <th>ID</th>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>VIP Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($result && $result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td><span class='guest-id'>#" . $row["guest_id"] . "</span></td>";
                                    
                                    // Name with Avatar
                                    echo "<td>
                                            <div class='d-flex align-items-center'>
                                                <div class='guest-avatar'>
                                                    " . strtoupper(substr($row["name"], 0, 1)) . "
                                                </div>
                                                <span class='guest-name'>" . htmlspecialchars($row["name"]) . "</span>
                                            </div>
                                          </td>";
                                    
                                    echo "<td>
                                            <div class='contact-info mb-1'>
                                                <i class='bi bi-envelope me-1'></i> " . htmlspecialchars($row["email"]) . "
                                            </div>
                                            <div class='contact-info'>
                                                <i class='bi bi-telephone me-1'></i> " . htmlspecialchars($row["phone"]) . "
                                            </div>
                                          </td>";
                                    
                                    // VIP Badge Logic
                                    $badge_class = 'badge-regular';
                                    $icon = '';
                                    if($row["vip_status"] == 'Gold') { 
                                        $badge_class = 'badge-gold'; 
                                        $icon = '<i class="bi bi-star-fill"></i>'; 
                                    }
                                    if($row["vip_status"] == 'Platinum') { 
                                        $badge_class = 'badge-platinum'; 
                                        $icon = '<i class="bi bi-trophy-fill"></i>'; 
                                    }
                                    
                                    echo "<td><span class='badge-vip $badge_class'>$icon" . $row["vip_status"] . "</span></td>";
                                    
                                    echo "<td class='text-end'>
                                            <button class='btn-action' title='View Profile'>
                                                <i class='bi bi-person-badge'></i>
                                            </button>
                                            <a href='delete_guest.php?id=" . $row["guest_id"] . "' 
                                               onclick='return confirm(\"Are you sure you want to delete this guest?\");' 
                                               class='btn-action btn-delete' 
                                               title='Delete Guest'>
                                                <i class='bi bi-trash'></i>
                                            </a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr>
                                        <td colspan='5'>
                                            <div class='empty-state'>
                                                <i class='bi bi-people d-block'></i>
                                                <p class='empty-state-text'>No guests found matching your criteria</p>
                                                <a href='guests.php' class='btn-clear mt-3'>Clear all filters</a>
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