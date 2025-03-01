<?php
require_once "../config/functions.php";

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$prescription_id = $_POST['prescription_id'];
$appoint_register_id = $_POST['appoint_register_id'];
$patientId = $_POST['patient_id'];
$age = $_POST['age'];
$Gender = $_POST['gender'];
$rx_id = $_POST['rx_id'];
$test_group_id = $_POST['test_group_id'];
$tests = $_POST['test_id'];

$drugName = $_POST['drug_name'];
$type = $_POST['type_id'];
$unitName = $_POST['unit'];
$dosage = $_POST['dosage'];
$inTake = $_POST['when'];
$Time = $_POST['time'];
$frequency= $_POST['frequency'];
$duration= $_POST['duration'];
$quantity= $_POST['quantity'];
$note= $_POST['notes'];

$drugName1 = explode(',',$drugName);
$type1 = explode(',',$type);
$unitName1 = explode(',',$unitName);
$dosage1 = explode(',',$dosage);
$inTake1 = explode(',',$inTake);
$Time1 = explode(',',$Time);
$frequency1 = explode(',',$frequency);
$duration1 = explode(',',$duration);
$quantity1 = explode(',',$quantity);
$note1 = explode(',',$note);

if($patientId != "" && $age != "" && $Gender != "" && $rx_id != "" && $test_group_id != "" && $tests != "" && $drugName != "" && $unitName != "" && $dosage != "" && $inTake != "" && $Time != "" && $frequency != "" && $duration != "" && $quantity != "" && $note != "") {

    $UpdatePrescData = mysqli_query($conn, "UPDATE prescripition SET  patient_uid='$patientId', appoint_register_id='$appoint_register_id', age='$age', gender='$Gender', rx_id='$rx_id',test_group_id='$test_group_id', test_id='$tests', modify_by='$SessionUserId' WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
    $deleteOldPrescData = mysqli_query($conn, "DELETE FROM prescription_medicines WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
    

    if($prescription_id != ""){
        for ($i=0; $i < count($inTake1); $i++) {

            $inTakestr =  $inTake1[$i];
            
            $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id, unit_id, dosage_id, intake_id, time_id, frequency_ids, duration, quantity, note, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$prescription_id', '$drugName1[$i]', '$type1[$i]', '$unitName1[$i]', '$dosage1[$i]','$inTakestr','$Time1[$i]','$frequency1[$i]','$duration1[$i]','$quantity1[$i]','$note1[$i]','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));

            $prescription_ids = mysqli_insert_id($conn);
            
            if ($prescription_ids) {
                $result = array(
                    'status' => "success",
                    'message' => "Prescription Updated Successfully",
                    'data' =>[] 
                );
            } else {
                $result = array(
                    'status' => "failed",
                    'message' => "Error occurred. Please try again !",
                    'data' => []
                );
            }
        }
    } else {
            $result = array(
                'status' => "warning",
                'message' => "Please provide mandatory fields !!!",
                'data' => []
            );
        }
} else {
    $result = array(
        'status' => "warning",
        'message' => "Please provide mandatory fields !!!",
        'data' => []
    );
}

echo json_encode($result);

?>