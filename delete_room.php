<?php
include 'db.php';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: rooms.php?msg=error&details=Invalid+Room+ID");
    exit();
}

$room_id = intval($_GET['id']);

// Check if room exists
$stmt = $conn->prepare("SELECT status, room_number FROM ROOMS WHERE room_id = ?");
if (!$stmt) {
    header("Location: rooms.php?msg=error&details=Prepare+failed");
    exit();
}
$stmt->bind_param("i", $room_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $stmt->close();
    header("Location: rooms.php?msg=error&details=Room+not+found");
    exit();
}

$room = $result->fetch_assoc();
$stmt->close();

// Prevent deletion if room is Occupied
if ($room['status'] == 'Occupied') {
    header("Location: rooms.php?msg=error&details=Cannot+delete+occupied+room");
    exit();
}

// Delete the room
$stmt = $conn->prepare("DELETE FROM ROOMS WHERE room_id = ?");
if (!$stmt) {
    header("Location: rooms.php?msg=error&details=Prepare+failed");
    exit();
}

$stmt->bind_param("i", $room_id);
if ($stmt->execute()) {
    $stmt->close();
    header("Location: rooms.php?msg=deleted");
    exit();
} else {
    $stmt->close();
    header("Location: rooms.php?msg=error&details=Failed+to+delete+room");
    exit();
}
