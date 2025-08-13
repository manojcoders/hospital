<?php
require_once("../../config/functions.php");

$msg = 0;

$physician_id = $_POST['physician_id'];
$doctor_name = $_POST['doctor_name'];
$SuggestedDoctorName = $_POST['SuggestedDoctorName'];
$Doctor_id = $_POST['Doctor_id'];
// $government_id = $_POST['government_id'];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$BranchName= $_POST['BranchName'];




if($doctor_name != "" && $SuggestedDoctorName != "" && $Doctor_id != "" ) {
    if($physician_id != "") {
        $UpdateMenuData = mysqli_query($conn, "UPDATE doctor_physician SET doctor_name='$doctor_name', SuggestedDoctorName='$SuggestedDoctorName', Doctor_id='$Doctor_id', government_id='$government_id', mobile='$mobile' ,email='$email',BranchName='$BranchName' WHERE physician_id='$physician_id'") or die(mysqli_error($conn));
        if($UpdateMenuData) {
            $msg = 2;
        }
    } else {
        $InserMenuData = mysqli_query($conn, "INSERT INTO doctor_physician(doctor_name,SuggestedDoctorName, Doctor_id, government_id, mobile, email, BranchName, status) VALUES ('$doctor_name','$SuggestedDoctorName', '$Doctor_id',   '$government_id','$mobile','$email','$BranchName', '1')") or die(mysqli_error($conn));
        if($InserMenuData) {
            $msg = 1;
        }
    }
}

echo $msg;