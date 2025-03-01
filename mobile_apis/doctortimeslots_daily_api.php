
<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

// $doctor_id=$_POST['doctor_time_id'];

$result = [];

if($SessionOrgId != ""){

$getDoctorTime = mysqli_query($conn,"SELECT * FROM doctors_time_slot WHERE status='1' AND org_id='$SessionOrgId'  ");

$count = mysqli_num_rows($getDoctorTime);

 while($redoctortime=mysqli_fetch_object($getDoctorTime)){
    $timing=[];
    $getdoctorname=mysqli_query($conn,"SELECT doctor_name FROM doctors WHERE status='1' AND doc_id='$redoctortime->doctorName_registrationNumber'");
    $resdoctorname=mysqli_fetch_object($getdoctorname);

    $getdoctortime1= mysqli_query($conn,"SELECT * FROM doctors_time_slot2 WHERE status='1' AND org_id='$SessionOrgId'  AND doctors_time_id='$redoctortime->doctors_time_id'");

   while( $resdoctortime1=mysqli_fetch_object($getdoctortime1)){
   

    $start2=$resdoctortime1->starting_Time;
    $end2=$resdoctortime1->ending_Time ;
    $timing[]= array(
        'start_time'=>$start2,
        'end_time'=>$end2
    );

}



 $data[] = array(

        'doctors_time_id' => $redoctortime->doctors_time_id,
        'doctorName_registrationNumber' =>$redoctortime->doctorName_registrationNumber,
        'doctorName_registrationNumber_name' =>$resdoctorname->doctor_name,
        'available_date' => $redoctortime->available_date,
        'timing' => $timing,
        'doctortime_type' => $redoctortime->doctortime_type,
        'multi_id' => $redoctortime->multi_id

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