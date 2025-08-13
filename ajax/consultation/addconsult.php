<?php
require_once("../../config/functions.php");

$msg = 0;

$consul_id = $_POST['consul_id'];
$patient_name = $_POST['patient_name'];
$date = $_POST['select_date'];
$contact_num = $_POST['contact_num'];
$consul_fee = $_POST['consul_fee'];
$doctor = $_POST['doctor'];
$showTimeSlot =$_POST['showTimeSlot'];

if($patient_name != "" && $date != "" && $contact_num != "" && $doctor != "" ) {
    if($consul_id != "") {
        $Updatecunsult = mysqli_query($conn, "UPDATE consultation SET patient_name='$patient_name', date='$date', contact='$contact_num',consul_fee='$consul_fee', doctor_name='$doctor' , availability_time='$showTimeSlot', modified_by='$SessionUserId'  WHERE consul_id='$consul_id'") or die(mysqli_error($conn));
        if($Updatecunsult) {
            $msg = 2;
        }
    } else {
        $Insertcunsult = mysqli_query($conn, "INSERT INTO consultation(patient_name, date,contact,consul_fee,doctor_name,availability_time, status,created_by,modified_by,org_id) VALUES ('$patient_name', '$date', '$contact_num','$consul_fee','$doctor','$showTimeSlot','1','$SessionUserId','$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
        if($Insertcunsult) {
            $msg = 1;
        }
    }
}

echo $msg;