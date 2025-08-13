<?php
require_once("../../config/functions.php");

header('Content-Type: application/json');

$org_id = $_GET['org_id'] ?? '';
$response = [];

if (!empty($org_id)) {
    $org_id = mysqli_real_escape_string($conn, $org_id);
    $edit_mode = isset($_GET['edit_mode']) ? true : false;

    $query = "
        SELECT DISTINCT pr.patient_id 
        FROM inp_patient_registration pr
        LEFT JOIN inp_discharge d 
            ON d.patient_id = pr.patient_id AND d.status1 = '1'
        WHERE pr.org_id = '$org_id'
          AND pr.status1 = '1'
          " . (!$edit_mode ? "AND d.patient_id IS NULL" : "") . "
        ORDER BY pr.patient_registration_id DESC
    ";

    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $response[] = $row;
        }
    } else {
        $response = ['error' => 'Query failed: ' . mysqli_error($conn)];
    }
} else {
    $response = ['error' => 'Organization ID is missing'];
}

echo json_encode($response);
