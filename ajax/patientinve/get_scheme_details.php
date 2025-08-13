<?php
require_once "../../config/functions.php";
header('Content-Type: application/json');

session_start();
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$patient_id = $_POST['patient_id'] ?? '';
$appoint_id = $_POST['appoint_id'] ?? '';
$org_id = $_POST['org_id'] ?? $SessionOrgId;

$response = null;

if ($patient_id !== '' && $appoint_id !== '' && $org_id !== '') {
    // Step 1: Get scheme ID from inp_schemes (stored in scheme_name column)
    $sql = mysqli_query($conn, 
        "SELECT scheme_name AS scheme_id 
         FROM inp_schemes  
         WHERE patient_id = '$patient_id' 
           AND application_id = '$appoint_id' 
           AND org_id = '$org_id' 
           AND approved_status = 'Approved'
           AND status1 = '1' 
         ORDER BY id"
    ) or die(mysqli_error($conn));

    if ($row = mysqli_fetch_assoc($sql)) {
        $scheme_id = $row['scheme_id'];

        // Step 2: Get actual scheme name from inp_scheme_management
        $query2 = mysqli_query($conn,
            "SELECT scheme_name 
             FROM inp_scheme_management 
             WHERE scheme_management_id = '$scheme_id'"
        ) or die(mysqli_error($conn));

        if ($scheme = mysqli_fetch_assoc($query2)) {
            // Combine both scheme_id and scheme_name
            $response = [
                'scheme_id' => $scheme_id,
                'scheme_name' => $scheme['scheme_name']
            ];
        }
    }
}

echo json_encode($response);
?>
