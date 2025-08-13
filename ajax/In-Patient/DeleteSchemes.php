<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$delete_id = $_POST['id'];

if($SessionUserId == "1" && $SessionRoleId=="1"){
    $qryDelete = mysqli_query($conn,"UPDATE inp_schemes SET status1='0' WHERE id ='$delete_id'") or die(mysqli_error($conn));
    if($qryDelete) {
        $langDeleted = 1;
    }
} else{
    $qryDelete = mysqli_query($conn,"UPDATE inp_schemes SET status1='0' WHERE org_id='$SessionOrgId' AND id ='$delete_id'") or die(mysqli_error($conn));
    if($qryDelete) {
        $langDeleted = 1;
    }
}

echo $langDeleted;
?>