<?php
require_once "connection_db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id'], $data['staff_count'])) {
    echo "error";
    exit;
}

$id = $data['id'];
$staff = $data['staff_count'];

$stmt = mysqli_prepare($conn,
    "UPDATE bookings SET status = 'Approved', staff_count = ? WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $staff, $id);

if (mysqli_stmt_execute($stmt)) {
    echo "success";
} else {
    echo "error";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
exit;
