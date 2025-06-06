<?php
require_once("../../config/functions.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $staffId = mysqli_real_escape_string($conn, $_POST['staff_id']);

    // Soft delete (set status = 0)
    $query = "UPDATE inp_staff_details SET status = '0' WHERE staff_id = '$staffId'";

    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete staff.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
