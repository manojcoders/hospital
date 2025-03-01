<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$doc_name=$_POST['doc_name'];
$available_date=$_POST['available_date'];
$doctortime_type=$_POST['doctortime_type'];


$starting_time=$_POST['starting_time'];
$ending_time=$_POST['ending_time'];

// $starting_time1=array($starting_time);
$start1=array($starting_time);
$starttime1=explode(',',$starting_time);
$endtime1=explode(',',$ending_time);


if(isTrueValue($doc_name) && isTrueValue($available_date) && isTrueValue($starting_time) && isTrueValue($ending_time)){

    // $getcount=mysqli_query($conn,"SELECT * FROM doctors_time_slot WHERE status='1'  AND available_date='$available_date'");    

    for ($i = 0; $i < count($start1); $i++) {
        $getAdmin1 = mysqli_query($conn, "
            SELECT m.doctorName_registrationNumber, m.available_date, m.doctors_time_id, mr.doctors_time_id, mr.starting_Time, mr.ending_Time 
            FROM doctors_time_slot m
            JOIN doctors_time_slot2 mr ON m.doctors_time_id = mr.doctors_time_id
            WHERE m.status = '1' 
            AND m.doctorName_registrationNumber = '$doc_name' 
            AND m.available_date = '$available_date'
            AND m.modify_by = '$SessionUserId'
            AND m.org_id = '$SessionOrgId'
            AND (
                ('$starttime1[$i]' = mr.starting_Time AND '$endtime1[$i]' = mr.ending_Time)
                OR ('$starttime1[$i]' >= mr.starting_Time AND '$starttime1[$i]' < mr.ending_Time)
                OR ('$endtime1[$i]' > mr.starting_Time AND '$endtime1[$i]' <= mr.ending_Time)
            )
        ") or die(mysqli_error($conn));

        $count = mysqli_num_rows($getAdmin1);

                    if ($count > 0){
                        $result = array(
                            'status' => "warning",
                            'message' => " Doctor Time Slots Already Exists !",
                            'data' => []
                        );

                }else{

                    if($starttime1[$i] == $endtime1[$i]){
                        $result = array(
                            'status' => "warning",
                            'message' => " Start time and end time should not be same !",
                            'data' => []
                        );
                    }else{


                            $inserttime=mysqli_query($conn, "INSERT INTO doctors_time_slot(doctorName_registrationNumber,available_date,doctortime_type,modify_by,created_by,org_id,status) value('$doc_name','$available_date','$doctortime_type','$SessionUserId','$SessionUserId','$SessionOrgId','1') ") or die(mysqli_error($conn));

                            $Timeslot_id = mysqli_insert_id($conn);

                            for ($j=0; $j < count($starttime1); $j++) {
                                $inserttime=mysqli_query($conn, "INSERT INTO doctors_time_slot2(doctors_time_id,starting_Time,ending_Time,modify_by,created_by,org_id,status) value('$Timeslot_id', '$starttime1[$j]', '$endtime1[$j]','$SessionUserId', '$SessionUserId','1','$SessionOrgId') ") or die(mysqli_error($conn));
                            }

                            if($inserttime){
                                $result = array(
                                    'status' => "success",
                                    'message' => "Doctor Time Slot Added Successfully",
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
            }
            }
// }    
// }

} else{
    $result = array(
        'status' => "warning",
        'message' => "Please provide mandatory fields !!!",
        'data' => []
    );
}

echo json_encode($result);

?>