<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$delete_id = $_POST['dept_id'];

if($SessionUserId == "1" && $SessionRoleId=="1"){
    $qryDelete = mysqli_query($conn,"UPDATE department SET status='0' WHERE dept_id ='$delete_id'") or die(mysqli_error($conn));
    if($qryDelete) {
        $langDeleted = 1;
    }
} else{
    $qryDelete = mysqli_query($conn,"UPDATE department SET status='0' WHERE org_id='$SessionOrgId' AND dept_id ='$delete_id'") or die(mysqli_error($conn));
    if($qryDelete) {
        $langDeleted = 1;
    }
}

echo $langDeleted;
?>