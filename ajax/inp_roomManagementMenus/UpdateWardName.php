<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionOrgId = $_SESSION['org_id'];

$msg = 0;

$ward_id    = $_POST['ward_id'] ?? '';
$ward_name  = trim($_POST['ward_name'] ?? '');
$ward_type  = $_POST['ward_type'] ?? ''; // ✅ new line
$org_id     = $_POST['org_id'] ?? '';


if ($ward_name == '' || $org_id == '' || $ward_type == '') {
    echo 0;
    exit;
}
// Organization filter condition based on user role (admin can choose org)
$addorgid = "AND org_id = '$SessionOrgId'";

if ($SessionUserId == "1") {
    $addorgid = "AND org_id = '$org_id'";
}

// Check for duplicate ward name within the org and active status
$checkQuery = "SELECT ward_id FROM inp_wards WHERE ward_name = '$ward_name' AND status = '1' $addorgid";
if ($ward_id != '') {
    $checkQuery .= " AND ward_id != '$ward_id'";
}
$checkResult = mysqli_query($conn, $checkQuery) or die(mysqli_error($conn));

if (mysqli_num_rows($checkResult) > 0) {
    echo 3; // Already exists
    exit;
}

$currentTime = date("Y-m-d H:i:s");

if ($ward_id == '') {
    // Insert
    $insertQuery = "
    INSERT INTO inp_wards (ward_name, ward_type, org_id, created_at, created_by, status)
    VALUES ('$ward_name', '$ward_type', '$org_id', '$currentTime', '{$_SESSION['security_id']}', '1')
";
    $insertResult = mysqli_query($conn, $insertQuery);
    echo $insertResult ? 1 : 0;
} else {
    // Update
    $updateQuery = "
    UPDATE inp_wards 
    SET ward_name = '$ward_name', ward_type = '$ward_type', org_id = '$org_id', modified_at = '$currentTime', modified_by = '{$_SESSION['security_id']}'
    WHERE ward_id = '$ward_id'
";
    $updateResult = mysqli_query($conn, $updateQuery);
    echo $updateResult ? 2 : 0;
}
?>