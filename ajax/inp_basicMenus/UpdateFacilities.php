<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionOrgId  = $_SESSION['org_id'];

$msg = 0;

$facility_id   = $_POST['facility_id'] ?? '';
$facility_name = escape($_POST['facility_name']);
$facility_cost = escape($_POST['facility_cost']);
$org_id        = $_POST['organizations_facilities'] ?? '';

if ($facility_name == '' || $facility_cost == '' || $org_id == '') {
    echo 0;
    exit;
}

// Organization filter condition based on user role (admin can choose org)
$addorgid = "AND org_id = '$SessionOrgId'";
if ($SessionUserId == "1") {
    $addorgid = "AND org_id = '$org_id'";
}

// Check for duplicate facility name within the org and active status
$checkQuery = "SELECT facility_id FROM inp_facilities 
               WHERE facility_name = '$facility_name' 
               AND status = '1' $addorgid";

if ($facility_id != '') {
    $checkQuery .= " AND facility_id != '$facility_id'";
}

$checkResult = mysqli_query($conn, $checkQuery) or die(mysqli_error($conn));

if (mysqli_num_rows($checkResult) > 0) {
    echo 3; // Already exists
    exit;
}

$currentTime = date("Y-m-d H:i:s");

if ($facility_id == '') {
    // Insert
    $insertQuery = "
        INSERT INTO inp_facilities (facility_name, facility_cost, org_id, created_at, created_by, status)
        VALUES ('$facility_name', '$facility_cost', '$org_id', '$currentTime', '$SessionUserId', '1')
    ";
    $insertResult = mysqli_query($conn, $insertQuery);
    echo $insertResult ? 1 : 0;
} else {
    // Update
    $updateQuery = "
        UPDATE inp_facilities 
        SET facility_name = '$facility_name',
            facility_cost = '$facility_cost',
            org_id = '$org_id',
            modified_at = '$currentTime',
            modified_by = '$SessionUserId'
        WHERE facility_id = '$facility_id'
    ";
    $updateResult = mysqli_query($conn, $updateQuery);
    echo $updateResult ? 2 : 0;
}
?>