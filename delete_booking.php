<?php
include "connection_db.php";

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo "Missing booking ID";
    exit;
}

$id = intval($_GET['id']);

$stmt = mysqli_prepare($conn, "DELETE FROM bookings WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    echo "success";
} else {
    http_response_code(500);
    echo "error";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
