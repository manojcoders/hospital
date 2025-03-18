
<?php
require_once("../config/functions.php");



function getTimeSlot($interval, $start_time, $end_time){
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

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$doctors_time_id = $_POST['doctors_time_id'];
$doctors_id = $_POST['doctorName_registrationNumber'];
$appoint_date = $_POST['available_date'];

$i = $_POST['TimeSlot_id1'];

$result = [];

if($doctors_time_id != "" && $doctors_id != "") {

    $getDoctorTime = mysqli_query($conn, "SELECT m.doctors_time_id,m.doctorName_registrationNumber,m.available_date,mr.doctors_time_id,mr.starting_Time,mr.ending_Time,m.org_id,mr.org_id FROM doctors_time_slot m, doctors_time_slot2 mr  WHERE m.status='1' AND m.doctors_time_id='$doctors_time_id' AND mr.doctors_time_id='$doctors_time_id' AND m.doctorName_registrationNumber='$doctors_id' AND m.available_date='$appoint_date'") or die(mysqli_error($conn));

    $count = mysqli_num_rows($getDoctorTime);

    if($count > 0){

        while ($resDoctorTime = mysqli_fetch_object($getDoctorTime)) {
            $result = getTimeSlot(15, $resDoctorTime->starting_Time, $resDoctorTime->ending_Time, $resDoctorTime->available_date, $resDoctorTime->doctorName_registrationNumber);
        
            foreach ($result as $slot) {
                $res_starting_Time = $slot['slot_start_time'];
                $res_ending_Time = $slot['slot_end_time'];
                $res_available_date = $resDoctorTime->available_date;
                $res_doctor_name = $resDoctorTime->doctorName_registrationNumber;
        
                $sql = "SELECT 
                            appoint_id, bill_id, bill_date, appoint_register_id, 
                            appoint_unicode, patient_name, gender, systolic, diastolic, 
                            temperature, glucose_level, age, mobile_number, patient_email, 
                            appoint_date, doctor_name, start_time, end_time, doctor_fee, 
                            appoint_status, visitor_status, org_id, created_by, modified_by, 
                            create_date_time, amount_method, amount 
                        FROM appointment_online 
                        WHERE appoint_status='1' 
                        AND start_time='$res_starting_Time' 
                        AND end_time='$res_ending_Time' 
                        AND appoint_date='$res_available_date' 
                        AND doctor_name='$res_doctor_name' 
                        AND org_id='$SessionOrgId'

                        UNION

                        SELECT 
                            appoint_id, bill_id, bill_date, appoint_register_id, 
                            appoint_unicode, patient_name, gender, systolic, diastolic, 
                            temperature, glucose_level, age, mobile_number, patient_email, 
                            appoint_date, doctor_name, start_time, end_time, doctor_fee, 
                            appoint_status, visitor_status, org_id, created_by, modified_by, 
                            create_date_time, amount_method, amount 
                        FROM appointment_existing 
                        WHERE appoint_status='1' 
                        AND start_time='$res_starting_Time' 
                        AND end_time='$res_ending_Time' 
                        AND appoint_date='$res_available_date' 
                        AND doctor_name='$res_doctor_name' 
                        AND org_id='$SessionOrgId'";

                $combinedQuery = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                $rowCount = mysqli_num_rows($combinedQuery);
        
                if ($rowCount == 0) {
                    $status = "1";
                } else{
                    $status = "0";
                }

                $data[] = array(
                    'slot_start_time' => $res_starting_Time,
                    'slot_end_time' => $res_ending_Time,
                    'status' => $status
                );
        
                $count++;
            }
            $result = array(
                'status' => "success",
                'message' => "Retrieving data for Appointment Doctor Time Slots.",
                'data' => $data,
                'time_diff' => 15
            );
        }
    }else{
        $result = array(
            'status' => "failed",
            'message' => "No Time Slots",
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