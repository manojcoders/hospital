<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$delete_id = $_POST['test_id'];

$addorgid= "AND org_id='$SessionOrgId'";

if($SessionUserId == "1"){
$addorgid="";
}

    $qryDelete = mysqli_query($conn,"UPDATE tests SET status='0' WHERE test_id ='$delete_id' $addorgid") or die(mysqli_error($conn));
    if($qryDelete) {
        $langDeleted = 1;
    }


echo $langDeleted;
?>