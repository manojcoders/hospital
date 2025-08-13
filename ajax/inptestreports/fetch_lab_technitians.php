<?php
require_once("../../config/functions.php");

header('Content-Type: application/json');

// Get and sanitize POST input
$deptId = $_POST['dept_id'] ?? '';

if (!empty($deptId)) {
    // Escape input to avoid SQL injection
    $deptId = mysqli_real_escape_string($conn, $deptId);

    // Construct query
    $query = "SELECT staff_id, fullname FROM inp_staff_details WHERE role = '$deptId' AND status = 1";
    $result = mysqli_query($conn, $query);

    $data = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }

    echo json_encode($data);
} else {
    echo json_encode([]);
}
?>
