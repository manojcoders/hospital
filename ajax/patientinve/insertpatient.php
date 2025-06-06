<?php
require_once("../../config/functions.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$SessionOrgId = $_SESSION['org_id'];
$SessionUserId = $_SESSION['user_id'];

// Get POST data
$patient_id       = $_POST['patient_id'] ?? '';
$application_id   = $_POST['application_id'] ?? '';
$patient_name     = $_POST['patient_name'] ?? '';
$room_number      = $_POST['room_name'] ?? '';
$bed_number       = $_POST['bed_number'] ?? '';
$room_type        = $_POST['bed_type'] ?? '';
$bed_id           = $_POST['bed_id'] ?? '';
$extra_charge     = $_POST['extra_charge'] ?? '';
$final_room       = $_POST['final_charge'] ?? '';
$allocation_start = $_POST['start_date'] ?? '';
$allocation_end   = $_POST['end_date'] ?? '';
$ward_name        = $_POST['ward_name'] ?? '';
$note             = $_POST['note'] ?? '';
$previousroom     = $_POST['previousroom'] ?? '';
$room_allocation_id = $_POST['room_allocation_id'] ?? '';

$patient_id       = mysqli_real_escape_string($conn, $patient_id);
$application_id   = mysqli_real_escape_string($conn, $application_id);
$patient_name     = mysqli_real_escape_string($conn, $patient_name);
$room_number      = mysqli_real_escape_string($conn, $room_number);
$bed_number       = mysqli_real_escape_string($conn, $bed_number);
$room_type        = mysqli_real_escape_string($conn, $room_type);
$bed_id           = mysqli_real_escape_string($conn, $bed_id);
$extra_charge     = mysqli_real_escape_string($conn, $extra_charge);
$final_room       = mysqli_real_escape_string($conn, $final_room);
$allocation_start = mysqli_real_escape_string($conn, $allocation_start);
$allocation_end   = mysqli_real_escape_string($conn, $allocation_end);
$ward_name        = mysqli_real_escape_string($conn, $ward_name);
$note             = mysqli_real_escape_string($conn, $note);
$previousroom     = mysqli_real_escape_string($conn, $previousroom);
$room_allocation_id = mysqli_real_escape_string($conn, $room_allocation_id);

// 🔍 Duplicate Check in inp_room_allocation
$check_duplicate_query = "SELECT * FROM inp_room_allocation 
    WHERE allocation_start = '$allocation_start'
      AND allocation_end = '$allocation_end'
      AND patient_name  = '$patient_name'
      AND patient_id = '$patient_id'
      AND application_id = '$application_id'
      AND room_number = '$room_number'
      AND bed_id = '$bed_id'
      AND org_id = '$SessionOrgId'
      AND modified_by = '$SessionUserId'";

$check_result = mysqli_query($conn, $check_duplicate_query);

if (mysqli_num_rows($check_result) > 0) {
    echo 'duplicate'; //  Duplicate allocation found
    mysqli_close($conn);
    exit;
}

//  Insert or Update
if (!empty($room_allocation_id)) {
    // Update existing allocation
    $sql = "UPDATE inp_room_allocation SET
            patient_id = '$patient_id',
            application_id = '$application_id',
            patient_name = '$patient_name',
            room_number = '$room_number',
            bed_number = '$bed_number',
            room_type = '$room_type',
            bed_id = '$bed_id',
            extra_charge = '$extra_charge',
            final_room = '$final_room',
            allocation_start = '$allocation_start',
            allocation_end = '$allocation_end',
            ward_name = '$ward_name',
            note = '$note',
            previousroom = '$previousroom'
            WHERE room_allocation_id = '$room_allocation_id'";

    if (mysqli_query($conn, $sql)) {
        echo 2; // Updated successfully
    } else {
        echo 'error: ' . mysqli_error($conn);
    }
} else {
    // Insert new allocation
    $sql = "INSERT INTO inp_room_allocation 
            (patient_id, application_id,patient_name, room_number, bed_number, room_type, bed_id, extra_charge, final_room, allocation_start, allocation_end, ward_name, note, previousroom, org_id, modified_by) 
            VALUES
            ('$patient_id', '$application_id','$patient_name', '$room_number', '$bed_number', '$room_type', '$bed_id', '$extra_charge', '$final_room', '$allocation_start', '$allocation_end', '$ward_name', '$note', '$previousroom', '$SessionOrgId', '$SessionUserId')";

    if (mysqli_query($conn, $sql)) {
        echo 1; // Inserted successfully
    } else {
        echo 'error: ' . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
