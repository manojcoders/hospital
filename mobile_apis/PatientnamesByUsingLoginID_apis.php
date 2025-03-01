<?php
require_once "../config/functions.php";

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$getPatientName = mysqli_query($conn, "SELECT appoint_id,appoint_register_id,appoint_unicode,patient_name FROM appointment_online WHERE appoint_status='1' AND org_id='$SessionOrgId' ORDER BY appoint_id DESC") or die(mysqli_error($conn));
                                                
$count = mysqli_num_rows($getPatientName);

if ($count > 0) {
    while($row=mysqli_fetch_object($getPatientName)) {
        
        $data[] = array(
            "appoint_id" =>$row->appoint_id,
            "appoint_register_id"=>$row->appoint_register_id,
            "appoint_unicode"=>$row->appoint_unicode,
            "patient_name"=>$row->patient_name
        );
        
        $result = array(
            'status' => "success",
            'message' => "Retrieving data for Patients.",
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
