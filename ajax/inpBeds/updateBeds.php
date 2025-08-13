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

$bedId    = escape($_POST["bedId"] ?? "");
$floor    = escape($_POST["floor"] ?? "");
$ward     = escape($_POST["ward"] ?? "");
$room     = escape($_POST["room"] ?? "");
$roomType = escape($_POST["roomType"] ?? "");
$bed      = escape($_POST["bed"] ?? "");
$type     = escape($_POST["type"] ?? "");
$price    = escape($_POST["price"] ?? "");

$callType = escape($_POST["callType"] ?? "");

if (empty($bedId)) {
    echo json_encode([
        "status" => "error",
        "message" => "Bed ID is required.",
    ]);
    exit();
}

// ✅ Fetch ward_type from inp_wards
$wardType = '';
$wardQuery = mysqli_query($conn, "SELECT ward_type FROM inp_wards WHERE ward_id = '$ward' AND status = '1' LIMIT 1");
if ($wardQuery && mysqli_num_rows($wardQuery) > 0) {
    $wardRow = mysqli_fetch_assoc($wardQuery);
    $wardType = $wardRow['ward_type'];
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
            "message" => "Failed to delete bed: " . mysqli_error($conn),
        ]);
    }
} else {
    // ✅ Include ward_type in the update query
    $query = "
        UPDATE inp_beds 
        SET 
            floor_id = '$floor',
            ward_id = '$ward',
            ward_type = '$wardType',
            room_no_id = '$room',
            room_type_id = '$roomType',
            bed_no_id = '$bed',
            bed_type_id = '$type',
            bed_price = '$price',
            org_id = '$orgId' 
        WHERE bed_id = '$bedId'
    ";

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
