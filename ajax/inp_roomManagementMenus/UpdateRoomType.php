<?php
session_start();
require_once("../../config/functions.php");

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id'] ?? '';

$room_type_id   = $_POST['room_type_id'] ?? '';
$room_type_name = trim($_POST['room_type'] ?? '');
$org_id         = $_POST['organizations_room'] ?? $SessionOrgId;

// Debugging Step 1: Input check
if ($room_type_name == '' || $org_id == '') {
    echo "ERROR: Input missing - room_type or org_id empty";
    exit;
}

$addorgid = "AND org_id = '$SessionOrgId'";
if ($SessionUserId == "1") {
    $addorgid = "AND org_id = '$org_id'";
}

$checkQuery = "SELECT room_type_id FROM inp_room_types WHERE room_type_name = '$room_type_name' AND status = '1' $addorgid";
if ($room_type_id != '') {
    $checkQuery .= " AND room_type_id != '$room_type_id'";
}
$checkResult = mysqli_query($conn, $checkQuery) or die("ERROR in checkQuery: " . mysqli_error($conn));

if (mysqli_num_rows($checkResult) > 0) {
    echo "ERROR: Room type already exists";
    exit;
}

$currentTime = date("Y-m-d H:i:s");

// Debugging Step 2: Check insert/update
if ($room_type_id == '') {
    $insertQuery = "
        INSERT INTO inp_room_types (room_type_name, org_id, created_at, created_by, status)
        VALUES ('$room_type_name', '$org_id', '$currentTime', '$SessionUserId', '1')
    ";
    $insertResult = mysqli_query($conn, $insertQuery);
    if (!$insertResult) {
        echo "ERROR in insertQuery: " . mysqli_error($conn);
        exit;
    }
    echo 1;
} else {
    $updateQuery = "
        UPDATE inp_room_types 
        SET room_type_name = '$room_type_name', org_id = '$org_id', modified_at = '$currentTime', modified_by = '$SessionUserId'
        WHERE room_type_id = '$room_type_id'
    ";
    $updateResult = mysqli_query($conn, $updateQuery);
    if (!$updateResult) {
        echo "ERROR in updateQuery: " . mysqli_error($conn);
        exit;
    }
    echo 2;
}