<?php
require_once("../../../config/functions.php");

header("Content-Type: application/json");

try {
    $doctor_note_id = $_POST['doctor_note_id'] ?? null;

    if (!$doctor_note_id) {
        echo json_encode([
            "status" => "error",
            "message" => "Missing doctor_note_id."
        ]);
        exit;
    }

    $query = "UPDATE inp_doctor_notes SET status1 = '0' WHERE doctor_note_id = '$doctor_note_id'";

    if (mysqli_query($conn, $query)) {
        echo json_encode([
            "status" => "success",
            "message" => "Doctor's data delete success."
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Failed to update status: " . mysqli_error($conn)
        ]);
    }

    mysqli_close($conn);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Server error: " . $e->getMessage()
    ]);
}
?>
