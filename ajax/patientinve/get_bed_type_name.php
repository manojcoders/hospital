<?php
require_once "../../config/functions.php";
header('Content-Type: application/json');

session_start();
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$bed_id = $_POST['bed_id'] ?? '';
$response = null;

if ($bed_id !== '') {
    // Step 1: Get data from inp_beds
    $sql = mysqli_query($conn, "
        SELECT * FROM inp_beds 
        WHERE bed_id = '$bed_id' 
          AND org_id = '$SessionOrgId' 
          AND status = '1'
    ") or die(mysqli_error($conn));

    if ($row = mysqli_fetch_assoc($sql)) {
        // Extract IDs
        $floor_id     = $row['floor_id'];
        $ward_id      = $row['ward_id'];
        $room_type_id = $row['room_type_id'];
        $room_no_id   = $row['room_no_id'];
        $bed_no_id    = $row['bed_no_id'];
        $bed_type_id  = $row['bed_type_id'];
        $bed_price  = $row['bed_price'];

        // Step 2: Get respective names
        // Floor
        $floorSql = mysqli_query($conn, "
            SELECT floor_name FROM inp_floor 
            WHERE floor_id = '$floor_id' 
              AND org_id = '$SessionOrgId' 
              AND status = '1'
        ");
        if ($floorRow = mysqli_fetch_assoc($floorSql)) {
            $row['floor_name'] = $floorRow['floor_name'];
        }

        // Ward
        $wardSql = mysqli_query($conn, "
            SELECT ward_name FROM inp_wards 
            WHERE ward_id = '$ward_id' 
              AND org_id = '$SessionOrgId' 
              AND status = '1'
        ");
        if ($wardRow = mysqli_fetch_assoc($wardSql)) {
            $row['ward_name'] = $wardRow['ward_name'];
        }

        // Room Type
        $roomTypeSql = mysqli_query($conn, "
            SELECT room_type_name FROM inp_room_types 
            WHERE room_type_id = '$room_type_id' 
              AND org_id = '$SessionOrgId' 
              AND status = '1'
        ");
        if ($roomTypeRow = mysqli_fetch_assoc($roomTypeSql)) {
            $row['room_type_name'] = $roomTypeRow['room_type_name'];
        }

        // Room Number
        $roomNoSql = mysqli_query($conn, "
            SELECT room_no_id,room_no_name FROM inp_room_no 
            WHERE room_no_id = '$room_no_id' 
              AND org_id = '$SessionOrgId' 
              AND status = '1'
        ");
        if ($roomNoRow = mysqli_fetch_assoc($roomNoSql)) {
            $row['room_no_name'] = $roomNoRow['room_no_name'];
        }

        // Bed No
        $bedNoSql = mysqli_query($conn, "
            SELECT bed_no_name FROM inp_bed_no 
            WHERE bed_no_id = '$bed_no_id' 
              AND org_id = '$SessionOrgId' 
              AND status = '1'
        ");
        if ($bedNoRow = mysqli_fetch_assoc($bedNoSql)) {
            $row['bed_no_name'] = $bedNoRow['bed_no_name'];
        }

        // Bed Type
        $bedTypeSql = mysqli_query($conn, "
            SELECT bed_type_name FROM inp_bed_type 
            WHERE bed_type_id = '$bed_type_id' 
              AND org_id = '$SessionOrgId' 
              AND status = '1'
        ");
        if ($bedTypeRow = mysqli_fetch_assoc($bedTypeSql)) {
            $row['bed_type_name'] = $bedTypeRow['bed_type_name'];
        }

        // Step 3: Return result
        $response = $row;
    }
}

echo json_encode($response);
?>
