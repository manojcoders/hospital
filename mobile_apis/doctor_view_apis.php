<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$getdoctor = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND org_id='$SessionOrgId' AND doc_id ") or die(mysqli_error($conn));

while($resdoctor = mysqli_fetch_object($getdoctor)){

    $doctor_services = $resdoctor->doctor_services;

    $ids = explode(',', $doctor_services); 
    $sanitized_ids = array_map(function($id) use ($conn) {
        return mysqli_real_escape_string($conn, trim($id));
    }, $ids);
    $ids_str = implode(',', $sanitized_ids);
    $sql = "SELECT service_name FROM services WHERE service_id IN ($ids_str)";
    $getsariviesdata = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $getsarviesvie = array();
    while ($res1 = mysqli_fetch_object($getsariviesdata)) {
        $service_name = $res1->service_name;
        $getsarviesvie[] = $service_name;
    }
     $all_service_names = implode(', ', $getsarviesvie);
    
    //  doctor_specialization names
     $doctor_specialization = $resdoctor->doctor_specialization;
     
    
     $idss = explode(',', $doctor_specialization);
     $sanitized_idss = array_map(function($id) use ($conn) {
         return mysqli_real_escape_string($conn, trim($id));
     }, $idss);
     $ids_strsp = implode(',', $sanitized_idss); $sql2 = "SELECT specialtisname FROM specialtis WHERE specialtis_id IN ($ids_strsp)";
     $getsariviesdata1 = mysqli_query($conn, $sql2) or die(mysqli_error($conn));
    
     $getsarviesvie1 = array();
     while ($res2 = mysqli_fetch_object($getsariviesdata1)) {
         $specialization_name = $res2->specialtisname;
         $getsarviesvie1[] = $specialization_name;
     } 
     
     $all_specialtisname = implode(', ', $getsarviesvie1);

     $count = mysqli_num_rows($getdoctor);
            $data[] = array(
                
                'doc_id'=>$resdoctor->doc_id,
                'doc_registration_number' => $resdoctor->doc_registration_number,
                'doctor_name' => $resdoctor->doctor_name,
                'gender'=>$resdoctor->gender,
                'phone_number' => $resdoctor->phone_number,
                'email' => $resdoctor->email,
                'departments' => getDepartmentById($conn,$resdoctor->departments),
                'specialization' => $all_specialtisname,
                'service_names' => $all_service_names,
                'doctor_fee' => $resdoctor->doctor_fee

            );

if($count > 0){
    $result = array(
        'status' => "success",
        'message' => "Retrieving data for Doctors.",
        'data' =>$data
    );
} else{
    $result = array(
        'status' => "failed",
        'message' => "No Data Found",
        'data' => []
    );
}
    }     

    echo json_encode($result);

    ?>