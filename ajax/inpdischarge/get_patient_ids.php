<?php
require_once("../../config/functions.php");

header('Content-Type: application/json');

$org_id = $_GET['org_id'] ?? '';
$response = [];

if (!empty($org_id)) {
    $query = "
    SELECT DISTINCT pr.patient_id 
    FROM inp_patient_registration pr
    LEFT JOIN inp_discharge d ON d.patient_id = pr.patient_id AND d.status1 = '1'
    WHERE pr.org_id = ?
      AND pr.status1 = '1'
      " . (empty($_GET['edit_mode']) ? "AND d.patient_id IS NULL" : "") . "
    ORDER BY pr.patient_registration_id DESC
";

    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("s", $org_id);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $response[] = $row;
        }

        $stmt->close();
    } else {
        $response = ['error' => 'Query preparation failed: ' . $conn->error];
    }
} else {
    $response = ['error' => 'Organization ID is missing'];
}

echo json_encode($response);
