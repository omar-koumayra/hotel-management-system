<?php
include 'db.php';

if (!isset($_GET['id'])) { header("Location: guests.php"); exit(); }
$id = intval($_GET['id']);

// Handle Delete
if (isset($_POST['confirm']) && $_POST['confirm'] == 'yes') {
    
    $sql = "SELECT room_id FROM RESERVATIONS WHERE guest_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($room_id);
    $stmt->fetch();
    $stmt->close();



    if ($conn->query("DELETE FROM GUESTS WHERE guest_id = $id")) {
         $conn->query("UPDATE ROOMS SET status = 'Available' WHERE room_id = $room_id");
        header("Location: guests.php?msg=deleted");
    } else {
        header("Location: guests.php?msg=error");
    }
    exit();
}

// Fetch Name and Reservation Count
$res = $conn->query("SELECT name FROM GUESTS WHERE guest_id = $id");
$name = $res->fetch_assoc()['name'] ?? 'Unknown';

// Check for active reservations
$res_count = $conn->query("SELECT COUNT(*) FROM RESERVATIONS WHERE guest_id = $id")->fetch_row()[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Guest - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            padding: 20px;
        }

        .delete-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 550px;
            width: 100%;
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .delete-header {
            padding: 48px 40px 32px;
            text-align: center;
        }

        .icon-warning {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 3rem;
            color: #f59e0b;
            animation: pulse 2s infinite;
        }

        .icon-safe {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #e5e7eb, #d1d5db);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 3rem;
            color: #6b7280;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .delete-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1a1f37;
            margin-bottom: 16px;
        }

        .guest-name {
            font-weight: 700;
            color: #8b5cf6;
            background: linear-gradient(135deg, #a78bfa, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .warning-box {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            border: 2px solid #fca5a5;
            border-radius: 16px;
            padding: 20px;
            margin: 24px 40px;
            text-align: left;
        }

        .warning-box-title {
            font-weight: 700;
            color: #991b1b;
            font-size: 1rem;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .warning-box-text {
            color: #7f1d1d;
            font-size: 0.9rem;
            line-height: 1.6;
            margin: 0;
        }

        .reservation-count {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fee2e2;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            color: #991b1b;
            margin: 16px 0;
        }

        .safe-text {
            color: #64748b;
            font-size: 0.95rem;
            margin: 8px 0;
        }

        .delete-body {
            padding: 0 40px 40px;
        }

        .btn-delete {
            height: 56px;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none;
            color: white;
            padding: 0 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.05rem;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
            width: 100%;
            margin-bottom: 12px;
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
            color: white;
        }

        .btn-cancel {
            height: 56px;
            background: white;
            border: 2px solid #e2e8f0;
            color: #64748b;
            padding: 0 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.05rem;
            transition: all 0.3s;
            width: 100%;
            text-decoration: none;
            display: inline-block;
            line-height: 52px;
            text-align: center;
        }

        .btn-cancel:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #1a1f37;
        }

        .lead-text {
            font-size: 1.05rem;
            color: #334155;
            line-height: 1.6;
            margin: 0;
        }

        .info-badge {
            display: inline-block;
            background: #dbeafe;
            color: #1e40af;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    
    <div class="delete-card">
        
        <div class="delete-header">
            <?php if ($res_count > 0): ?>
                <!-- WARNING MODE: Guest has reservations -->
                <div class="icon-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <h2 class="delete-title">⚠️ Warning!</h2>
                <p class="lead-text">
                    Guest <span class="guest-name"><?php echo htmlspecialchars($name); ?></span> has 
                    <span class="reservation-count">
                        <i class="bi bi-calendar-x"></i>
                        <?php echo $res_count; ?> Active Booking<?php echo $res_count > 1 ? 's' : ''; ?>
                    </span>
                </p>
            <?php else: ?>
                <!-- SAFE MODE: Guest has no reservations -->
                <div class="icon-safe">
                    <i class="bi bi-trash3"></i>
                </div>
                <h2 class="delete-title">Delete Guest?</h2>
                <p class="lead-text">
                    Are you sure you want to remove<br>
                    <span class="guest-name"><?php echo htmlspecialchars($name); ?></span>?
                </p>
                <p class="info-badge">
                    <i class="bi bi-info-circle"></i> This guest has no active reservations
                </p>
            <?php endif; ?>
        </div>

        <?php if ($res_count > 0): ?>
            <!-- Warning Box for Guests with Reservations -->
            <div class="warning-box">
                <div class="warning-box-title">
                    <i class="bi bi-shield-fill-exclamation"></i>
                    Permanent Deletion Warning
                </div>
                <p class="warning-box-text">
                    Deleting this guest will <strong>permanently remove</strong> all their reservations, 
                    payment history, and related data from the system. This action cannot be undone.
                </p>
            </div>
        <?php endif; ?>

        <div class="delete-body">
            <form method="POST">
                <input type="hidden" name="confirm" value="yes">
                <button type="submit" class="btn-delete">
                    <i class="bi bi-trash-fill me-2"></i>
                    Yes, Delete Guest Permanently
                </button>
                <a href="guests.php" class="btn-cancel">
                    <i class="bi bi-arrow-left me-2"></i>
                    Cancel & Go Back
                </a>
            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>