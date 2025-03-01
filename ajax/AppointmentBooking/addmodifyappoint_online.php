<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$msg = 0;

$appoint_id = $_POST['appoint_id1'];
$patient_name = $_POST['patient_name1'];
$appoint_unicode = $_POST['appoint_unicode1'];
$appointID = $_POST['appointID1'];
$gender = $_POST['gender1'];
$systolic = $_POST['systolic1'];
$diastolic = $_POST['diastolic1'];
$temperature = $_POST['temperature1'];
$glucose_level = $_POST['glucose_level1'];
$age = $_POST['age1'];
$mobile_number = $_POST['mobile_number1'];
$patient_email = $_POST['patient_email1'];
$appoint_date = $_POST['appoint_date1'];
$doctor_name = $_POST['doctor_name1'];
$start_time = $_POST['start_time1'];
$end_time = $_POST['end_time1'];
$organizations = $_POST['organizations'];
$amount_method = $_POST['amount_method1'];
$amount = $_POST['amount1'];
$bill_id = $_POST['billID1'];

if($patient_name != "" && $appoint_unicode != "" && $gender != "" && $mobile_number != "" && $appoint_date != "" && $doctor_name != "" && $start_time != "" && $end_time != "" && $amount_method != "" && $amount != "") {
    if($appoint_id != "") {
        // $getAppointment = mysqli_query($conn, "SELECT * FROM appointment_online WHERE mobile_number='$mobile_number' AND org_id='$SessionOrgId' AND modified_by='$SessionUserId' AND appoint_id !='$appoint_id'") or die(mysqli_error($conn));
        // $result=mysqli_num_rows($getAppointment);
        // if ($result > 0) {
        //     $msg = 3;
        // }else{
        if($SessionUserId == "1"){
            if($organizations != ""){
                $UpdateAppointmentData = mysqli_query($conn, "UPDATE appointment_online SET bill_id='$bill_id', patient_name='$patient_name',appoint_unicode='$appoint_unicode',amount_method='$amount_method', amount='$amount', appoint_register_id='$appointID', gender='$gender', systolic='$systolic', diastolic='$diastolic', temperature='$temperature', glucose_level='$glucose_level', age='$age', mobile_number='$mobile_number', patient_email='$patient_email', appoint_date='$appoint_date', doctor_name='$doctor_name', start_time='$start_time', end_time='$end_time', modified_by='$SessionUserId', org_id='$organizations' WHERE appoint_id ='$appoint_id'") or die(mysqli_error($conn));
                if($UpdateAppointmentData) {
                    $msg = 2;
                }
            }
        } else{
            $UpdateAppointmentData = mysqli_query($conn, "UPDATE appointment_online SET bill_id='$bill_id', patient_name='$patient_name',appoint_unicode='$appoint_unicode',amount_method='$amount_method', amount='$amount', appoint_register_id='$appointID', gender='$gender', systolic='$systolic', diastolic='$diastolic', temperature='$temperature', glucose_level='$glucose_level', age='$age', mobile_number='$mobile_number', patient_email='$patient_email', appoint_date='$appoint_date', doctor_name='$doctor_name', start_time='$start_time', end_time='$end_time', modified_by='$SessionUserId' WHERE appoint_id ='$appoint_id'") or die(mysqli_error($conn));
            if($UpdateAppointmentData) {
                $msg = 2;
            }
        }
    } else {
        $getAppointment = mysqli_query($conn, "SELECT appoint_unicode,appoint_register_id FROM appointment_online WHERE appoint_status='1' AND mobile_number='$mobile_number' AND start_time='$start_time' AND end_time='$end_time' AND appoint_unicode ='$appoint_unicode' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
        $result=mysqli_num_rows($getAppointment);
        if ($result > 0) {
            $msg = 3;
        }   else{ 
            $getAppointment = mysqli_query($conn, "SELECT mobile_number FROM appointment_online WHERE appoint_status='1' AND mobile_number='$mobile_number' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
            $result=mysqli_num_rows($getAppointment);
            if ($result > 0) {
                $msg = 3;
            } else{
                if($SessionUserId == "1"){
                    if($organizations != ""){
                        $InsertAppointmentData = mysqli_query($conn, "INSERT INTO appointment_online(bill_id,patient_name,appoint_unicode,amount_method, amount, appoint_register_id,gender, systolic,diastolic, temperature, glucose_level, age, mobile_number, patient_email, appoint_date, doctor_name, start_time, end_time, appoint_status, org_id, created_by, modified_by, create_date_time) VALUES ('$bill_id','$patient_name','$appoint_unicode', '$amount_method', '$amount', '$appointID', '$gender', '$systolic','$diastolic', '$temperature', '$glucose_level', '$age','$mobile_number','$patient_email','$appoint_date','$doctor_name','$start_time','$end_time','1','$organizations','$SessionUserId','$SessionUserId','$datetime')") or die(mysqli_error($conn));
                        if($InsertAppointmentData) {
                            $msg = 1;
                        }
                    }
                } else{
                    if($SessionOrgId != ""){
                        $InsertAppointmentData = mysqli_query($conn, "INSERT INTO appointment_online(bill_id,patient_name,appoint_unicode,amount_method, amount, appoint_register_id,gender, systolic,diastolic, temperature, glucose_level, age, mobile_number, patient_email, appoint_date, doctor_name, start_time, end_time, appoint_status, org_id, created_by, modified_by, create_date_time) VALUES ('$bill_id','$patient_name','$appoint_unicode', '$amount_method', '$amount', '$appointID', '$gender', '$systolic','$diastolic', '$temperature', '$glucose_level', '$age','$mobile_number','$patient_email','$appoint_date','$doctor_name','$start_time','$end_time','1','$SessionOrgId','$SessionUserId','$SessionUserId','$datetime')") or die(mysqli_error($conn));
                        if($InsertAppointmentData) {
                            $msg = 1;
                        }
                    }
                }
            }
        }
    }
}
echo $msg;

?>