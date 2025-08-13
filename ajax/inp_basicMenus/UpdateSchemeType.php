<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionOrgId = $_SESSION['org_id'];

$msg = 0;

$scheme_type_id    = $_POST['scheme_type_id'] ?? '';
$scheme_type_name = escape($_POST['scheme_type']);
$org_id            = $_POST['org_id'] ?? '';

if ($scheme_type_name == '' || $org_id == '') {
    echo 0;
    exit;
}

// Organization filter condition based on user role (admin can choose org)
$addorgid = "AND org_id = '$SessionOrgId'";

if ($SessionUserId == "1") {
    $addorgid = "AND org_id = '$org_id'";
}

// Check for duplicate scheme type name within the org and active status
$checkQuery = "SELECT scheme_type_id FROM inp_scheme_type WHERE scheme_type_name = '$scheme_type_name' AND status = '1' $addorgid";
if ($scheme_type_id != '') {
    $checkQuery .= " AND scheme_type_id != '$scheme_type_id'";
}
$checkResult = mysqli_query($conn, $checkQuery) or die(mysqli_error($conn));

if (mysqli_num_rows($checkResult) > 0) {
    echo 3; // Already exists
    exit;
}

$currentTime = date("Y-m-d H:i:s");

if ($scheme_type_id == '') {
    // Insert
    $insertQuery = "
        INSERT INTO inp_scheme_type (scheme_type_name, org_id, created_at, created_by, status)
        VALUES ('$scheme_type_name', '$org_id', '$currentTime', '{$_SESSION['security_id']}', '1')
    ";
    $insertResult = mysqli_query($conn, $insertQuery);
    echo $insertResult ? 1 : 0;
} else {
    // Update
    $updateQuery = "
        UPDATE inp_scheme_type 
        SET scheme_type_name = '$scheme_type_name', org_id = '$org_id', modified_at = '$currentTime', modified_by = '{$_SESSION['security_id']}'
        WHERE scheme_type_id = '$scheme_type_id'
    ";
    $updateResult = mysqli_query($conn, $updateQuery);
    echo $updateResult ? 2 : 0;
}
?>