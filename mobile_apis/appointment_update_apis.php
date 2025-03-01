<?php
require_once "../config/functions.php";

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$appoint_id = $_POST['appoint_id'];
$appointment_id = $_POST['appointment_id'];
$payment_method = $_POST['payment_method'];
$payment = $_POST['payment'];
$patient_id = $_POST['patient_id'];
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

if($appointment_id !="" && $patient_id != "" && $patient_name != "" && $mobile != "" && $gender != "" && $patient_age != "" && $appointment_date != "" && $doctor_name != "" && $start_time != "" && $end_time != "") {
    if($appoint_id != "") {
        $getAppointmentNumber = mysqli_query($conn, "SELECT mobile_number FROM appointment_online WHERE mobile_number='$mobile' AND org_id='$SessionOrgId' AND appoint_id !='$appoint_id'") or die(mysqli_error($conn));
        $countNumber=mysqli_num_rows($getAppointmentNumber);
        if ($countNumber > 0) {
            $result = array(
                'status' => "warning",
                'message' => "Patient Number Already Exists !",
                'data' => []
            );
        }else{
            $getAppointmentStartEnd = mysqli_query($conn, "SELECT start_time, end_time FROM appointment_online WHERE start_time='$start_time' AND end_time='$end_time' AND org_id='$SessionOrgId' AND appoint_id !='$appoint_id'") or die(mysqli_error($conn));
            $countStartEnd=mysqli_num_rows($getAppointmentStartEnd);
            if ($countStartEnd > 0) {
                $result = array(
                    'status' => "warning",
                    'message' => "Time Slot Already Exists !",
                    'data' => []
                );
            }else{
                $UpdateAppointmentData = mysqli_query($conn, "UPDATE appointment_online SET patient_name='$patient_name',appoint_unicode='$patient_id',amount_method='$payment_method', amount='$payment', appoint_register_id='$appointment_id', gender='$gender', systolic='$systolic', diastolic='$diastolic', temperature='$temperature', glucose_level='$glucose_level', age='$patient_age', mobile_number='$mobile', patient_email='$email', appoint_date='$appointment_date', doctor_name='$doctor_name', start_time='$start_time', end_time='$end_time', modified_by='$SessionUserId' WHERE appoint_id ='$appoint_id'") or die(mysqli_error($conn));

                if($UpdateAppointmentData){
                    $result = array(
                        'status' => "success",
                        'message' => "Appointment Updated Successfully",
                        'data' => []
                    );
                } else {
                    $result = array(
                        'status' => "failed",
                        'message' => "Error occurred. Please try again !",
                        'data' => []
                    );
                }
            }
        }
    }else{
        $result = array(
            'status' => "warning",
            'message' => "Please provide mandatory fields !!!",
            'data' => []
        );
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