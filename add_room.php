<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: rooms.php");
    exit();
}

$room_number = trim($_POST['room_number'] ?? '');
$floor = intval($_POST['floor'] ?? 0);
$type_id = intval($_POST['type_id'] ?? 0);
$status = $_POST['status'] ?? '';
$allowed = ['Available', 'Occupied', 'Cleaning', 'Maintenance'];

if ($room_number === '' || !in_array($status, $allowed)) {
    header("Location: rooms.php?msg=error&details=Please+fill+in+every+field");
    exit();
}

// Two rooms can't share a number
$stmt = $conn->prepare("SELECT room_id FROM ROOMS WHERE room_number = ?");
$stmt->bind_param("s", $room_number);
$stmt->execute();
$stmt->store_result();
$exists = $stmt->num_rows > 0;
$stmt->close();

if ($exists) {
    header("Location: rooms.php?msg=error&details=That+room+number+already+exists");
    exit();
}

$stmt = $conn->prepare("INSERT INTO ROOMS (room_number, floor, type_id, status) VALUES (?, ?, ?, ?)");
$stmt->bind_param("siis", $room_number, $floor, $type_id, $status);

if ($stmt->execute()) {
    header("Location: rooms.php?msg=added");
} else {
    header("Location: rooms.php?msg=error&details=Could+not+add+the+room");
}
exit();
