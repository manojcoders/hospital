<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

// Get and clean input parameters
$procedures_id = isset($_POST['procedures_id']) ? $_POST['procedures_id'] : '';
$organizations = isset($_POST['organizations']) ? $_POST['organizations'] : '';
$PatientID = isset($_POST['PatientID']) ? $_POST['PatientID'] : '';
$applicationID = isset($_POST['applicationID']) ? $_POST['applicationID'] : '';
$procedure_name = isset($_POST['procedure_name']) ? $_POST['procedure_name'] : '';
$prescribed_by = isset($_POST['prescribed_by']) ? $_POST['prescribed_by'] : '';
$remarks = isset($_POST['remarks']) ? $_POST['remarks'] : '';

// Clean the remarks field
$remarks_clean = mysqli_real_escape_string($conn, htmlspecialchars($remarks, ENT_QUOTES, 'UTF-8'));

// If organizations is empty, use session org_id
if (empty($organizations)) {
    $organizations = $SessionOrgId;
}

if (!empty($procedures_id)) {
    // UPDATE logic
    $sql = "UPDATE inp_patient_procedures SET 
                procedure_id = '$procedure_name', 
                prescribed_by = '$prescribed_by',
                remarks = '$remarks_clean',
                modified_by = '$SessionUserId' 
            WHERE patient_procedure_id = '$procedures_id' 
                AND status1 = '1'";

    if (mysqli_query($conn, $sql)) {
        $affected_rows = mysqli_affected_rows($conn);
        if ($affected_rows > 0) {
            echo 2; // Update successful
        } else {
            echo 0; // No rows updated
        }
    } else {
        echo 0; // Error in query execution
    }
} else {
    // INSERT logic
    $sql = "INSERT INTO inp_patient_procedures (patient_id, application_id, procedure_id, prescribed_by, remarks, org_id, created_by) 
            VALUES ('$PatientID','$applicationID','$procedure_name','$prescribed_by','$remarks_clean','$organizations','$SessionUserId')";

    if (mysqli_query($conn, $sql)) {
        echo 1; // Insert successful
    } else {
        echo 0; // Error in query execution
    }
}
?>