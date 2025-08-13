<?php
require_once("../../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];


$org_id = $_GET['org_id'];

 $response = [];
if (!empty($org_id)) {
    $org_id = mysqli_real_escape_string($conn, $_GET['org_id']);

    $query = "SELECT patient_id, appointment_id
              FROM inp_patient_registration 
              WHERE org_id = '$org_id' AND status1 = '1'";

    $result = mysqli_query($conn, $query);

   

    while ($row = mysqli_fetch_assoc($result)) {
        $response[] = [
            'patient_id' => $row['patient_id'],
            'application_id' => $row['appointment_id'],
            // 'package_name' => $row['medical_history']
        ];
    }

    echo json_encode($response);
} else {
    echo json_encode(['error' => 'org_id not provided']);
}

mysqli_close($conn);
?>