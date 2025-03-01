<?php
require_once "../config/functions.php";

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];
$patient_name = $_POST['patient_name'];
$mobile_number = $_POST['mobile_number'];

$result = [];

$getPatientIDs=mysqli_query($conn, "SELECT appoint_id,appoint_register_id,appoint_unicode,mobile_number,appoint_date, age, gender, patient_email FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId' AND patient_name='$patient_name' AND mobile_number='$mobile_number'") or die(mysqli_error($conn));

$count = mysqli_num_rows($getPatientIDs);

if ($count > 0) {
    while ($resPatientIDs=mysqli_fetch_object($getPatientIDs)) {
        
        $data[] = array(
            "appoint_id" =>$resPatientIDs->appoint_id,
            "appoint_register_id"=>$resPatientIDs->appoint_register_id,
            "patient_ids"=>$resPatientIDs->appoint_unicode,
            "appoint_date"=>$resPatientIDs->appoint_date,
            "patient_age"=>$resPatientIDs->age,
            "gender"=>$resPatientIDs->gender,
            "email"=>$resPatientIDs->patient_email
        );
        
        $result = array(
            'status' => "success",
            'message' => "Retrieving data for Patients IDs.",
            'data' => $data
        );
    }
} else {
    $result = array(
        'status' => "failed",
        'message' => "No Data Found !",
        'data' => []
    );
}

echo json_encode($result);

?>