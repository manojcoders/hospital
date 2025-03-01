<?php
require_once "../config/functions.php";

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

// $patient_id=$_POST['patient_id'];

$today = date("h:i"); 

$result = [];

$GetAppointment = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status = '1' AND org_id = '$SessionOrgId' AND  appoint_date >= '$currentDate' ORDER BY start_time='$today' DESC") or die(mysqli_error($conn));    

$count = mysqli_num_rows($GetAppointment);

while($getAppointmentData = mysqli_fetch_object($GetAppointment)){
    
    $org=GetUserNameByOrg_Id($conn, $getAppointmentData->org_id);
    if($org){
        $org = $org;
    } else{
        $org = '';
    }

    $data[] = array(
        'appoint_id' => $getAppointmentData->appoint_id,
        'appointment_id' => $getAppointmentData->appoint_register_id,
        'patient_id' => $getAppointmentData->appoint_unicode,
        'patient_name' => $getAppointmentData->patient_name,
        'mobile' => $getAppointmentData->mobile_number,
        'gender' => $getAppointmentData->gender,
        'systolic' => $getAppointmentData->systolic,
        'diastolic' => $getAppointmentData->diastolic,
        'temperature' => $getAppointmentData->temperature,
        'glucose_level' => $getAppointmentData->glucose_level,
        'patient_age' => $getAppointmentData->age,
        'patient_email' => $getAppointmentData->patient_email,
        'appointment_date' => $getAppointmentData->appoint_date,
        'doctor_name' => $getAppointmentData->doctor_name,
        'start_time' => $getAppointmentData->start_time,
        'end_time' => $getAppointmentData->end_time,
        'status' => $getAppointmentData->appoint_status,
        'org' => $org,
        'modified_by' => getUserNameById($conn, $getAppointmentData->modified_by)
    );
}

if ($count > 0) {
    $result = array(
        'status' => "success",
        'message' => "Retrieving data for Appointment.",
        'data' => $data
    );
} else {
    $result = array(
        'status' => "failed",
        'message' => "No Appointments Found For currectDate",
        'data' => []
    );
}

echo json_encode($result);

?>