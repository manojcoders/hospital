<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];


$msg = 0;

$prescription_id = $_POST['prescription_id'];
$organizations = $_POST['organizations'];
$patientIdName = $_POST['patientIdName'];
$patientId = $_POST['patientId'];
$appoint_register_id = $_POST['appoint_register_id'];
$age = $_POST['age'];
$Gender = $_POST['gender'];
$rx_id = $_POST['rx_id'];
$test_group_id = $_POST['test_group_id'];
$drugName = $_POST['drugName'];
$Type = $_POST['type'];
$unitName = $_POST['unit'];
$dosage = $_POST['dosage'];
$inTake = $_POST['when'];
$Time = $_POST['time'];
$frequency= $_POST['frequency'];
$duration= $_POST['duration'];
$quantity= $_POST['quantity'];
$note= $_POST['notes'];
$tests = $_POST['tests'];

// echo json_encode($duration);
if ($drugName !="") {
    if($prescription_id != "") {
        if($SessionUserId == "1"){
            if($organizations != ""){
                $UpdatePrescData = mysqli_query($conn, "UPDATE prescripition SET patient_name='$patientIdName', patient_uid='$patientId',appoint_register_id='$appoint_register_id' ,age='$age', gender='$Gender', rx_id='$rx_id',test_group_id='$test_group_id', test_id='$tests', modify_by='$SessionUserId', org_id='$organizations' WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
                $deleteOldPrescData = mysqli_query($conn, "DELETE FROM prescription_medicines WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
                for ($i=0; $i < count($drugName); $i++) {
                    $inTakestr = join(',', $inTake[$i]);
                    // $teststr = join(',', $tests[$i]);
                    $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id,unit_id, dosage_id, intake_id, time_id, frequency_ids, duration, quantity, note, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$prescription_id', '$drugName[$i]','$Type[$i]','$unitName[$i]', '$dosage[$i]','$inTakestr','$Time[$i]','$frequency[$i]','$duration[$i]','$quantity[$i]','$note[$i]','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
                }
            }
            $msg = 2;
        } else{
            $UpdatePrescData = mysqli_query($conn, "UPDATE prescripition SET patient_name='$patientIdName', patient_uid='$patientId',appoint_register_id='$appoint_register_id', age='$age', gender='$Gender', rx_id='$rx_id',test_group_id='$test_group_id', test_id='$tests', modify_by='$SessionUserId' WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
            $deleteOldPrescData = mysqli_query($conn, "DELETE FROM prescription_medicines WHERE prescription_id='$prescription_id'") or die(mysqli_error($conn));
            for ($i=0; $i < count($drugName); $i++) {
                $inTakestr = join(',', $inTake[$i]);
                // $teststr = join(',', $tests[$i]);
                $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id, unit_id, dosage_id, intake_id, time_id, frequency_ids, duration, quantity, note, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$prescription_id', '$drugName[$i]','$Type[$i]','$unitName[$i]', '$dosage[$i]','$inTakestr','$Time[$i]','$frequency[$i]','$duration[$i]','$quantity[$i]','$note[$i]','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
            }
            $msg = 2;
        }
    } else {
        if($SessionUserId == "1"){
            if($organizations != ""){
                $InserPrescData = mysqli_query($conn, "INSERT INTO prescripition(patient_name, patient_uid, appoint_register_id, age, gender, rx_id,test_group_id, test_id, status, create_by, modify_by, org_id) VALUES ('$patientIdName', '$patientId', '$appoint_register_id', '$age', '$Gender', '$rx_id','$test_group_id','$tests', '1', '$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
                $prescription_id = mysqli_insert_id($conn);

                for ($i=0; $i < count($drugName); $i++) {
                    $inTakestr = join(',', $inTake[$i]);
                    // $teststr = join(',', $tests[$i]);
                    $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id, unit_id, dosage_id, intake_id, time_id, frequency_ids, duration, quantity, note, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$prescription_id', '$drugName[$i]','$Type[$i]','$unitName[$i]', '$dosage[$i]','$inTakestr','$Time[$i]','$frequency[$i]','$duration[$i]','$quantity[$i]','$note[$i]','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$organizations')") or die(mysqli_error($conn));
                }
            }
            $msg = 1;
        } else{
            if($SessionOrgId != ""){
                $InserPrescData = mysqli_query($conn, "INSERT INTO prescripition(patient_name, patient_uid, appoint_register_id, age, gender, rx_id,test_group_id, test_id, status, create_by, modify_by, org_id) VALUES ('$patientIdName', '$patientId', '$appoint_register_id', '$age', '$Gender', '$rx_id','$test_group_id','$tests', '1', '$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
                $prescription_id = mysqli_insert_id($conn);
                for ($i=0; $i < count($drugName); $i++) {
                    $inTakestr = join(',', $inTake[$i]);
                    // $teststr = join(',', $tests[$i]);
                    $InserPrescSubData = mysqli_query($conn, "INSERT INTO prescription_medicines(prescription_id, medicine_id, type_id, unit_id, dosage_id, intake_id, time_id, frequency_ids, duration, quantity, note, status, created_by, create_date_time, modified_by, modified_date_time, org_id) VALUES ('$prescription_id', '$drugName[$i]','$Type[$i]','$unitName[$i]', '$dosage[$i]','$inTakestr','$Time[$i]','$frequency[$i]','$duration[$i]','$quantity[$i]','$note[$i]','1', '$SessionUserId', '$datetime','$SessionUserId', '$SessionUserId','$SessionOrgId')") or die(mysqli_error($conn));
                }
                $msg = 1;
            }
        }
    }
}
echo $msg;
return;

