<?php
require_once "connection_db.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];
$reason = $data['reason']; // must match JS key

$stmt = $conn->prepare("UPDATE bookings SET status='Cancelled', decline_reason=? WHERE id=?");
$stmt->bind_param("si", $reason, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
