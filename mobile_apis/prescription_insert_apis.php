<?php
require_once "../config/functions.php";

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$patientId = $_POST['patient_id'];
$appoint_register_id = $_POST['appoint_register_id'];
$age = $_POST['age'];
$Gender = $_POST['gender'];
$rx_id = $_POST['rx_id'];   
$test_group_id = $_POST['test_group_id'];
$tests = $_POST['test_id'];

$drugName = $_POST['drug_name'];
$Type = $_POST['type_id'];
$unitName = $_POST['unit'];
$dosage = $_POST['dosage'];
$inTake = $_POST['when'];
echo $inTake;
// $intake1 = array($inTake);

$Time = $_POST['time'];
$frequency= $_POST['frequency'];
$duration= $_POST['duration'];
$quantity= $_POST['quantity'];
$note= $_POST['notes'];

$drugName1 = explode(',',$drugName);
$Type1 = explode(',',$Type);
$unitName1 = explode(',',$unitName);
$dosage1 = explode(',',$dosage);
$inTake1 = explode(',',$inTake);
// $intake2[] =$inTake1;
// echo json_encode($intake2);

$Time1 = explode(',',$Time);
$frequency1 = explode(',',$frequency);
$duration1 = explode(',',$duration);
$quantity1 = explode(',',$quantity);
$note1 = explode(',',$note);


if(isTrueValue($patientId) && isTrueValue($age) && isTrueValue($Gender) && isTrueValue($rx_id) && isTrueValue($test_group_id) && isTrueValue($tests) && isTrueValue($drugName) && isTrueValue($unitName) && isTrueValue($dosage) && isTrueValue($inTake) && isTrueValue($Time) && isTrueValue($frequency) && isTrueValue($duration) && isTrueValue($quantity) && isTrueValue($note)) {

    $InserPrescData = mysqli_query($conn, "INSERT INTO prescripition(patient_uid, appoint_register_id, age, gender, rx_id,test_group_id, test_id, status, create_by, modify_by, org_id) VALUES ('$patientId', '$appoint_register_id', '$age', '$Gender', '$rx_id','$test_group_id','$tests', '1', '$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
    $prescription_id = mysqli_insert_id($conn);

    if($prescription_id !=""){
        for ($i=0; $i < count($drugName1); $i++) {
    
            
            $input = $inTake; 
            
            if ($input !== null) { 
                $output = [];
            
                foreach ($input as $innerArray) {
                    if (count($innerArray) == 1) {
                        $output[] = $innerArray[0];
                    } elseif (count($innerArray) > 1) {
                        $output[] = implode(',', $innerArray);
                    }
                }
            
                echo json_encode($output);
            } else {
                echo 'Invalid JSON input';
            }
            
            
            
            
            $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id, unit_id, dosage_id, intake_id, time_id, frequency_ids, duration, quantity, note, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$prescription_id', '$drugName1[$i]', '$Type1[$i]', '$unitName1[$i]', '$dosage1[$i]','$inTake','$Time1[$i]','$frequency1[$i]','$duration1[$i]','$quantity1[$i]','$note1[$i]','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));

            $prescription_ids = mysqli_insert_id($conn);

            if ($prescription_ids) {
                $result = array(
                    'status' => "success",
                    'message' => "Prescription Added Successfully",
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