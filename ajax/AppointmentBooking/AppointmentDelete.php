<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$langDeleted = 0;

$appoint_id= $_POST['appoint_id'];

if($SessionUserId == "1" && $SessionRoleId=="1"){
    $AppointmentQryDelete = mysqli_query($conn,"UPDATE appointment_online SET appoint_status='0' WHERE appoint_id  ='$appoint_id'") or die(mysqli_error($conn));
    if($AppointmentQryDelete) {
        $langDeleted = 1;
    }
} else{
    $AppointmentQryDelete = mysqli_query($conn,"UPDATE appointment_online SET appoint_status='0' WHERE appoint_id  ='$appoint_id' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
    if($AppointmentQryDelete) {
        $langDeleted = 1;
    }
}

echo $langDeleted;
?>