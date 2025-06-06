<?php
require_once("../../config/functions.php");

$msg = 0;

$SessionUserId   = $_SESSION['security_id'];
$SessionRoleId   = $_SESSION['role_id'];
$SessionOrgId    = $_SESSION['org_id'];
$datetime        = date('Y-m-d H:i:s');

$room_bed_id         = $_POST['room_bed_id'];
$department          = $_POST['department'];
$floor_number        = $_POST['floor_number'];
$ward_name           = $_POST['ward_name']; // moved above
$room_number         = $_POST['room_number']; // moved below
$number_of_beds      = $_POST['number_of_beds'];
$gender_restriction  = $_POST['gender_restriction'];
$room_features       = $_POST['room_features'];
$beds                = $_POST['beds'];
$org_id = isset($_POST['organizations']) && $_POST['organizations'] !== "" ? $_POST['organizations'] : $SessionOrgId;

if ($SessionUserId == "1" && empty($_POST['organizations'])) {
    echo json_encode(["status" => "ORG_MISSING"]);
    exit;
}

if ($department != "" && $floor_number != "" && $ward_name != "" && $room_number != "" && $number_of_beds > 0) {
    $beds_json = json_encode($beds);

    if ($room_bed_id != "") {
        // Update
        $UpdateRoomBed = mysqli_query($conn, "UPDATE inp_rooms_beds SET 
            department='$department',
            floor_number='$floor_number',
            ward_name='$ward_name', -- moved up
            room_number='$room_number',
            number_of_beds='$number_of_beds',
            gender_restriction='$gender_restriction',
            room_features='$room_features',
            beds='$beds_json',
            modified_by='$SessionUserId',
            org_id='$org_id' 
            WHERE room_bed_id='$room_bed_id'") or die(mysqli_error($conn));

        if ($UpdateRoomBed) {
            $msg = 2;
        }
    } else {
        // Insert
        $InsertRoomBed = mysqli_query($conn, "INSERT INTO inp_rooms_beds(
            department, floor_number, ward_name, room_number, 
            number_of_beds, gender_restriction, room_features, beds, 
            created_by, modified_by, org_id, status1
        ) VALUES (
            '$department','$floor_number','$ward_name','$room_number',
            '$number_of_beds','$gender_restriction','$room_features','$beds_json',
            '$SessionUserId','$SessionUserId','$org_id', '1')") or die(mysqli_error($conn));

        if ($InsertRoomBed) {
            $msg = 1;
        }
    }
}

echo json_encode(["status" => $msg]);
?>