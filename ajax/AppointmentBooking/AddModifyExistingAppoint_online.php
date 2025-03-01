<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$msg = 0;

$appointDate = $_POST['appointDate2'];
// echo $appointDate;
$atmt_id = $_POST['atmt_id'];
$AppointIDs = $_POST['AppointIDs'];
$patient_name = $_POST['patient_name2'];
$appoint_unicode = $_POST['appoint_unicode2'];
$appointID = $_POST['appointID2'];
$gender = $_POST['gender2'];
$systolic = $_POST['systolic2'];
$diastolic= $_POST['diastolic2'];
$temperature = $_POST['temperature2'];
$glucose_level = $_POST['glucose_level2'];
$age = $_POST['age2'];
$mobile_number = $_POST['mobile_number2'];
$patient_email = $_POST['patient_email2'];
$appoint_date = $_POST['appoint_date2'];
$doctor_name = $_POST['doctor_name2'];
$start_time = $_POST['start_time2'];
$end_time = $_POST['end_time2'];
$organizations = $_POST['E_organizations2'];
$payment_method = $_POST['payment_method2'];
$payment = $_POST['payment2'];
$bill_id = $_POST['billId2'];

if($patient_name != "" && $appoint_unicode != "" && $gender != "" && $mobile_number != "" && $age != "" && $patient_email !="" && $appoint_date != "" && $doctor_name != "" && $start_time != "" && $end_time != "" && $payment_method != "" && $payment != "") {
    if($atmt_id != "") {
        if($SessionUserId == "1"){
            $UpdateAppointmentData = mysqli_query($conn, "UPDATE appointment_existing SET appoint_id='$AppointIDs', bill_id='$bill_id', patient_name='$patient_name',appoint_unicode='$appoint_unicode',amount_method='$payment_method', amount='$payment', appoint_register_id='$appointID', gender='$gender', systolic='$systolic', diastolic='$diastolic', temperature='$temperature', glucose_level='$glucose_level', age='$age', mobile_number='$mobile_number', patient_email='$patient_email', appoint_date='$appoint_date', doctor_name='$doctor_name', start_time='$start_time', end_time='$end_time', modified_by='$SessionUserId' WHERE atmt_id ='$atmt_id'") or die(mysqli_error($conn));
            if($UpdateAppointmentData) {
                $msg = 2;
            }
        } else{
            $UpdateAppointmentData = mysqli_query($conn, "UPDATE appointment_existing SET appoint_id='$AppointIDs', bill_id='$bill_id', patient_name='$patient_name',appoint_unicode='$appoint_unicode',amount_method='$payment_method', amount='$payment', appoint_register_id='$appointID', gender='$gender', systolic='$systolic', diastolic='$diastolic', temperature='$temperature', glucose_level='$glucose_level', age='$age', mobile_number='$mobile_number', patient_email='$patient_email', appoint_date='$appoint_date', doctor_name='$doctor_name', start_time='$start_time', end_time='$end_time', modified_by='$SessionUserId' WHERE atmt_id ='$atmt_id'") or die(mysqli_error($conn));
            if($UpdateAppointmentData) {
                $msg = 2;
            }
        }
    } else {
        $getAppointment = mysqli_query($conn, "SELECT * FROM appointment_existing WHERE appoint_status='1' AND mobile_number='$mobile_number' AND start_time='$start_time' AND end_time='$end_time' AND appoint_unicode ='$appoint_unicode' AND org_id='$SessionOrgId' AND modified_by='$SessionUserId'") or die(mysqli_error($conn));
        $result=mysqli_num_rows($getAppointment);
        if ($result > 0) {
            $msg = 3;
        } else{
            if($SessionUserId == "1"){
                if($AppointIDs != ""){
                    if($organizations != ""){
                        $InsertAppointmentData = mysqli_query($conn, "INSERT INTO appointment_existing(bill_id,appoint_id, patient_name,appoint_unicode,amount_method, amount, appoint_register_id,gender, systolic,diastolic, temperature, glucose_level, age, mobile_number, patient_email, appoint_date, doctor_name, start_time, end_time, appoint_status, org_id, created_by, modified_by, create_date_time) VALUES ('$bill_id','$AppointIDs', '$patient_name','$appoint_unicode', '$payment', '$payment_method', '$appointID', '$gender', '$systolic','$diastolic', '$temperature', '$glucose_level', '$age','$mobile_number','$patient_email','$appoint_date','$doctor_name','$start_time','$end_time','1','$organizations','$SessionUserId','$SessionUserId','$datetime')") or die(mysqli_error($conn));
                        if($InsertAppointmentData) {
                            $msg = 1;
                        }
                    } else {
                        $msg = 5;
                    }
                } else{
                    if($organizations != ""){
                        $InsertAppointmentData = mysqli_query($conn, "INSERT INTO appointment_online(bill_id,patient_name,appoint_unicode,amount_method, amount, appoint_register_id,gender, systolic,diastolic, temperature, glucose_level, age, mobile_number, patient_email, appoint_date, doctor_name, start_time, end_time, appoint_status, org_id, created_by, modified_by, create_date_time) VALUES ('$bill_id','$patient_name','$appoint_unicode', '$payment_method', '$payment', '$appointID', '$gender', '$systolic','$diastolic', '$temperature', '$glucose_level', '$age','$mobile_number','$patient_email','$appoint_date','$doctor_name','$start_time','$end_time','1','$organizations','$SessionUserId','$SessionUserId','$datetime')") or die(mysqli_error($conn));
                        if($InsertAppointmentData) {
                            $msg = 1;
                        }
                    }
                }
            } else if($AppointIDs != ""){
                if($appoint_date != $appointDate){
                    $InsertAppointmentData = mysqli_query($conn, "INSERT INTO appointment_existing(bill_id,appoint_id,patient_name,appoint_unicode,amount_method, amount, appoint_register_id,gender, systolic,diastolic, temperature, glucose_level, age, mobile_number, patient_email, appoint_date, doctor_name, start_time, end_time, appoint_status, org_id, created_by, modified_by, create_date_time) VALUES ('$bill_id','$AppointIDs', '$patient_name','$appoint_unicode', '$payment_method', '$payment', '$appointID', '$gender', '$systolic','$diastolic', '$temperature', '$glucose_level', '$age','$mobile_number','$patient_email','$appoint_date','$doctor_name','$start_time','$end_time','1','$SessionOrgId','$SessionUserId','$SessionUserId','$datetime')") or die(mysqli_error($conn));
                    if($InsertAppointmentData) {
                        $msg = 1;
                    } 
                } 
            }else{
                $InsertAppointmentData = mysqli_query($conn, "INSERT INTO appointment_online(bill_id,patient_name,appoint_unicode,amount_method, amount, appoint_register_id,gender, systolic,diastolic, temperature, glucose_level, age, mobile_number, patient_email, appoint_date, doctor_name, start_time, end_time, appoint_status, org_id, created_by, modified_by, create_date_time) VALUES ('$bill_id','$patient_name','$appoint_unicode', '$payment_method', '$payment', '$appointID', '$gender', '$systolic','$diastolic', '$temperature', '$glucose_level', '$age','$mobile_number','$patient_email','$appoint_date','$doctor_name','$start_time','$end_time','1','$SessionOrgId','$SessionUserId','$SessionUserId','$datetime')") or die(mysqli_error($conn));
                if($InsertAppointmentData) {
                    $msg = 1;
                }
            }
        }
    }
}
echo $msg;

?>