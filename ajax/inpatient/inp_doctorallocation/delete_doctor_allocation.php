<?php
require_once("../../../config/functions.php");

if (isset($_POST['appoint_id'])) {
    $appoint_id = mysqli_real_escape_string($conn, $_POST['appoint_id']);

    $update = mysqli_query($conn, "UPDATE inp_doctor_allocation SET status1 = '0' WHERE doctor_allocation_id = '$appoint_id'");

    if ($update) {
        echo json_encode(["status" => "success", "message" => "Appointment deleted successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to delete appointment."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
}
exit;
?>