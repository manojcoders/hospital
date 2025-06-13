<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionOrgId = $_SESSION['org_id'];

$bed_type_id   = $_POST['bed_type_id'] ?? '';
$bed_type_name = trim($_POST['bed_type'] ?? '');
$org_id        = $_POST['organizations_bed'] ?? $SessionOrgId;

if ($bed_type_name == '' || $org_id == '') {
    echo 0;
    exit;
}

$addorgid = "AND org_id = '$SessionOrgId'";
if ($SessionUserId == "1") {
    $addorgid = "AND org_id = '$org_id'";
}

$checkQuery = "SELECT bed_type_id FROM inp_bed_type WHERE bed_type_name = '$bed_type_name' AND status = '1' $addorgid";
if ($bed_type_id != '') {
    $checkQuery .= " AND bed_type_id != '$bed_type_id'";
}
$checkResult = mysqli_query($conn, $checkQuery) or die(mysqli_error($conn));

if (mysqli_num_rows($checkResult) > 0) {
    echo 3;
    exit;
}

$currentTime = date("Y-m-d H:i:s");

if ($bed_type_id == '') {
    $insertQuery = "
        INSERT INTO inp_bed_type (bed_type_name, org_id, created_at, created_by, status)
        VALUES ('$bed_type_name', '$org_id', '$currentTime', '$SessionUserId', '1')
    ";
    $insertResult = mysqli_query($conn, $insertQuery);
    echo $insertResult ? 1 : 0;
} else {
    $updateQuery = "
        UPDATE inp_bed_type 
        SET bed_type_name = '$bed_type_name', org_id = '$org_id', modified_at = '$currentTime', modified_by = '$SessionUserId'
        WHERE bed_type_id = '$bed_type_id'
    ";
    $updateResult = mysqli_query($conn, $updateQuery);
    echo $updateResult ? 2 : 0;
}