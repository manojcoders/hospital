<?php
require_once("../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
$msg = 0;

$vitals_id           = escape($_POST['vitals_id'] ?? '');
$organizations       = escape($_POST['organizations'] ?? '');
$PatientID           = escape($_POST['PatientID'] ?? '');
$applicationID       = escape($_POST['applicationID'] ?? '');
$bpSit_systolic      = escape($_POST['bpSit_systolic'] ?? '');
$bpSit_diastolic     = escape($_POST['bpSit_diastolic'] ?? '');
$bpStand_systolic    = escape($_POST['bpStand_systolic'] ?? '');
$bpStand_diastolic   = escape($_POST['bpStand_diastolic'] ?? '');
$weight = $_POST['weight'];
$height = $_POST['height'];
$bmi = $_POST['bmi'];
$grbs                = escape($_POST['grbs'] ?? '');
$heart_rate          = escape($_POST['heart_rate'] ?? '');
$temperature         = escape($_POST['temperature'] ?? '');
$respiration_rate    = escape($_POST['respiration_rate'] ?? '');
$spO2                = escape($_POST['spO2'] ?? '');
$overview            = escape($_POST['overview'] ?? '');
$recorded_by =$_POST['recordedby'];
$recorded_on =$_POST['recordedon'];


if (!empty($vitals_id)) {
    // Update logic
    $sql = "UPDATE inp_vitals SET  bpSit_systolic='$bpSit_systolic', bpSit_diastolic='$bpSit_diastolic', bpStand_systolic='$bpStand_systolic', bpStand_diastolic='$bpStand_diastolic', weight='$weight', height='$height', bmi='$bmi',
        grbs='$grbs',heart_rate='$heart_rate',temperature='$temperature', respiration_rate='$respiration_rate',
        spo2='$spO2',patient_overview='$overview', recorded_by='$recorded_by', recorded_at='$recorded_on'
        WHERE vitals_id	='$vitals_id' AND org_id='$organizations' AND patient_id='$PatientID' AND application_id='$applicationID' AND status1='1'";

    if (mysqli_query($conn, $sql)) {
        echo 2; // Update successful
    } else {
        echo 0; // Error
    }
} else {
    // Insert logic
    $sql = "INSERT INTO inp_vitals (
        org_id, patient_id, application_id, bpSit_systolic, bpSit_diastolic,
        bpStand_systolic, bpStand_diastolic, weight, height, bmi, grbs,
        heart_rate, temperature, respiration_rate, spo2, patient_overview, recorded_by, recorded_at, created_by, updated_by
    ) VALUES (
        '$organizations', '$PatientID', '$applicationID', '$bpSit_systolic', '$bpSit_diastolic',
        '$bpStand_systolic', '$bpStand_diastolic', '$weight', '$height', '$bmi', '$grbs',
        '$heart_rate', '$temperature', '$respiration_rate', '$spO2', '$overview','$recorded_by', '$recorded_on', '$SessionUserId','$SessionUserId'
    )";

    if (mysqli_query($conn, $sql)) {
        echo 1; // Insert successful
    } else {
        echo 0; // Error
    }
}