<?php
require_once("../../config/functions.php");

header('Content-Type: application/json');

$deptId = $_POST['dept_id'] ?? '';

if ($deptId) {
    $stmt = mysqli_prepare($conn, "SELECT staff_id, fullname FROM inp_staff_details WHERE dept_id = ? AND status = 1");
    mysqli_stmt_bind_param($stmt, "s", $deptId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    echo json_encode($data);
} else {
    echo json_encode([]);
}
?>
