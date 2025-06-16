<?php
require_once("../../config/functions.php");
header('Content-Type: application/json');

session_start();
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];
$org_id = $_POST['org_id'];

$response = ['patient_names' => [], 'mobile_numbers' => []];

// If not Super Admin, override org_id with session
if ($SessionRoleId != '1') {
    $org_id = $SessionOrgId;
}

// Validate org_id
if (!empty($org_id)) {
    $stmt = mysqli_prepare($conn, "SELECT DISTINCT full_name, mobile_number FROM inp_patient_registration WHERE org_id=? AND full_name IS NOT NULL");
    mysqli_stmt_bind_param($stmt, "s", $org_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {
        if (!in_array($row['full_name'], $response['patient_names'])) {
            $response['patient_names'][] = $row['full_name'];
        }
        if (!in_array($row['mobile_number'], $response['mobile_numbers'])) {
            $response['mobile_numbers'][] = $row['mobile_number'];
        }
    }
}

echo json_encode($response);
?>
