<?php
require_once("../../config/functions.php");

function getTimeSlot($interval, $start_time, $end_time)
{
    $start = new DateTime($start_time);
    $end = new DateTime($end_time);
    $startTime = $start->format('H:i');
    $endTime = $end->format('H:i');
    $i=0;
    $time = [];
    while(strtotime($startTime) <= strtotime($endTime)){
        $start = $startTime;
        $end = date('H:i',strtotime('+'.$interval.' minutes',strtotime($startTime)));
        $startTime = date('H:i',strtotime('+'.$interval.' minutes',strtotime($startTime)));
        $i++;
        if(strtotime($startTime) <= strtotime($endTime)){
            $time[$i]['slot_start_time'] = $start;
            $time[$i]['slot_end_time'] = $end;
        }
    }
    return $time;
}

$doctors_time_id=$_POST['doctors_time_id'];
$doctorName=$_POST['doctorName'];

$result = [];

$getDoctorTime = mysqli_query($conn, "SELECT start_time,ending_time FROM doctors_time_slot WHERE doctors_time_id='$doctors_time_id'") or die(mysqli_error($conn));
while ($resDoctorTime = mysqli_fetch_object($getDoctorTime)) {
    $result = getTimeSlot(15, $resDoctorTime->start_time, $resDoctorTime->ending_time);
    for ($i = 1; $i<= count($result); $i++){
        ?>
            <div class='col-lg-1 col-sm-12 TimeSlot' data-bs-toggle='modal' data-bs-target='#basicModal'>
                <span id='time_slots'> <?=$result[$i]['slot_start_time'] ?> </span>
            </div>
        <?php } 
}

?>

