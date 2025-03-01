<?php
require_once "../config/functions.php";

$result = [];

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];


$atmt_id = $_POST['atmt_id'];
$appointID = $_POST['appoint_id'];
$appointment_id = $_POST['appointment_id'];
$patient_id = $_POST['patient_id'];
$payment_method = $_POST['payment_method'];
$payment = $_POST['payment'];
$patient_name = $_POST['patient_name'];
$mobile = $_POST['mobile'];
$gender = $_POST['gender'];
$systolic = $_POST['systolic'];
$diastolic = $_POST['diastolic'];
$temperature = $_POST['temperature'];
$glucose_level = $_POST['glucose_level'];
$patient_age = $_POST['patient_age'];
$email = $_POST['email'];
$appointment_date = $_POST['appointment_date'];
$doctor_name = $_POST['doctor_name'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];


if(isTrueValue($appointment_id) && isTrueValue($patient_id)&& isTrueValue($patient_name) && isTrueValue($mobile) && isTrueValue($gender) && isTrueValue($patient_age) && isTrueValue($appointment_date) && isTrueValue($doctor_name) && isTrueValue($start_time) && isTrueValue($end_time)) {

    $getAppointmentStart = mysqli_query($conn, "SELECT start_time, end_time FROM appointment_existing WHERE appoint_status='1' AND start_time='$start_time' AND end_time='$end_time' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
    $countStart=mysqli_num_rows($getAppointmentStart);
    if ($countStart > 0) {
        $result = array(
            'status' => "warning",
            'message' => "Time Slot Already Exists !",
            'data' => []
        );
    } else
        if($appointID != ""){
        $InsertAppointmentData = mysqli_query($conn, "INSERT INTO appointment_existing(appoint_id,patient_name,appoint_unicode,amount_method, amount, appoint_register_id,gender, systolic,diastolic, temperature, glucose_level, age, mobile_number, patient_email, appoint_date, doctor_name, start_time, end_time, appoint_status, org_id, created_by, modified_by, create_date_time) VALUES ('$appointID', '$patient_name','$patient_id', '$payment_method', '$payment', '$appointment_id', '$gender', '$systolic','$diastolic', '$temperature', '$glucose_level', '$patient_age','$mobile','$email','$appointment_date','$doctor_name','$start_time','$end_time','1','$SessionOrgId','$SessionUserId','$SessionUserId','$datetime')") or die(mysqli_error($conn));
        if ($InsertAppointmentData) {
            $result = array(
                'status' => "success",
                'message' => "Appointment Added Successfully",
                'data' =>[] 
            );
        } else {
            $result = array(
                'status' => "failed",
                'message' => "Error occurred. Please try again !",
                'data' => []
            );
        };
    } else{
        $InsertAppointmentData = mysqli_query($conn, "INSERT INTO appointment_online(patient_name,appoint_unicode,amount_method, amount, appoint_register_id,gender, systolic,diastolic, temperature, glucose_level, age, mobile_number, patient_email, appoint_date, doctor_name, start_time, end_time, appoint_status, org_id, created_by, modified_by, create_date_time) VALUES ('$patient_name','$patient_id', '$payment_method', '$payment', '$appointment_id', '$gender', '$systolic','$diastolic', '$temperature', '$glucose_level', '$patient_age','$mobile','$email','$appointment_date','$doctor_name','$start_time','$end_time','1','$SessionOrgId','$SessionUserId','$SessionUserId','$datetime')") or die(mysqli_error($conn));

        if ($InsertAppointmentData) {
            $result = array(
                'status' => "success",
                'message' => "Appointment Added Successfully",
                'data' =>[] 
            );
        } else {
            $result = array(
                'status' => "failed",
                'message' => "Error occurred. Please try again !",
                'data' => []
            );
        };
    }
} else{
    $result = array(
        'status' => "warning",
        'message' => "Please provide mandatory fields !!!",
        'data' => []
    );
}

echo json_encode($result);

?>