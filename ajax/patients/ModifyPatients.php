<?php
require_once("../../config/functions.php");

$msg = 0;

$patient_id = $_POST['patient_id'];
$patient_name = $_POST['patient_name'];
$gender_type = $_POST['gender_type'];
$age_type = $_POST['age_type'];
$mobile_type = $_POST['mobile_type'];
$email_type = $_POST['email_type'];
$height_type = $_POST['height_type'];
$weight_type = $_POST['weight_type'];
$existing_type = $_POST['existing_type'];
$bloodGroup_type = $_POST['bloodGroup_type'];
$referred_type = $_POST['referred_type'];
$channel_type = $_POST['channel_type'];
$address_type = $_POST['address_type'];

if($patient_name != "" && $gender_type != "" && $age_type != "" ) {
    if($patient_id != "") {
        $UpdatePatientData = mysqli_query($conn, "UPDATE patients SET patientName='$patient_name', gender='$gender_type', age='$age_type', mobile='$mobile_type', email='$email_type', height='$height_type', weight='$weight_type',existingID='$existing_type',bloodGroup='$bloodGroup_type',referredBy='$referred_type',channel='$channel_type',address='$address_type', modified_by='$SessionUserId',created_by='$SessionUserId' WHERE patient_id='$patient_id'") or die(mysqli_error($conn));
        if($UpdatePatientData) {
            $msg = 2;
        }
    } else {
        $InsertPatientData = mysqli_query($conn, "INSERT INTO patients(patient_id, patientName, Gender, age, mobile, email, height, weight, existingID, bloodGroup, referredBy, channel, address, status, create_date_time, created_by, modified_by, modified_date_time) VALUES ('$patient_id','$patient_name','$gender_type','$age_type','$mobile_type','$email_type','$height_type','$weight_type','$existing_type','$bloodGroup_type','$referred_type','$channel_type','$address_type','1','$datetime','$SessionUserId','$SessionUserId','$SessionUserId')") or die(mysqli_error($conn));
        if($InsertPatientData) {
            $msg = 1;
        }
    }
}

echo $msg;
// $InsertPatientData = mysqli_query($conn, "INSERT INTO patients(patient_id,patientName, Gender, age, mobile, email, height, weight, existingID, bloodGroup, referredBy, channel, address, status, create_date_time, created_by, modified_by, modified_date_time) VALUES ('$patient_id','$patient_name', '$gender_type', '$age_type', '$mobile_type', '$email_type', '$height_type', '$weight_type','$existing_type','$bloodGroup_type','$referred_type','$channel_type','$address_type','1', '$datetime','$SessionUserId', '$SessionUserId')") or die(mysqli_error($conn));