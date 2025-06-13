<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionOrgId  = $_SESSION['org_id'];

$bed_id      = $_POST['bed_id'] ?? '';
$bed_name    = trim($_POST['bed_number'] ?? '');
$org_id      = $_POST['organizations_bed_no'] ?? '';
file_put_contents('debug_post.txt', print_r($_POST, true));

if ($bed_name == '' || $org_id == '') {
    echo 0;
    exit;
}

// Superadmin can insert for any organization, others only for their org
$org_condition = "AND org_id = '$SessionOrgId'";
if ($SessionUserId == "1") {
    $org_condition = "AND org_id = '$org_id'";
}

// Check for duplicates within the same org
$checkQuery = "SELECT bed_no_id FROM inp_bed_no WHERE bed_no_name = '$bed_name' AND status = '1' $org_condition";
if ($bed_id != '') {
    $checkQuery .= " AND bed_no_id != '$bed_id'";
}
$checkResult = mysqli_query($conn, $checkQuery) or die(mysqli_error($conn));
if (mysqli_num_rows($checkResult) > 0) {
    echo 3; // Duplicate bed number
    exit;
}

$currentTime = date("Y-m-d H:i:s");

if ($bed_id == '') {
    // Insert
    $insertQuery = "
        INSERT INTO inp_bed_no (bed_no_name, org_id, created_at, created_by, status)
        VALUES ('$bed_name', '$org_id', '$currentTime', '$SessionUserId', '1')
    ";
    $insertResult = mysqli_query($conn, $insertQuery);
    echo $insertResult ? 1 : 0;
} else {
    // Update
    $updateQuery = "
        UPDATE inp_bed_no 
        SET bed_no_name = '$bed_name', org_id = '$org_id', modified_at = '$currentTime', modified_by = '$SessionUserId'
        WHERE bed_no_id = '$bed_id'
    ";
    $updateResult = mysqli_query($conn, $updateQuery);
    echo $updateResult ? 2 : 0;
}
?>