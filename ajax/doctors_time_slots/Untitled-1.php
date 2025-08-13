<?php
require_once("../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];


$msg = 0;
$Timeslot_id = $_POST['Timeslot_id'];
$doc_name = $_POST['doc_name'];
$available_date = $_POST['available_date'];
$available_start_time = $_POST['available_start_time'];
$available_ending_time = $_POST['available_ending_time'];
$lastid=$_POST['lastid'];

$starttime= json_encode($available_start_time);
$starttime1 = trim($starttime, '[]"');
$endtime=json_encode($available_ending_time);
$endtime2 = trim($endtime, '[]"');


// $markes=array($available_start_time,$available_ending_time);
//  echo json_encode($markes);
//  echo json_encode($resultsArray);
// if(in_array($resultsArray,$markes))
// {
//     echo "found" ;
// }else{
//     echo "not found";
// }


// $resultsArray = ;
if($doc_name != "" && $available_date != "" && $available_start_time != "" ) {

if($Timeslot_id != "") {

    $getAdmin = mysqli_query($conn, "SELECT * FROM doctors_time_slot WHERE doctorName_registrationNumber ='$doc_name' AND available_date = '$available_date' ANd doctors_time_id!='$Timeslot_id'") or die(mysqli_error($conn));
    $result=mysqli_num_rows($getAdmin);
        if ($result > 0) {
            $msg = 3;
        }else{
    $UpdatePrescData = mysqli_query($conn,"UPDATE doctors_time_slot SET doctorName_registrationNumber='$doc_name',available_date='$available_date', modify_by='$SessionUserId' WHERE doctors_time_id='$Timeslot_id'") or die(mysqli_error($conn));
    $deleteOldPrescData = mysqli_query($conn, "DELETE FROM doctors_time_slot2 WHERE doctors_time_id='$Timeslot_id'") or die(mysqli_error($conn));
    for ($i=0; $i < count($available_start_time); $i++) {
        $InserPrescSubData = mysqli_query($conn, "INSERT INTO doctors_time_slot2(doctors_time_id,starting_Time,ending_Time,created_by,modify_by,status,org_id) VALUES ('$Timeslot_id', '$available_start_time[$i]', '$available_ending_time[$i]','$SessionUserId', '$SessionUserId','1','$SessionOrgId')") or die(mysqli_error($conn));

        $msg = 2;
    }
   
}
}else {
    $getAdmin1 = mysqli_query($conn,"SELECT * FROM doctors_time_slot WHERE status='1' AND doctorName_registrationNumber ='$doc_name' AND available_date = '$available_date' AND doctors_time_id='$Timeslot_id'") or die(mysqli_error($conn));
    $result=mysqli_num_rows($getAdmin1);
    if ($result > 0){
        $msg = 3;
    }else{
    $InserPrescData = mysqli_query($conn, "INSERT INTO doctors_time_slot(doctorName_registrationNumber,available_date,modify_by,created_by,org_id,status) VALUES ('$doc_name','$available_date','$SessionUserId','$SessionUserId','$SessionOrgId','1')") or die(mysqli_error($conn));
    $Timeslot_id = mysqli_insert_id($conn);
    for ($i=0; $i < count($available_start_time); $i++) {
        $InserPrescSubData = mysqli_query($conn, "INSERT INTO doctors_time_slot2(doctors_time_id,starting_Time,ending_Time,created_by,modify_by,status,org_id) VALUES ('$Timeslot_id', '$available_start_time[$i]', '$available_ending_time[$i]','$SessionUserId', '$SessionUserId','1','$SessionOrgId')") or die(mysqli_error($conn));
    }
    $msg = 1;
}
}
}
echo $msg;

return;
?>
