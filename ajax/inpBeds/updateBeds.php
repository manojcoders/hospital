<?php
require_once "../../config/functions.php";
header("Content-Type: application/json");

$orgId = $_POST["orgId"] ?? "";
$floor = $_POST["floor"] ?? "";
$ward = $_POST["ward"] ?? "";
$SessionOrgId = $_SESSION["org_id"] ?? "";

if (empty($orgId)) {
    $orgId = $SessionOrgId;
}

$bedId = $_POST["bedId"] ?? "";
$floor = $_POST["floor"] ?? "";
$ward = $_POST["ward"] ?? "";
$room = $_POST["room"] ?? "";
$roomType = $_POST["roomType"] ?? "";
$bed = $_POST["bed"] ?? "";
$type = $_POST["type"] ?? "";
$price = $_POST["price"] ?? "";

$callType = $_POST["callType"];

if (empty($bedId)) {
    echo json_encode([
        "status" => "error",
        "message" => "Bed ID is required.",
    ]);
    exit();
}

if ($callType == "del") {
    $query = "UPDATE inp_beds SET status = '0' WHERE bed_id = '$bedId'";
    if (mysqli_query($conn, $query)) {
        echo json_encode([
            "status" => "success",
            "message" => "Bed deleted successfully.",
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Failed to deleted bed: " . mysqli_error($conn),
        ]);
    }
} else {
    $query = "UPDATE inp_beds SET floor_id = '$floor', ward_id = '$ward', room_no_id = '$room', room_type_id = '$roomType', bed_no_id = '$bed', bed_type_id = '$type', bed_price = '$price', org_id = '$orgId' WHERE bed_id = '$bedId'";
    if (mysqli_query($conn, $query)) {
        echo json_encode([
            "status" => "success",
            "message" => "Bed details updated successfully.",
            "query" => $query,
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Failed to update bed: " . mysqli_error($conn),
        ]);
    }
}

?>
