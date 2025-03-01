<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];
$available_date = $_POST['available_date'];

$result = [];

$get=mysqli_query($conn,"SELECT doctors_time_id,doctorName_registrationNumber,available_date FROM doctors_time_slot WHERE status='1'AND org_id='$SessionOrgId' AND available_date='$available_date'") or die(mysqli_error($conn));

$count = mysqli_num_rows($get);

if ($count > 0) {

    while ($res = mysqli_fetch_object($get)) {

        $res1=getDoctorById($conn,$res->doctorName_registrationNumber);
        $res2=$res->doctors_time_id;

        $data[] = array(
            'doctors_time_id'=>$res2,
            'doctor_id'=>$res->doctorName_registrationNumber,
            'doctor_name'=>$res1,
            'doctor_available_date'=>$res->available_date,
        );

        $result = array(
            'status' => "success",
            'message' => "Retrieving data for tests.",
            'data' => $data
        );
    }

} else {
    $result = array(
        'status' => "failed",
        'message' => "No Data Found For This Organization Id !",
        'data' => []
    );
}


echo json_encode($result);



?>