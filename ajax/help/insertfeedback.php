<?php
require_once("../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$msg = 0;

$feedback = $_POST['feedback'];
if($feedback == ""){
    $msg = 2;
}else{
$Insersupport = mysqli_query($conn, "INSERT INTO support(feedback,status,created_by, modified_by,org_id) VALUES ('$feedback','1','$SessionUserId','$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
$msg = 1;
}


echo $msg;
?>