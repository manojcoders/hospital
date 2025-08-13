<?php
require_once("../../config/functions.php");

$getAppointmentData = mysqli_query($conn, "SELECT * FROM appointment_online WHERE visitor_status='1' AND org_id='$SessionOrgId' AND appoint_date='$currentDate' ORDER BY appoint_id ASC") or die(mysqli_error($conn));
$i = 1;
$resAppointmentData = mysqli_fetch_object($getAppointmentData)
?>

<div class="card" >
    <div class="card-body btn btn-outline-primary">
        <p>  <b><?=$resAppointmentData->appoint_unicode?></b> </p>
        <p>  <b><?=$resAppointmentData->patient_name?></b> </p>
        <p> NEXT </p>
    </div>
</div>










