<?php
require_once("../../config/functions.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shiftId = mysqli_real_escape_string($conn, $_POST['shift_id']);

    // Soft delete by setting status = 0
    $query = "UPDATE inp_shift_details SET status = '0' WHERE shift_id = '$shiftId'";

    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete shift.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
