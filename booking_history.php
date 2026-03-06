<?php
header('Content-Type: application/json');
include 'connection_db.php'; 

$status = isset($_GET['status']) ? $_GET['status'] : 'all';

$columns = "id, full_name, service, preferred_date, status, decline_reason, created_at";

if ($status === 'approved') {
    $query = "SELECT $columns FROM bookings WHERE status='Approved' ORDER BY created_at DESC";
} 
elseif ($status === 'declined') {
    $query = "SELECT $columns FROM bookings WHERE status='Cancelled' ORDER BY created_at DESC";
} 
else {
    $query = "SELECT $columns FROM bookings WHERE status='Approved' OR status='Cancelled' ORDER BY created_at DESC";
}

$result = mysqli_query($conn, $query);

if (!$result) {
    echo json_encode(["success" => false, "error" => mysqli_error($conn)]);
    exit;
}

$history = [];
while ($row = mysqli_fetch_assoc($result)) {
    $history[] = $row;
}

echo json_encode(["success" => true, "data" => $history]);

mysqli_close($conn);
?>
