<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionOrgId = $_SESSION['org_id'];

$msg = 0;

$floor_id      = $_POST['floor_id'] ?? '';
$floor_number  = trim($_POST['floor_number'] ?? '');
$org_id        = $_POST['org_id'] ?? '';

if ($floor_number == '' || $org_id == '') {
    echo 0;
    exit;
}

// Organization condition
$addorgid = "AND org_id = '$SessionOrgId'";
if ($SessionUserId == "1") {
    $addorgid = "AND org_id = '$org_id'";
}

// Check for duplicate floor number in the same org
$checkQuery = "SELECT floor_id FROM inp_floor WHERE floor_name = '$floor_number' AND status = '1' $addorgid";
if ($floor_id != '') {
    $checkQuery .= " AND floor_id != '$floor_id'";
}
$checkResult = mysqli_query($conn, $checkQuery) or die(mysqli_error($conn));

if (mysqli_num_rows($checkResult) > 0) {
    echo 3; // Already exists
    exit;
}

$currentTime = date("Y-m-d H:i:s");

if ($floor_id == '') {
    // Insert
    $insertQuery = "
        INSERT INTO inp_floor (floor_name, org_id, created_at, created_by, status)
        VALUES ('$floor_number', '$org_id', '$currentTime', '{$_SESSION['security_id']}', '1')
    ";
    $insertResult = mysqli_query($conn, $insertQuery);
    echo $insertResult ? 1 : 0;
} else {
    // Update
    $updateQuery = "
        UPDATE inp_floor
        SET floor_name = '$floor_number', org_id = '$org_id', modified_at = '$currentTime', modified_by = '{$_SESSION['security_id']}'
        WHERE floor_id = '$floor_id'
    ";
    $updateResult = mysqli_query($conn, $updateQuery);
    echo $updateResult ? 2 : 0;
}
?>