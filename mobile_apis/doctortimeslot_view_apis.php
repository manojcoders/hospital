
<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$getDoctorTime = mysqli_query($conn, "SELECT * FROM doctors_time_slot m, doctors_time_slot2 mr WHERE m.status='1'AND m.org_id='$SessionOrgId' AND mr.org_id='$SessionOrgId' ORDER BY m.doctors_time_id") or die(mysqli_error($conn));


$count = mysqli_num_rows($getDoctorTime);


if($SessionOrgId != ""){
while ($resdoctor = mysqli_fetch_object($getDoctorTime)) {  

$getDoctorTime1 = mysqli_query($conn, "SELECT doctor_name FROM doctors WHERE status='1' AND doc_id='$resdoctor->doctorName_registrationNumber'") or die(mysqli_error($conn));
$resdoctor1 = mysqli_fetch_object($getDoctorTime1);

    $data[] = array(
        'doctors_time_id' => $resdoctor->doctors_time_id,
        'doctorName_registrationNumber' =>$resdoctor1->doctor_name,
        'available_date' => $resdoctor->available_date,
        'starting_Time' => $resdoctor->starting_Time,
        'ending_Time' => $resdoctor->ending_Time
    );
    
}

if($count > 0){
    $result = array(
        'status' => "success",
        'message' => "Retrieving data for Doctor Time Slots.",
        'data' =>$data
    );
} else{
    $result = array(
        'status' => "failed",
        'message' => "No Data Found",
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