<?php 
include 'db.php';
$message = "";

    // Update reservation statuses automatically
$conn->query("CALL update_reservations_and_rooms()");


// 1. Fetch Guests for Dropdown
$guests_result = $conn->query("SELECT guest_id, name, email FROM GUESTS ORDER BY name ASC");

// 2. Fetch Room Types for Dropdown
$types_result = $conn->query("SELECT type_id, type_name, base_price FROM ROOM_TYPES");
$room_types = [];
while($row = $types_result->fetch_assoc()) {
    $room_types[] = $row;
}

// 3. Handle Form Submission
if(isset($_POST['submit'])){
    
    $guest_id = $_POST['guest_id'];
    $type_id = $_POST['type_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    
    // Find a free room: right type, not under maintenance, and no booking on these dates
    $sql_room = "SELECT r.room_id FROM ROOMS r
                 WHERE r.type_id = ? AND r.status <> 'Maintenance'
                 AND NOT EXISTS (
                     SELECT 1 FROM RESERVATIONS b
                     WHERE b.room_id = r.room_id
                     AND b.status <> 'Cancelled'
                     AND b.check_in_date < ? AND b.check_out_date > ?
                 )
                 ORDER BY r.room_number LIMIT 1";
    $room_id = null;
    $stmt_room = $conn->prepare($sql_room);
    $stmt_room->bind_param("iss", $type_id, $check_out, $check_in);
    $stmt_room->execute();
    $stmt_room->bind_result($room_id);
    $stmt_room->fetch();
    $stmt_room->close();

    // Validation: Check dates
    if (strtotime($check_out) <= strtotime($check_in)  ) {
        $message = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'>
                        <i class='bi bi-exclamation-triangle-fill me-2'></i>
                        <strong>Invalid Dates!</strong> Check-out date must be after check-in date.
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    }
    elseif (!$room_id) {
        $message = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'>
                        <i class='bi bi-exclamation-triangle-fill me-2'></i>
                        <strong>Unavailable!</strong> No room of this type is free on these dates.
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    }
     else {
        // Calculate Total Price safely on server side
        // Get price for selected room type
        $stmt = $conn->prepare("SELECT base_price FROM ROOM_TYPES WHERE type_id = ?");
        $stmt->bind_param("i", $type_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $base_price = $row['base_price'];
        $stmt->close();

        // Calculate Duration
        $date1 = new DateTime($check_in);
        $date2 = new DateTime($check_out);
        $interval = $date1->diff($date2);
        $days = $interval->days;
        
        $total_amount = $base_price * $days;

        
        // Insert Reservation
        $stmt = $conn->prepare("INSERT INTO RESERVATIONS 
    (guest_id, room_type_id, room_id, check_in_date, check_out_date, total_amount, status) 
    VALUES (?, ?, ?, ?, ?, ?, 'Confirmed')");
        $stmt->bind_param("iiissd", 
    $guest_id, 
    $type_id, 
    $room_id, 
    $check_in, 
    $check_out, 
    $total_amount
);


        
        if ($stmt->execute()) {
            // Set today's status for the reservation and its room
            $conn->query("CALL update_reservations_and_rooms()");
            $message = "<div class='alert alert-success alert-dismissible fade show border-0 shadow-sm'>
                            <i class='bi bi-check-circle-fill me-2'></i>
                            <strong>Success!</strong> Reservation created! Total: $" . number_format($total_amount, 2) . "
                            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                        </div>";

            header("Location: payments.php#addPaymentModal");
            exit();
        } else {
            $message = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'>
                            <i class='bi bi-exclamation-triangle-fill me-2'></i>
                            <strong>Error!</strong> " . $conn->error . "
                            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                        </div>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Reservation - HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { 
            background: #f5f7fa;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        .page-header {
            background: white;
            padding: 32px 40px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1a1f37;
            margin: 0;
        }

        .btn-back {
            background: white;
            border: 2px solid #e2e8f0;
            color: #64748b;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #1a1f37;
        }

        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            max-width: 900px;
            margin: 0 auto;
        }

        .form-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            padding: 48px 40px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .form-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 15s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.3; }
            50% { transform: scale(1.1); opacity: 0.5; }
        }

        .form-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 2.5rem;
            position: relative;
            z-index: 1;
        }

        .form-header h3 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .form-header p {
            opacity: 0.95;
            font-size: 1rem;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        .form-body {
            padding: 40px;
        }

        .form-section {
            margin-bottom: 32px;
            padding-bottom: 32px;
            border-bottom: 1px solid #f1f5f9;
        }

        .form-section:last-of-type {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a1f37;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #4f46e5;
            font-size: 1.3rem;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-control, .form-select {
            height: 52px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0 16px;
            font-size: 0.95rem;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #4f46e5;
            background: white;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .form-text {
            margin-top: 8px;
            font-size: 0.85rem;
        }

        .form-text a {
            color: #4f46e5;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .form-text a:hover {
            color: #7c3aed;
        }

        .total-card {
            background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
            border: 2px solid #c4b5fd;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            text-align: center;
        }

        .total-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #5b21b6;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
        }

        .total-amount {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .total-breakdown {
            font-size: 0.85rem;
            color: #6b21a8;
            margin-top: 8px;
        }

        .btn-submit {
            height: 56px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border: none;
            color: white;
            padding: 0 48px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.05rem;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
            width: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4);
        }

        .alert {
            border-radius: 12px;
            padding: 16px 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            border: none;
            margin-bottom: 24px;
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
            font-size: 1.3rem;
            margin-right: 12px;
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

        .form-card {
            animation: slideUp 0.6s ease-out;
        }

        /* Custom select styling */
        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%234f46e5' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px 12px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <?php include 'sidebar.php'; ?>

        <div class="col-md-10 p-4" style="height: 100vh; overflow-y: auto;">
            
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark mb-0">Create New Reservation</h2>
                <a href="reservations.php" class="btn-back">
                    <i class="bi bi-arrow-left"></i> Back to Reservations
                </a>
            </div>

            <!-- Display Message -->
            <?php if($message) echo $message; ?>

            <!-- Form Card -->
            <div class="form-card">
                <div class="form-header">
                    <div class="form-icon">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                    <h3>New Reservation</h3>
                    <p>Fill in the details to create a new booking</p>
                </div>

                <div class="form-body">
                    <form method="POST" action="" id="resForm">
                        
                        <!-- Guest Selection -->
                        <div class="form-section">
                            <h4 class="section-title">
                                <i class="bi bi-person-circle"></i>
                                Guest Information
                            </h4>
                            <div class="mb-3">
                                <label class="form-label">Select Guest</label>
                                <select name="guest_id" class="form-select" required>
                                    <option value="">-- Choose a Guest --</option>
                                    <?php 
                                    if ($guests_result->num_rows > 0) {
                                        while($row = $guests_result->fetch_assoc()) {
                                            echo "<option value='" . $row['guest_id'] . "'>" . htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['email']) . ")</option>";
                                        }
                                    }
                                    ?>
                                </select>
                                <div class="form-text">
                                    <a href="add_guest.php"><i class="bi bi-plus-circle"></i> Create new guest profile</a>
                                </div>
                            </div>
                        </div>

                        <!-- Room Selection -->
                        <div class="form-section">
                            <h4 class="section-title">
                                <i class="bi bi-door-open-fill"></i>
                                Room Selection
                            </h4>
                            <div class="mb-3">
                                <label class="form-label">Room Type</label>
                                <select name="type_id" id="roomType" class="form-select" required onchange="calculateTotal()">
                                    <option value="" data-price="0">-- Select Room Type --</option>
                                    <?php 
                                    foreach($room_types as $type) {
                                        echo "<option value='" . $type['type_id'] . "' data-price='" . $type['base_price'] . "'>" . htmlspecialchars($type['type_name']) . " - $" . $type['base_price'] . "/night</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Dates Selection -->
                        <div class="form-section">
                            <h4 class="section-title">
                                <i class="bi bi-calendar-range-fill"></i>
                                Stay Duration
                            </h4>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Check-in Date</label>
                                    <input type="date" name="check_in" id="checkIn" class="form-control" required onchange="calculateTotal()">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Check-out Date</label>
                                    <input type="date" name="check_out" id="checkOut" class="form-control" required onchange="calculateTotal()">
                                </div>
                            </div>
                        </div>

                        <!-- Total Display -->
                        <div class="total-card">
                            <div class="total-label">
                                <i class="bi bi-currency-dollar"></i> Estimated Total
                            </div>
                            <div class="total-amount" id="totalDisplay">$0.00</div>
                            <div class="total-breakdown" id="breakdown">Select room type and dates</div>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" name="submit" class="btn-submit">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Confirm Booking
                        </button>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Set default dates (Today and Tomorrow)
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);
    
    document.getElementById('checkIn').valueAsDate = today;
    document.getElementById('checkOut').valueAsDate = tomorrow;

    function calculateTotal() {
        const typeSelect = document.getElementById('roomType');
        const price = parseFloat(typeSelect.options[typeSelect.selectedIndex].getAttribute('data-price')) || 0;
        
        const checkIn = new Date(document.getElementById('checkIn').value);
        const checkOut = new Date(document.getElementById('checkOut').value);
        
        if (checkIn && checkOut && checkOut > checkIn) {
            const diffTime = Math.abs(checkOut - checkIn);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
            
            const total = price * diffDays;
            document.getElementById('totalDisplay').innerText = '$' + total.toFixed(2);
            document.getElementById('breakdown').innerText = diffDays + ' night(s) × $' + price.toFixed(2) + ' per night';
        } else {
            document.getElementById('totalDisplay').innerText = '$0.00';
            document.getElementById('breakdown').innerText = 'Select room type and dates';
        }
    }
    
    // Initial calculation
    calculateTotal();
</script>

</body>
</html>