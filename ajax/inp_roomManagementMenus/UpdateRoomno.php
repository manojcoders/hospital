<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id'] ?? '';

$room_no_id = $_POST['room_no_id'] ?? '';
$room_name  = trim($_POST['room_name'] ?? '');
$org_id     = $_POST['org_id'] ?? '';

if ($room_name === '' || $org_id === '') {
    echo 0; // Missing required fields
    exit;
}

// Organization condition check
$addorgid = "AND org_id = '$SessionOrgId'";
if ($SessionUserId == "1") {
    $addorgid = "AND org_id = '$org_id'";
}

// Check for duplicate room number (excluding current ID if editing)
$checkQuery = "
    SELECT room_no_id 
    FROM inp_room_no 
    WHERE room_no_name = '$room_name' 
      AND status = '1' 
      $addorgid
";
if ($room_no_id !== '') {
    $checkQuery .= " AND room_no_id != '$room_no_id'";
}

$checkResult = mysqli_query($conn, $checkQuery) or die(mysqli_error($conn));
if (mysqli_num_rows($checkResult) > 0) {
    echo 3; // Duplicate entry
    exit;
}

$currentTime = date("Y-m-d H:i:s");

if ($room_no_id === '') {
    // Insert new record
    $insertQuery = "
        INSERT INTO inp_room_no (room_no_name, org_id, created_at, created_by, status)
        VALUES ('$room_name', '$org_id', '$currentTime', '$SessionUserId', '1')
    ";
    $insertResult = mysqli_query($conn, $insertQuery);
    echo $insertResult ? 1 : 0; // 1 = Insert success, 0 = Insert fail
} else {
    // Update existing record
    $updateQuery = "
        UPDATE inp_room_no 
        SET room_no_name = '$room_name', 
            org_id = '$org_id', 
            modified_at = '$currentTime', 
            modified_by = '$SessionUserId'
        WHERE room_no_id = '$room_no_id'
    ";
    $updateResult = mysqli_query($conn, $updateQuery);
    echo $updateResult ? 2 : 0; // 2 = Update success, 0 = Update fail
}
?>