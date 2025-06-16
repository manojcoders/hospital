<?php
require_once("../../config/functions.php");

$response = array();
$where = [];

// Sanitize and check inputs
if (!empty($_POST['org_id'])) {
    $orgId = mysqli_real_escape_string($conn, $_POST['org_id']);
    $where[] = "org_id = '$orgId'";
}

if (!empty($_POST['patient_name'])) {
    $patientName = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $where[] = "full_name = '$patientName'";
} elseif (!empty($_POST['mobile_number'])) {
    $mobileNumber = mysqli_real_escape_string($conn, $_POST['mobile_number']);
    $where[] = "mobile_number = '$mobileNumber'";
}

// Build the WHERE clause
if (!empty($where)) {
    $whereClause = implode(' AND ', $where);
    
    $query = "SELECT full_name, mobile_number, patient_id, appointment_id 
              FROM inp_patient_registration 
              WHERE $whereClause 
              LIMIT 1";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $response = mysqli_fetch_assoc($result);
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>
