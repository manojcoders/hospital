<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
    
$langDeleted = 0;

$delete_id = $_POST['rx_group_id'];

if($SessionUserId == "1" && $SessionRoleId=="1"){
    $qryDelete = mysqli_query($conn,"UPDATE rx_groups_names SET status='0' WHERE rx_group_id='$delete_id'") or die(mysqli_error($conn));
    
    $qryDelete1 = mysqli_query($conn,"UPDATE rx_groups SET status='0' WHERE rx_group_id='$delete_id' ") or die(mysqli_error($conn));
    if($qryDelete&$qryDelete1) {
        $langDeleted = 1;
    }
} else{
    $qryDelete = mysqli_query($conn,"UPDATE rx_groups_names SET status='0' WHERE rx_group_id='$delete_id' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
    
    $qryDelete1 = mysqli_query($conn,"UPDATE rx_groups SET status='0' WHERE rx_group_id='$delete_id' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
    if($qryDelete&$qryDelete1) {
        $langDeleted = 1;
    }
}

echo $langDeleted;
