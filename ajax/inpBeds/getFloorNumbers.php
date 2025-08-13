<?php
require_once "../../config/functions.php";
header('Content-Type: application/json');

$org_id = $_POST["orgId"] ?? '';
$floor = $_POST["floor"] ?? '';
$ward = $_POST["ward"] ?? '';
$roomtype = $_POST["roomtype"] ?? '';
$action = $_POST["action"] ?? '';

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];


$orgId = ($SessionUserId == "1" && $SessionRoleId == "1") ? $org_id : $SessionOrgId;

if ($floor == "" && $action == '1' ) {
    $query = "SELECT floor_id, floor_name FROM inp_floor WHERE org_id='$orgId' AND status='1'";
    $get = mysqli_query($conn, $query) or die(mysqli_error($conn));

    $floors = [];
    while ($row = mysqli_fetch_object($get)) {
        $floors[] = [
            "floor_id" => $row->floor_id,
            "floor_name" => $row->floor_name
        ];
    }

    echo json_encode(["data" => $floors]);

} else if ($floor != "" && $ward != "" && $roomtype != "" && $action == '4') {
    
        $query = "SELECT DISTINCT b.room_no_id, r.room_no_name
                FROM inp_rooms_beds b
                JOIN inp_room_no r ON b.room_no_id = r.room_no_id
                WHERE b.floor_id = '$floor'
                    AND b.ward_id = '$ward'
                    AND b.room_type_id = '$roomtype'
                    AND b.status1 = '1'
                    AND r.org_id = '$orgId'";

        $get = mysqli_query($conn, $query) or die(mysqli_error($conn));

        $rooms = [];
        while ($row = mysqli_fetch_object($get)) {
            $rooms[] = [
                "roomId" => $row->room_no_id,
                "roomName" => $row->room_no_name
            ];
        }

        echo json_encode(["data" => $rooms]);


} else if ($floor != "" && $action == '2') {
    
    $query = "SELECT DISTINCT inp_rooms_beds.ward_id, inp_wards.ward_name 
              FROM inp_rooms_beds, inp_wards 
              WHERE inp_rooms_beds.ward_id = inp_wards.ward_id 
              AND inp_rooms_beds.floor_id = '$floor' 
              AND inp_rooms_beds.org_id = '$orgId' 
              AND inp_rooms_beds.status1 = '1'";
    $get = mysqli_query($conn, $query) or die(mysqli_error($conn));
    $wards = [];
    while ($row = mysqli_fetch_object($get)) {
        $wards[] = [
            "ward" => $row->ward_id,
            "wardName" => $row->ward_name,
        ];
    }
    echo json_encode(["data" => $wards]);
} else if ($floor != "" && $ward != "" && $action == '3'){
    $query = "SELECT DISTINCT rt.room_type_id, rt.room_type_name
              FROM inp_rooms_beds b
              JOIN inp_room_types rt ON rt.room_type_id = b.room_type_id
              WHERE b.floor_id = '$floor'
                AND b.ward_id = '$ward'
                AND b.org_id = '$orgId'
                AND b.status1 = '1'";

    $get = mysqli_query($conn, $query) or die(mysqli_error($conn));

    $roomTypes = [];
    while ($row = mysqli_fetch_object($get)) {
        $roomTypes[] = [
            "roomTypeId" => $row->room_type_id,
            "roomType" => $row->room_type_name
        ];
    }

    echo json_encode(["data" => $roomTypes]);
}
?>
