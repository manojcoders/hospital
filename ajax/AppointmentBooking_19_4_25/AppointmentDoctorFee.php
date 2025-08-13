<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$doctors_time_id = $_POST['doctors_time_id'];
$result = [];

if ($SessionUserId == "1") { 

    $getDoctorFee = mysqli_query($conn, "SELECT * FROM doctors WHERE status = '1' AND doc_id = '$doctors_time_id'") or die(mysqli_error($conn));
} else{
    $getDoctorFee = mysqli_query($conn, "SELECT * FROM doctors WHERE status = '1' AND org_id = '$SessionOrgId' AND doc_id = '$doctors_time_id'") or die(mysqli_error($conn));
}
    while($resDoctorFee = mysqli_fetch_object($getDoctorFee)) {
        $result = $resDoctorFee->doctor_fee;
    }

echo json_encode($result);
?>