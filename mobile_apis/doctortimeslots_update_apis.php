

<?php
require_once("../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$result = [];

$Timeslot_id = $_POST['Timeslot_id'];
$doc_name = $_POST['doc_name'];
$available_date = $_POST['available_date']; 
$available_start_time = $_POST['starting_time'];
$available_ending_time = $_POST['ending_time'];

$starttime1=array($available_start_time);
$endtime1=array($available_ending_time);

if($doc_name != '' && $available_date != '' && $available_start_time != '' && $available_ending_time != '') {
    for ($i=0; $i < count($starttime1); $i++) {
    if($Timeslot_id != "") {
        $getAdmin1 = mysqli_query($conn, "SELECT m.doctorName_registrationNumber, m.available_date, m.doctors_time_id, mr.doctors_time_id, mr.starting_Time, mr.ending_Time 
        FROM doctors_time_slot m, doctors_time_slot2 mr 
        WHERE m.status='1' 
        AND m.doctorName_registrationNumber ='$doc_name' 
        AND m.available_date = '$available_date'
        AND m.modify_by='$SessionUserId' 
        AND m.org_id='$SessionOrgId'
        AND (
            (('$starttime1[$i]' = mr.starting_Time AND '$endtime1[$i]' = mr.ending_Time) 
            OR ('$starttime1[$i]' = mr.starting_Time AND '$endtime1[$i]' = mr.ending_Time) 
            OR (mr.starting_Time = '$starttime1[$i]' AND mr.starting_Time = '$endtime1[$i]')
        )) AND mr.doctors_time_id!='$Timeslot_id'
    ") or die(mysqli_error($conn));

    $result=mysqli_num_rows($getAdmin1);
    // $msg= $result;
    if ($result > 0){
        $result = array(
            'status' => "warning",
            'message' => " Doctor Time Slots Already Exists !",
            'data' => []
        );

}else{

        $UpdatePrescData = mysqli_query($conn,"UPDATE doctors_time_slot SET doctorName_registrationNumber='$doc_name',available_date='$available_date', modify_by='$SessionUserId' WHERE doctors_time_id='$Timeslot_id'") or die(mysqli_error($conn));

        $deleteOldPrescData = mysqli_query($conn, "DELETE FROM doctors_time_slot2 WHERE doctors_time_id='$Timeslot_id'") or die(mysqli_error($conn));

        for ($i=0; $i < count($starttime1); $i++) {
            $InserPrescSubData = mysqli_query($conn, "INSERT INTO doctors_time_slot2(doctors_time_id,starting_Time,ending_Time,created_by,modify_by,status,org_id) VALUES ('$Timeslot_id', '$starttime1[$i]', '$endtime1[$i]','$SessionUserId', '$SessionUserId','1','$SessionOrgId')") or die(mysqli_error($conn));
        }

        if($InserPrescSubData){
            $result = array(
                'status' => "success",
                'message' => "Doctor Time Slot Updated Successfully",
                'data' =>[]
            );
        } else{
            $result = array(
                'status' => "failed",
                'message' => "Error occurred. Please try again !",
                'data' => []
            );
        }
    }
    } else{
        $result = array(
            'status' => "warning",
            'message' => "Please provide mandatory fields !!!",
            'data' => []
        );
    }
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