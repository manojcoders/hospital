<?php
require_once("../../config/functions.php");

$msg = 0;

$SessionUserId   = $_SESSION['security_id'];
$SessionRoleId   = $_SESSION['role_id'];
$SessionOrgId    = $_SESSION['org_id'];
$datetime        = date('Y-m-d H:i:s');

$room_bed_id         = $_POST['room_bed_id'];
$dept_id             = $_POST['dept_id'];
$floor_number        = $_POST['floor_number'];
$ward_id             = $_POST['ward_id'];
$room_number         = $_POST['room_number'];
$number_of_beds      = $_POST['number_of_beds'];
$gender_restriction  = $_POST['gender_restriction'];
$room_features       = $_POST['room_features'];
$org_id = isset($_POST['organizations']) && $_POST['organizations'] !== "" ? $_POST['organizations'] : $SessionOrgId;

if ($SessionUserId == "1" && empty($_POST['organizations'])) {
    echo json_encode(["status" => "ORG_MISSING"]);
    exit;
}

if ($dept_id != "" && $floor_number != "" && $ward_id != "" && $room_number != "" && $number_of_beds > 0) {

    if ($room_bed_id != "") {
        // Update
        $UpdateRoomBed = mysqli_query($conn, "UPDATE inp_rooms_beds SET 
            dept_id='$dept_id',
            floor_number='$floor_number',
            ward_id='$ward_id',
            room_number='$room_number',
            number_of_beds='$number_of_beds',
            gender_restriction='$gender_restriction',
            room_features='$room_features',
            modified_by='$SessionUserId',
            org_id='$org_id' 
            WHERE room_bed_id='$room_bed_id'") or die(mysqli_error($conn));

        if ($UpdateRoomBed) {
            $msg = 2;
        }
    } else {
        // 🔍 Check for duplicate before inserting
        $CheckDuplicate = mysqli_query($conn, "SELECT * FROM inp_rooms_beds WHERE 
            org_id = '$org_id' AND 
            dept_id = '$dept_id' AND 
            floor_number = '$floor_number' AND 
            ward_id = '$ward_id' AND 
            room_number = '$room_number' AND 
            status1 = '1'");

        if (mysqli_num_rows($CheckDuplicate) > 0) {
            echo json_encode(["status" => "DUPLICATE"]);
            exit;
        }

        // Insert
        $InsertRoomBed = mysqli_query($conn, "INSERT INTO inp_rooms_beds(
            dept_id, floor_number, ward_id, room_number, 
            number_of_beds, gender_restriction, room_features, 
            created_by, modified_by, org_id, status1
        ) VALUES (
            '$dept_id','$floor_number','$ward_id','$room_number',
            '$number_of_beds','$gender_restriction','$room_features',
            '$SessionUserId','$SessionUserId','$org_id', '1')") or die(mysqli_error($conn));

        if ($InsertRoomBed) {
            $msg = 1;
        }
    }
}

echo json_encode(["status" => $msg]);
?>