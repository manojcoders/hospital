<?php
require_once "../../config/functions.php";
header('Content-Type: application/json');

$orgId = $_POST["orgId"] ?? '';
$floor = $_POST["floor"] ?? '';
$ward = $_POST["ward"] ?? '';
$SessionOrgId = $_SESSION["org_id"] ?? '';

if (empty($orgId)) {
    $orgId = $SessionOrgId;
}

if ($floor == "" ) {
    
    $query = "SELECT DISTINCT floor_number FROM inp_rooms_beds WHERE org_id='$orgId' AND status1='1'";
    $get = mysqli_query($conn, $query) or die(mysqli_error($conn));
    $floors = [];
    while ($row = mysqli_fetch_object($get)) {
        $floors[] = [ "floor" => $row->floor_number ];
    }
    echo json_encode(["data" => $floors]);

} else if ($floor != "" && $ward != "") {
    
    $query = "SELECT room_number FROM inp_rooms_beds WHERE floor_number = '$floor' AND ward_id = '$ward' AND status1 = '1'";
    $get = mysqli_query($conn, $query) or die(mysqli_error($conn));
    $rooms = [];
    while ($row = mysqli_fetch_object($get)) {
        $rooms[] = [ "roomNumber" => $row->room_number ];
    }
    echo json_encode(["data" => $rooms]);

} else if ($floor != "") {
    
    $query = "SELECT DISTINCT inp_rooms_beds.ward_id, inp_wards.ward_name 
              FROM inp_rooms_beds, inp_wards 
              WHERE inp_rooms_beds.ward_id = inp_wards.ward_id 
              AND inp_rooms_beds.floor_number = '$floor' 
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
}
?>
