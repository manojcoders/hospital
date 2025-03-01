<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$result = [];
$customValue = $_POST['customValue'];
// echo $customValue;
$appointId = $_POST['appointId'];

if($SessionUserId == "1"){
    // echo "SELECT DISTINCT(mobile_number), appoint_unicode,appoint_register_id,gender,appoint_date,systolic,diastolic,temperature,glucose_level,age,patient_email,amount_method,appoint_id,org_id FROM appointment_online WHERE appoint_status='1' AND appoint_id='$customValue'";
    $getAppoint = mysqli_query($conn, "SELECT DISTINCT(mobile_number), appoint_unicode,appoint_register_id,gender,appoint_date,systolic,diastolic,temperature,glucose_level,age,patient_email,amount_method,appoint_id,org_id FROM appointment_online WHERE appoint_status='1' AND appoint_id='$customValue'") or die(mysqli_error($conn));
} else{
    $getAppoint = mysqli_query($conn, "SELECT DISTINCT(mobile_number), appoint_unicode,appoint_register_id,gender,appoint_date,systolic,diastolic,temperature,glucose_level,age,patient_email,amount_method,appoint_id,org_id FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId' AND appoint_id='$customValue'") or die(mysqli_error($conn));
}
// return;
$uniqueCombinations = array(); 
while ($resAppoint = mysqli_fetch_object($getAppoint)) {
    $old_date = $resAppoint->appoint_date;
    $currentDate;
    $diff = strtotime($currentDate) - strtotime($old_date);
    $daysDifference = $diff / (60 * 60 * 24);
    $Key = $resAppoint->appoint_id;
    if($daysDifference > 10){
        $Id = $appointId;
        $Keyvalue = "";
    } else{
        $Id = $resAppoint->appoint_register_id;
        $Keyvalue = $Key;
    }

    

    $combination = $resAppoint->mobile_number . "_" . $resAppoint->appoint_unicode;

    if (!in_array($combination, $uniqueCombinations)) {
        $uniqueCombinations[] = $combination; 
        $result[] = array(
            'appoint_id' => $Keyvalue,
            'mobile_number' => $resAppoint->mobile_number,
            'appoint_unicode' => $resAppoint->appoint_unicode,
            'appoint_register_id' => $Id,
            'gender' => $resAppoint->gender,
            'appoint_date' => $old_date,
            'systolic' => $resAppoint->systolic,
            'diastolic' => $resAppoint->diastolic,
            'temperature' => $resAppoint->temperature,
            'glucose_level' => $resAppoint->glucose_level,
            'patient_age' => $resAppoint->age,
            'patient_email' => $resAppoint->patient_email,
            'payment_type' => $resAppoint->amount_method,
            'daysDifference' => $daysDifference,
            'org_id' => $resAppoint->org_id,
            'org_name' => getUserNameByOrgId($conn, $resAppoint->org_id),
        );
    }
}


echo json_encode($result);


?>
