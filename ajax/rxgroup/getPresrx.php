<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$result = [];

$rx_id = $_POST['rx_group_id'];
$org_id = $_POST['org_id'];
if($rx_id != "") {
    if($SessionUserId == "1"){
        $getdoctorstime=mysqli_query($conn, "SELECT rx_group_id, medicine_name, medicine_type, unit, dosage, in_time_period, timing, frequency, duration, quantity, notes, status='1' FROM rx_groups WHERE rx_group_id='$rx_id' AND org_id='$org_id'") or die(mysqli_error($conn));
    } else{
        $getdoctorstime=mysqli_query($conn, "SELECT rx_group_id, medicine_name, medicine_type, unit, dosage, in_time_period, timing, frequency, duration, quantity, notes, status='1' FROM rx_groups WHERE rx_group_id='$rx_id' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
    }
    while ($resdoctorstime=mysqli_fetch_object($getdoctorstime)){
        $result[] = $resdoctorstime;
    }
}
echo json_encode($result);

?>

