<?php
require_once("../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
$msg = 0;

$procedures_id = $_POST['procedures_id'];
$organizations = $_POST['organizations'];
$PatientID = $_POST['PatientID'];
$applicationID = $_POST['applicationID'];
$procedure_name = $_POST['procedure_name'];
$prescribed_by = $_POST['prescribed_by'];
$remarks = $_POST['remarks'];

if (!empty($procedures_id)) {
    $sql = "UPDATE inp_patient_procedures SET procedure_id = '$procedure_name', prescribed_by = '$prescribed_by',
                remarks = '$remarks',updated_by = '$SessionUserId' WHERE patient_procedure_id = '$procedures_id' AND org_id = '$organizations' 
                AND patient_id = '$PatientID' AND application_id = '$applicationID'  AND status1 = '1'";

    if (mysqli_query($conn, $sql)) {
        echo 2; // Update successful
    } else {
        echo 0; // Error
    }
} else {
    // ➕ Insert logic
    $sql = "INSERT INTO inp_patient_procedures (patient_id, application_id, procedure_id, prescribed_by, remarks,
                org_id, created_by) VALUES ('$PatientID','$applicationID','$procedure_name','$prescribed_by',
                '$remarks','$organizations','$SessionUserId')";

    if (mysqli_query($conn, $sql)) {
        echo 1; // Insert successful
    } else {
        echo 0; // Error
    }
}
?>