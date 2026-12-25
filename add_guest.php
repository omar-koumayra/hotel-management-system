<?php 
include 'db.php';
$message = "";
if(isset($_POST['submit'])){
    // Use Prepared Statements for Security (SQL Injection Prevention)
    $stmt = $conn->prepare("INSERT INTO GUESTS (name, email, phone, vip_status) VALUES (?, ?, ?, ?)");
    
    $name = $_POST['guest_name'];
    $email = $_POST['guest_email'];
    $phone = $_POST['guest_phone'];
    $vip = $_POST['vip_level'];
    
    $stmt->bind_param("ssss", $name, $email, $phone, $vip);
    
    if ($stmt->execute()) {
        $message = "<div class='alert alert-success alert-dismissible fade show border-0 shadow-sm'>
                        <i class='bi bi-check-circle-fill me-2'></i>
                        <strong>Success!</strong> Guest profile created successfully.
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    } else {
        $message = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'>
                        <i class='bi bi-exclamation-triangle-fill me-2'></i>
                        <strong>Error!</strong> " . $conn->error . "
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Guest - HMS</title>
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
            max-width: 700px;
            margin: 0 auto;
        }

        .form-header {
            background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 100%);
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

        .form-label i {
            font-size: 1rem;
            color: #8b5cf6;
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
            border-color: #8b5cf6;
            background: white;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #8b5cf6;
            font-size: 1.1rem;
            z-index: 10;
            pointer-events: none;
        }

        .input-with-icon {
            padding-left: 48px !important;
        }

        .vip-option-card {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.3s;
            background: #f8fafc;
            margin-bottom: 12px;
        }

        .vip-option-card:hover {
            border-color: #8b5cf6;
            background: white;
            transform: translateX(4px);
        }

        .vip-option-card input[type="radio"] {
            margin-right: 12px;
            width: 20px;
            height: 20px;
            accent-color: #8b5cf6;
        }

        .vip-option-card label {
            cursor: pointer;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }

        .vip-badge {
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: auto;
        }

        .vip-regular { background: #f1f5f9; color: #475569; }
        .vip-gold { background: #fef3c7; color: #92400e; }
        .vip-platinum { background: #e5e7eb; color: #1f2937; }

        .btn-submit {
            height: 56px;
            background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 100%);
            border: none;
            color: white;
            padding: 0 48px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.05rem;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
            width: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(139, 92, 246, 0.4);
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

        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, #e2e8f0, transparent);
            margin: 32px 0;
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
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <!-- Include Sidebar -->
        <?php include 'sidebar.php'; ?>
        
        <div class="col-md-10 p-4" style="height: 100vh; overflow-y: auto;">
            
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark mb-0">Register New Guest</h2>
                <a href="guests.php" class="btn-back">
                    <i class="bi bi-arrow-left"></i> Back to Guests
                </a>
            </div>

            <!-- Display Message -->
            <?php if($message) echo $message; ?>

            <!-- Form Card -->
            <div class="form-card">
                <div class="form-header">
                    <div class="form-icon">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <h3>Create Guest Profile</h3>
                    <p>Enter guest information to create a new profile in the system</p>
                </div>

                <div class="form-body">
                    <form method="POST" action="">
                        
                        <!-- Full Name -->
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-person-circle"></i>
                                Full Name
                            </label>
                            <div class="input-group">
                                <i class="bi bi-person input-icon"></i>
                                <input type="text" 
                                       name="guest_name" 
                                       class="form-control input-with-icon" 
                                       placeholder="Enter guest's full name" 
                                       required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Email -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label">
                                    <i class="bi bi-envelope-fill"></i>
                                    Email Address
                                </label>
                                <div class="input-group">
                                    <i class="bi bi-envelope input-icon"></i>
                                    <input type="email" 
                                           name="guest_email" 
                                           class="form-control input-with-icon" 
                                           placeholder="guest@example.com">
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label">
                                    <i class="bi bi-telephone-fill"></i>
                                    Phone Number
                                </label>
                                <div class="input-group">
                                    <i class="bi bi-telephone input-icon"></i>
                                    <input type="text" 
                                           name="guest_phone" 
                                           class="form-control input-with-icon" 
                                           placeholder="+1 (555) 123-4567">
                                </div>
                            </div>
                        </div>

                        <div class="divider"></div>

                        <!-- VIP Status -->
                        <div class="mb-4">
                            <label class="form-label mb-3">
                                <i class="bi bi-star-fill"></i>
                                Membership Level
                            </label>

                            <div class="vip-option-card">
                                <label class="w-100">
                                    <input type="radio" name="vip_level" value="Regular" checked>
                                    <div class="d-flex align-items-center w-100">
                                        <div>
                                            <div class="fw-bold">Regular</div>
                                            <div class="small text-muted">Standard benefits & services</div>
                                        </div>
                                        <span class="vip-badge vip-regular">Standard</span>
                                    </div>
                                </label>
                            </div>

                            <div class="vip-option-card">
                                <label class="w-100">
                                    <input type="radio" name="vip_level" value="Gold">
                                    <div class="d-flex align-items-center w-100">
                                        <div>
                                            <div class="fw-bold"><i class="bi bi-star-fill text-warning me-1"></i> Gold</div>
                                            <div class="small text-muted">Priority check-in & premium amenities</div>
                                        </div>
                                        <span class="vip-badge vip-gold">Premium</span>
                                    </div>
                                </label>
                            </div>

                            <div class="vip-option-card">
                                <label class="w-100">
                                    <input type="radio" name="vip_level" value="Platinum">
                                    <div class="d-flex align-items-center w-100">
                                        <div>
                                            <div class="fw-bold"><i class="bi bi-trophy-fill text-secondary me-1"></i> Platinum</div>
                                            <div class="small text-muted">Full access & exclusive privileges</div>
                                        </div>
                                        <span class="vip-badge vip-platinum">Elite</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" name="submit" class="btn-submit">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Create Guest Profile
                        </button>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>