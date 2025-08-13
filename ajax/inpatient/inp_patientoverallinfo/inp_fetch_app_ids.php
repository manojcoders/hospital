<?php
require_once("../../../config/functions.php");

$patient_id = $_GET['patient_id'] ?? '';
$org_id = $_GET['org_id'] ?? '';

$response = [];

if ($patient_id && $org_id) {
    $query = "
        SELECT appointment_id 
        FROM inp_patient_registration 
        WHERE patient_id = '$patient_id' 
          AND org_id = '$org_id'
        ORDER BY 
            (status1 = 1) DESC, 
            appointment_id DESC
        LIMIT 1
    ";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $response[] = $row['appointment_id'];
    }
}


header('Content-Type: application/json');
echo json_encode($response);
