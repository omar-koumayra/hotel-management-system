<?php
include 'db.php';

if (!isset($_GET['id'])) { 
    header("Location: reservations.php"); 
    exit(); 
}

$id = intval($_GET['id']);

if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {

    // ✅ Delete only – room status handled by trigger
    $stmt = $conn->prepare("DELETE FROM RESERVATIONS WHERE reservation_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: reservations.php?msg=deleted");
    } else {
        header("Location: reservations.php?msg=error");
    }

    $stmt->close();
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Reservation - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Inter', sans-serif;
        }

        .delete-card {
            background: white;
            border-radius: 24px;
            max-width: 550px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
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
            font-size: 3rem;
            color: #f59e0b;
            margin: 0 auto 24px;
        }

        .delete-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1a1f37;
        }

        .lead-text {
            font-size: 1.05rem;
            color: #334155;
            margin-top: 12px;
        }

        .warning-box {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            border: 2px solid #fca5a5;
            border-radius: 16px;
            padding: 20px;
            margin: 24px 40px;
        }

        .warning-box-title {
            font-size: 1rem;
            font-weight: 700;
            color: #991b1b;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .warning-box-text {
            font-size: .9rem;
            color: #7f1d1d;
        }

        .delete-body {
            padding: 0 40px 40px;
        }

        .btn-delete {
            height: 56px;
            width: 100%;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 12px;
        }

        .btn-cancel {
            height: 56px;
            width: 100%;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            color: #64748b;
            background: white;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            line-height: 52px;
        }
    </style>
</head>

<body>

<div class="delete-card">

    <div class="delete-header">
        <div class="icon-warning">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>

        <h2 class="delete-title">Delete Reservation?</h2>

        <p class="lead-text">
            This action will permanently remove the reservation<br>
            along with all linked records.
        </p>
    </div>

    <div class="warning-box">
        <div class="warning-box-title">
            <i class="bi bi-shield-fill-exclamation"></i>
            Permanent Deletion Warning
        </div>
        <p class="warning-box-text">
            This action cannot be undone.
        </p>
    </div>

    <div class="delete-body">
        <form method="POST">
            <input type="hidden" name="confirm" value="yes">

            <button type="submit" class="btn-delete">
                <i class="bi bi-trash-fill me-2"></i>
                Yes, Delete Reservation Permanently
            </button>

            <a href="reservations.php" class="btn-cancel">
                <i class="bi bi-arrow-left me-2"></i>
                Cancel & Go Back
            </a>
        </form>
    </div>

</div>

</body>
</html>
