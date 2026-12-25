<?php 
include 'db.php'; 

// --- 1. CALCULATE THE NUMBERS FOR THE CARDS ---


//Count Total Rooms

$total_rooms=0;
$room_result = $conn->query("SELECT COUNT(*) as total FROM ROOMS");
if($room_result) $total_rooms = $room_result->fetch_assoc()['total'];


// Count Reservations (Check-ins)
$total_checkins = 0;
$res_result = $conn->query("SELECT COUNT(*) as total FROM RESERVATIONS");
if($res_result) $total_checkins = $res_result->fetch_assoc()['total'];

// Count Available Rooms
$available_rooms = 0;
$room_result = $conn->query("SELECT COUNT(*) as total FROM ROOMS WHERE status='Available'");
if($room_result) $available_rooms = $room_result->fetch_assoc()['total'];
// Fallback for demo if empty
if($available_rooms == 0) $available_rooms = 0; 

// Count Pending Housekeeping
$pending_cleanups = 0;
$clean_result = $conn->query("SELECT COUNT(*) as total FROM ROOMS WHERE status='Cleaning'");
if($clean_result) $pending_cleanups = $clean_result->fetch_assoc()['total'];
// Fallback for demo
if($pending_cleanups == 0) $pending_cleanups = 0;

// Calculate Revenue
$revenue = 0;
$rev_result = $conn->query("SELECT SUM(total_amount) as total FROM RESERVATIONS");
if($rev_result) $revenue = $rev_result->fetch_assoc()['total'];
if(!$revenue) $revenue = 0;


    
    $res_total_result = $conn->query("SELECT SUM(total_amount) AS total_reservations FROM RESERVATIONS");
    $res_total = 0;
    if($res_total_result && $row = $res_total_result->fetch_assoc()){
        $res_total = $row['total_reservations'];

    }

    $pay_total_result = $conn->query("SELECT SUM(amount) AS total_payments FROM PAYMENTS where status='Completed'");
    $pay_total = 0;
    if($pay_total_result && $row = $pay_total_result->fetch_assoc()){
        $pay_total = $row['total_payments'];
}

    if($res_total == $pay_total){
        echo "<div class='alert alert-success'>Total payments match total reservations: $res_total</div>";
    } else {
        echo "<div class='alert alert-danger'>
                Mismatch! Total reservations: $res_total, Total payments: $pay_total
            </div>";
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --dark-bg: #0f172a;
            --card-bg: #1e293b;
        }

        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        .main-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            margin: 20px;
            padding: 0;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 28px;
            border: none;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-card.primary { --gradient: var(--primary-gradient); }
        .stat-card.success { --gradient: var(--success-gradient); }
        .stat-card.warning { --gradient: var(--warning-gradient); }
        .stat-card.info { --gradient: var(--info-gradient); }

        .stat-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            background: var(--gradient);
            color: white;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 12px 0 4px 0;
            line-height: 1;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .dashboard-header {
            background: white;
            border-radius: 24px 24px 0 0;
            padding: 32px 40px;
            border-bottom: 1px solid #e2e8f0;
        }

        .dashboard-title {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(102, 126, 234, 0.6);
            color: white;
        }

        .notification-btn {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: white;
            border: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: all 0.3s;
        }

        .notification-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            transform: scale(1.05);
        }

        .notification-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 20px;
            height: 20px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            color: white;
            border: 3px solid white;
        }

        .activity-card {
            background: white;
            border-radius: 20px;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .activity-header {
            padding: 28px 32px;
            border-bottom: 1px solid #e2e8f0;
            background: linear-gradient(to right, #fafafa, #ffffff);
        }

        .activity-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .table-modern {
            margin: 0;
        }

        .table-modern thead {
            background: linear-gradient(to right, #f8fafc, #f1f5f9);
        }

        .table-modern thead th {
            border: none;
            padding: 20px 32px;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }

        .table-modern tbody td {
            padding: 20px 32px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }

        .table-modern tbody tr {
            transition: all 0.2s;
        }

        .table-modern tbody tr:hover {
            background: linear-gradient(to right, #fafafa, #ffffff);
            transform: scale(1.01);
        }

        .badge-modern {
            padding: 6px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.75rem;
            letter-spacing: 0.025em;
        }

        .badge-success {
            background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%);
            color: #166534;
        }

        .badge-warning {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            color: #92400e;
        }

        .badge-danger {
            background: linear-gradient(135deg, #fbc2eb 0%, #f093fb 100%);
            color: #991b1b;
        }

        .badge-info {
            background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);
            color: #075985;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: none;
            background: #f8fafc;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            margin: 0 4px;
        }

        .action-btn:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: scale(1.1);
        }

        .view-all-link {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.875rem;
        }

        .view-all-link:hover {
            color: #764ba2;
            gap: 8px;
        }

        .guest-name {
            font-weight: 600;
            color: #1e293b;
        }

        .reservation-id {
            font-weight: 700;
            color: #667eea;
            font-size: 0.95rem;
        }

        .date-text {
            font-size: 0.875rem;
            color: #64748b;
            display: block;
        }

        .date-text small {
            color: #94a3b8;
            font-size: 0.8rem;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card, .activity-card {
            animation: fadeInUp 0.6s ease-out backwards;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
        .activity-card { animation-delay: 0.5s; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <!-- INCLUDE THE SIDEBAR HERE -->
        <?php include 'sidebar.php'; ?>

        <!-- MAIN CONTENT AREA -->
        <div class="col-md-10 p-0">
            <div class="main-content">
                
                <!-- Header -->
                <header class="dashboard-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="dashboard-title">Dashboard Overview</h1>
                            <p class="text-muted mb-0 mt-2">Welcome back! Here's what's happening today.</p>
                        </div>
                        <div class="d-flex gap-3 align-items-center">
                            <button class="notification-btn">
                                <i class="bi bi-bell fs-5"></i>
                                <span class="notification-badge">3</span>
                            </button>
                            <a href="add_reservation.php" class="btn btn-gradient">
                                <i class="bi bi-plus-lg me-2"></i>New Booking
                            </a>
                        </div>
                    </div>
                </header>
                
                <div class="p-4">
                    <!-- Top Statistics Cards -->
                    <div class="row mb-4 g-4">
                        <div class="col-md-3">
                            <div class="stat-card primary">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="stat-label">Reservations</div>
                                        <div class="stat-value"><?php echo $total_checkins; ?></div>
                                        <small class="text-success"><i class="bi bi-arrow-up"></i> 12% this month</small>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="bi bi-bookmark-check"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card success">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="stat-label">Rooms Available</div>
                                        <div class="stat-value"><?php echo $available_rooms; ?></div>
                                        <small class="text-muted">Out of <?php echo $total_rooms?> rooms</small>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="bi bi-door-open"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card warning">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="stat-label">Pending Cleaning</div>
                                        <div class="stat-value"><?php echo $pending_cleanups; ?></div>
                                        <small class="text-warning"><i class="bi bi-clock"></i> Needs attention</small>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="bi bi-bucket"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card info">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="stat-label">Total Revenue</div>
                                        <div class="stat-value">$<?php echo number_format($revenue, 0); ?></div>
                                        <small class="text-success"><i class="bi bi-arrow-up"></i> 8% increase</small>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="bi bi-currency-dollar"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ACTIVE RESERVATIONS TABLE -->
                    <div class="activity-card">
                        <div class="activity-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="activity-title">Recent Activity</h2>
                                <a href="reservations.php" class="view-all-link">
                                    View All <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-modern">
                                <thead>
                                    <tr>
                                        <th>Res ID</th>
                                        <th>Guest Name</th>
                                        <th>Check-In / Out</th>
                                        <th>Room Type</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // SQL QUERY TO FETCH REAL DATA
                                    $sql = "SELECT r.reservation_id, g.name, r.check_in_date, r.check_out_date, rt.type_name, r.status 
                                            FROM reservations r
                                            JOIN guests g ON r.guest_id = g.guest_id
                                            JOIN room_types rt ON r.room_type_id = rt.type_id
                                            ORDER BY r.reservation_id DESC LIMIT 5";
                                    
                                    $result = $conn->query($sql);

                                    if ($result && $result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td><span class='reservation-id'>#" . $row['reservation_id'] . "</span></td>";
                                            echo "<td><span class='guest-name'>" . htmlspecialchars($row['name']) . "</span></td>";
                                            echo "<td><span class='date-text'>" . date('M d, Y', strtotime($row['check_in_date'])) . " <small>to</small> " . date('M d, Y', strtotime($row['check_out_date'])) . "</span></td>";
                                            echo "<td class='text-muted'>" . $row['type_name'] . "</td>";
                                            
                                            // Dynamic Badge Color
                                            $badge = 'secondary';
                                            if($row['status'] == 'Confirmed') $badge = 'success';
                                            if($row['status'] == 'Pending') $badge = 'warning';
                                            if($row['status'] == 'Cancelled') $badge = 'danger';
                                            if($row['status'] == 'Completed') $badge = 'info';

                                            echo "<td><span class='badge badge-modern badge-$badge'>" . $row['status'] . "</span></td>";
                                            
                                            // Action Buttons
                                            echo "<td class='text-end'>
                                                    <button class='action-btn' title='View'><i class='bi bi-eye'></i></button>
                                                    <button class='action-btn' title='Edit'><i class='bi bi-pencil'></i></button>
                                                  </td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center py-5'>
                                                <i class='bi bi-inbox fs-1 text-muted d-block mb-3'></i>
                                                <p class='text-muted'>No reservations found in database.</p>
                                              </td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>