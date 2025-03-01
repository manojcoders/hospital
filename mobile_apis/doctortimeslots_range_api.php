
<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];


if($SessionOrgId != ""){
$getmulti=mysqli_query($conn,"SELECT * FROM multi_doctortimeslots WHERE status='1'AND org_id='$SessionOrgId' ORDER BY  multi_id DESC");

$count = mysqli_num_rows($getmulti);

 while($resmulti=mysqli_fetch_object($getmulti)){
    $timing=[];
    
    $getdoctorname=mysqli_query($conn,"SELECT * FROM doctors WHERE status='1' AND doc_id='$resmulti->doctorName_registrationNumber'");
    $resdoctorname=mysqli_fetch_object($getdoctorname);

    $getmultitime=mysqli_query($conn,"SELECT * FROM multi_doctortimeslots2 WHERE status='1'AND org_id='$SessionOrgId' AND multi_id='$resmulti->multi_id'");

    while($resmultitime=mysqli_fetch_object($getmultitime)){
       
        $timing[]= array(
            'start_time'=>$resmultitime->start_time ,
            'end_time'=>$resmultitime->end_time
        );
    }

    $data[] = array(

        'multi_id' => $resmulti->multi_id,
        'doctorName_registrationNumber' =>$resmulti->doctorName_registrationNumber,
        'doctorName_registrationNumber_name' =>$resdoctorname->doctor_name,
        'from_date' => $resmulti->from_date,
        'to_date' => $resmulti->to_date,
        'selectedDays'=> $resmulti->selectedDays,
        'timings' => $timing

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

