<?php

require_once("../../config/functions.php");

$patient_id=$_POST['patient_id'];
$patient_type=$_POST['patient_type'];
$patient_name=$_POST['patient_name'];
$date=$_POST['date'];

$result=[];
$getpatient=mysqli_query($conn, "SELECT * FROM patientdetails WHERE status='1' AND patient_id") or die(mysqli_error($conn));
while ($respatient = mysqli_fetch_object($getpatient)){
    $result[] = $respatient;
}

echo json_encode($result);
?>