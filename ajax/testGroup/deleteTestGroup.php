<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$delete_id=$_POST['test_group_id'];
if($SessionUserId == "1" && $SessionRoleId=="1"){
    $qryDelete2 = mysqli_query($conn,"UPDATE test_group SET status='0' WHERE test_group_id ='$delete_id'") or die(mysqli_error($conn));
    if($qryDelete2) {
        $langDeleted = 1;
    }
} else{
    $qryDelete2 = mysqli_query($conn,"UPDATE test_group SET status='0' WHERE org_id='$SessionOrgId' AND test_group_id ='$delete_id'") or die(mysqli_error($conn));
    if($qryDelete2) {
        $langDeleted = 1;
    }
}

echo $langDeleted;
