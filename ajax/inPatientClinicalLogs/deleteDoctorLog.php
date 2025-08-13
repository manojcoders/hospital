<?php
require_once("../../config/functions.php");

$langDeleted = 0;

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$delete_id = $_POST['doctor_log_id'];

$addorgid = "AND org_id = '$SessionOrgId'";

if ($SessionUserId == "1") {
    $addorgid = "";
}

$qryDelete = mysqli_query($conn, "UPDATE inp_doctor_visit_logs SET status1 = '0' WHERE id = '$delete_id' $addorgid") or die(mysqli_error($conn));
$qryDeleteCharges = mysqli_query($conn, "
        UPDATE inp_charges 
        SET status1 = '0' 
        WHERE charge_name='$delete_id'
        $addorgid
    ");
if ($qryDelete && $qryDeleteCharges) {
        $langDeleted = 1;
    }

echo $langDeleted;
?>