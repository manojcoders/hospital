<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionOrgId  = $_SESSION['org_id'];

$msg = 0;

$procedure_type_id = $_POST['procedure_type_id'] ?? '';
$procedure_type = escape($_POST['procedure_type']);
$org_id            = $_POST['org_id'] ?? '';

if ($procedure_type == '' || $org_id == '') {
    echo 0;
    exit;
}

// Determine organization filter based on admin or regular user
$addorgid = "AND org_id = '$SessionOrgId'";
if ($SessionUserId == "1") {
    $addorgid = "AND org_id = '$org_id'";
}

// Check for duplicate procedure type within same org and active status
$checkQuery = "SELECT procedure_type_id FROM inp_procedure_type WHERE procedure_type_name = '$procedure_type' AND status = '1' $addorgid";
if ($procedure_type_id != '') {
    $checkQuery .= " AND procedure_type_id != '$procedure_type_id'";
}

$checkResult = mysqli_query($conn, $checkQuery) or die(mysqli_error($conn));
if (mysqli_num_rows($checkResult) > 0) {
    echo 3; // Duplicate found
    exit;
}

$currentTime = date("Y-m-d H:i:s");

if ($procedure_type_id == '') {
    // Insert new procedure type
    $insertQuery = "
        INSERT INTO inp_procedure_type (procedure_type_name, org_id, created_at, created_by, status)
        VALUES ('$procedure_type', '$org_id', '$currentTime', '$SessionUserId', '1')
    ";
    $insertResult = mysqli_query($conn, $insertQuery);
    echo $insertResult ? 1 : 0;
} else {
    // Update existing procedure type
    $updateQuery = "
        UPDATE inp_procedure_type
        SET procedure_type_name = '$procedure_type', org_id = '$org_id', modified_at = '$currentTime', modified_by = '$SessionUserId'
        WHERE procedure_type_id = '$procedure_type_id'
    ";
    $updateResult = mysqli_query($conn, $updateQuery);
    echo $updateResult ? 2 : 0;
}
?>