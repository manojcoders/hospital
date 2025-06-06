<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$id = $_POST['id'];

$deletePatientData = mysqli_query($conn, "UPDATE inp_patient_registration SET status1='0' WHERE patient_registration_id = '$id'") or die(mysqli_error($conn));

if ($deletePatientData) {
        echo json_encode(['status' => 'success', 'message' => 'Patient deleted successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error while deleting patient.']);
    }
?>