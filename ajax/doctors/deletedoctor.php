<?php
require_once("../../config/functions.php");
$langDeleted = 0;

$delete_id = $_POST['doc_id'];

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

if($SessionUserId == "1" && $SessionRoleId=="1"){
    $qryDelete = mysqli_query($conn,"UPDATE doctors SET status='0' WHERE doc_id ='$delete_id'") or die(mysqli_error($conn));
    if($qryDelete) {
        $langDeleted = 1;
    }
} else{
    $qryDelete = mysqli_query($conn,"UPDATE doctors SET status='0' WHERE doc_id ='$delete_id' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
    if($qryDelete) {
        $langDeleted = 1;
    }
}

echo $langDeleted;
