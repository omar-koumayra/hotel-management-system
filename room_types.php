<?php 
include 'db.php';
$msg = "";

// Handle Add Room Type
if(isset($_POST['add_type'])) {
    $name = $_POST['type_name'];
    $price = $_POST['base_price'];
    $occupancy = $_POST['max_occupancy'];
    $bed = $_POST['bed_type'];
    
    $stmt = $conn->prepare("INSERT INTO ROOM_TYPES (type_name, base_price, max_occupancy, bed_type) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdis", $name, $price, $occupancy, $bed);
    
    if($stmt->execute()) {
        $msg = "<div class='alert alert-success alert-dismissible fade show border-0 shadow-sm'>
                    <i class='bi bi-check-circle-fill me-2'></i>
                    Room Type added successfully!
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    } else {
        $msg = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'>
                    <i class='bi bi-exclamation-triangle-fill me-2'></i>Error: " . $conn->error . "
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    }
    $stmt->close();
}

// Handle Deletion Messages
if(isset($_GET['msg'])) {
    if($_GET['msg'] == 'deleted') {
        $msg = "<div class='alert alert-success alert-dismissible fade show border-0 shadow-sm'>
                    <i class='bi bi-trash3-fill me-2'></i>
                    Room Type deleted successfully.
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
                
    }
    
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Room Types - HMS</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: #f5f7fa;
            font-family: 'Inter', sans-serif;
        }

        .page-header {
            padding: 32px;
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border-radius: 16px;
            margin-bottom: 24px;
        }

        .btn-new {
            background: linear-gradient(135deg, #a78bfa, #8b5cf6);
            border: none;
            color: white;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-new:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(139,92,246,0.3);
        }

        .card-modern {
            background: white;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
            animation: fadeIn .5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity:0; transform:translateY(10px);}
            to { opacity:1; transform:translateY(0);}
        }

        .table-modern thead th {
            background: #f8fafc;
            border: none;
            padding: 18px 32px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }
        .table-modern tbody td {
            padding: 24px 32px;
            border-bottom: 1px solid #f1f5f9;
        }

        .btn-action {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: white;
            border: 2px solid #e2e8f0;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            transition: 0.3s;
            color: #64748b;
        }
        .btn-action:hover {
            border-color: #8b5cf6;
            background: #f3e8ff;
            color: #8b5cf6;
            transform: scale(1.1);
        }

        .btn-delete {
            border-color: #fee2e2 !important;
            color: #ef4444!important;
        }
        .btn-delete:hover {
            background: #fee2e2!important;
            border-color: #fecaca!important;
            color: #dc2626!important;
        }

    </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">
        
        <?php include 'sidebar.php'; ?>

        <div class="col-md-10 p-4">

            <div class="page-header d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1">Room Types</h2>
                    <p class="text-muted mb-0 small">Manage room categories and pricing</p>
                </div>
                <button class="btn-new" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="bi bi-plus-lg me-1"></i> Add Room Type
                </button>
            </div>

            <?php echo $msg; ?>

            <div class="card-modern">
                <div class="table-responsive">
                    <table class="table-modern w-100">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Base Price</th>
                                <th>Max Occupancy</th>
                                <th>Bed Type</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $result = $conn->query("SELECT * FROM ROOM_TYPES ORDER BY type_id DESC");
                                if($result && $result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td class='fw-bold'>" . htmlspecialchars($row['type_name']) . "</td>";
                                        echo "<td>$" . number_format($row['base_price'], 2) . "</td>";
                                        echo "<td>" . $row['max_occupancy'] . "</td>";
                                        echo "<td>" . htmlspecialchars($row['bed_type']) . "</td>";

                                        echo "<td class='text-end'>
                                                <a href='delete_type.php?id=" . $row['type_id'] . "' 
                                                   onclick='return confirm(\"Delete this room type?\")'
                                                   class='btn-action btn-delete'>
                                                    <i class='bi bi-trash'></i>
                                                </a>
                                              </td>";

                                        echo "</tr>";
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3">
            <h4 class="fw-bold px-3 py-3">Add Room Type</h4>

            <form method="POST">
                <div class="modal-body">

                    <label class="fw-semibold">Type Name</label>
                    <input type="text" class="form-control mb-3" name="type_name" required>

                    <label class="fw-semibold">Base Price</label>
                    <input type="number" class="form-control mb-3" name="base_price" step="0.01" required>

                    <label class="fw-semibold">Max Occupancy</label>
                    <input type="number" class="form-control mb-3" name="max_occupancy" required>

                    <label class="fw-semibold">Bed Type</label>
                    <input type="text" class="form-control mb-3" name="bed_type" required>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_type" class="btn-new">Add Type</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
