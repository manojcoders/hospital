<?php
require_once("../../config/functions.php");

$msg = 0;

$prescription_id = $_POST['prescription_id'];
$medicieneName = $_POST['medicieneName'];
$MedicineCost = $_POST['MedicineCost'];
$PatientDose = $_POST['PatientDose'];
$timing = $_POST['timing'];
$duration = $_POST['duration'];
$frequency = $_POST['frequency'];
$note= $_POST['note'];




if($medicieneName != "" && $PatientDose != "" && $duration != "" ) {
    if($prescription_id != "") {
        $UpdateMenuData = mysqli_query($conn, "UPDATE prescripition SET medicine_name='$medicieneName',MedicineCost='$MedicineCost', dose='$PatientDose', timing='$timing', duration='$duration' ,frequency='$frequency',note='$note' WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
        if($UpdateMenuData) {
            $msg = 2;
        }
    } else {
        $InserMenuData = mysqli_query($conn, "INSERT INTO prescripition(medicine_name,MedicineCost, dose, timing, duration, frequency, note, status) VALUES ('$medicieneName','$MedicineCost', '$PatientDose',   '$timing','$duration','$frequency','$note', '1')") or die(mysqli_error($conn));
        if($InserMenuData) {
            $msg = 1;
        }
    }
}

echo $msg;