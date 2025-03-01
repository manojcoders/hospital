<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$doc_name=$_POST['doc_name'];
$doctortime_type=$_POST['doctortime_type'];


$start_date1 = $_POST['start_date'];
$end_date1 = $_POST['end_date'];

$fromDate = new DateTime($start_date1);
$toDate = new DateTime($end_date1);

$interval = $fromDate->diff($toDate);

$daysDifference = $interval->days;

// Create an array to store all dates
$allDates = [];

// Loop through the date range and calculate middle dates
for ($i = 0; $i <= $daysDifference; $i++) {
    $currentDate = clone $fromDate;
    $currentDate->add(new DateInterval("P" . $i . "D")); // Calculate the date for each day in the range
    $currentDateStr = $currentDate->format("Y-m-d");
    $allDates[] = $currentDateStr; // Add the date to the array
}

// Add "from" and "to" dates to the array
// $allDates['fromDate'] = $fromDate->format("Y-m-d");
// $allDates['toDate'] = $toDate->format("Y-m-d");

// Output the array of dates
// 


// $available_date=array($start_date1,$end_date1);

$available_start_time = $_POST['starting_time'];
$available_ending_time = $_POST['ending_time'];
$organizations = $_POST['organizations'];
$weekends = array($_POST['weekdays']);

$available_start=array($available_start_time);
$weekends1 = join(" ",$weekends);

$starttime1=explode(',',$available_start_time);
$endtime1=explode(',',$available_ending_time);


if($doc_name != " " && $start_date1 != " " && $end_date1 != " " && $available_start_time != " " && $available_ending_time != " "){

    // $getcount=mysqli_query($conn,"SELECT * FROM doctors_time_slot WHERE status='1'  AND available_date='$available_date'");    

    for ($i = 0; $i < count($available_start); $i++) {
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
// echo $count;
                    if ($count > 0){
                        $result = array(
                            'status' => "warning",
                            'message' => " Doctor Time Slots Already Exists !",
                            'data' => []
                        );

                }else{
                  
                                        $insertmultidata= mysqli_query($conn, "INSERT INTO  multi_doctortimeslots(doctorName_registrationNumber,from_date,to_date,selectedDays,created_by,modify_by,status,create_date_time,org_id) VALUES('$doc_name','$start_date1','$end_date1','$weekends1','$SessionUserId','$SessionUserId','1','$datetime','$SessionOrgId')") or die(mysqli_error($conn));
                                            $multi_id1 = mysqli_insert_id($conn);

                                            for($j=0;$j < count($allDates);$j++ ){     
                                            $InserPrescData = mysqli_query($conn, "INSERT INTO  doctors_time_slot(doctorName_registrationNumber,available_date,doctortime_type,modify_by,created_by,org_id,c_d_t,status,multi_id) VALUES ('$doc_name','$allDates[$j]','$doctortime_type','$SessionUserId','$SessionUserId','$SessionOrgId','$datetime','1','$multi_id1')") or die(mysqli_error($conn));
                                            $Timeslot_id1 = mysqli_insert_id($conn);
                                            // echo $Timeslot_id1;
                                            for ($k=0; $k < count($starttime1); $k++) {
                                            $InserPrescSubData = mysqli_query($conn, "INSERT INTO doctors_time_slot2(doctors_time_id,starting_Time,ending_Time,created_by,modify_by,status,org_id,multi_id) VALUES ('$Timeslot_id1', '$starttime1[$k]', '$endtime1[$k]','$SessionUserId','$SessionUserId','1','$SessionOrgId','$multi_id1')") or die(mysqli_error($conn));
                                            }
                                            }   
                                            for ($k=0; $k < count($starttime1); $k++) {

                                            $insertmultidata1= mysqli_query($conn, "INSERT INTO  multi_doctortimeslots2(multi_id,start_time,end_time,created_by,modify_by,status,create_date_time,org_id)VALUES('$multi_id1','$starttime1[$k]','$endtime1[$k]','$SessionUserId','$SessionUserId','1','$datetime','$SessionOrgId')") or die(mysqli_error($conn));

                                            // echo $Timeslot_id1;
                                            
                                            }
                                        // }

                            if($insertmultidata){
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
            

} else{
    $result = array(
        'status' => "warning",
        'message' => "Please provide mandatory fields !!!",
        'data' => []
    );
}

echo json_encode($result);

?>

