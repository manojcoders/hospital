<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$id = $_POST['id'];
$checkStatusQuery = mysqli_query($conn, "
    SELECT patient_registration_id 
    FROM inp_patient_registration 
    WHERE patient_registration_id = '$id' AND status1 = '1'
") or die(mysqli_error($conn));

if (mysqli_num_rows($checkStatusQuery) == 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Cannot delete. Record already inactive or does not exist. Please reload the page.'
    ]);
    exit;
}

$deletePatientData = mysqli_query($conn, "
    UPDATE inp_patient_registration 
    SET status1 = '0' 
    WHERE patient_registration_id = '$id'
") or die(mysqli_error($conn));

if ($deletePatientData) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Patient deleted successfully.'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error while deleting patient.'
    ]);
}
?>
