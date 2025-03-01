<?php
require_once "../config/functions.php";

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];
$patient_name = $_POST['patient_name'];

$result = [];

$getPatientNumber=mysqli_query($conn,"SELECT appoint_id,appoint_register_id,appoint_unicode,mobile_number FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId' AND patient_name='$patient_name' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                                            
$count = mysqli_num_rows($getPatientNumber);

if ($count > 0) {
    while ($res = mysqli_fetch_object($getPatientNumber)) {
        
        $data[] = array(
            "appoint_id" =>$res->appoint_id,
            "appoint_register_id"=>$res->appoint_register_id,
            "appoint_unicode"=>$res->appoint_unicode,
            "mobile_number"=>$res->mobile_number
        );
        
        $result = array(
            'status' => "success",
            'message' => "Retrieving data for Patient Numbers.",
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