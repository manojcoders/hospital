<?php
require_once("../../config/functions.php");

$SessionOrgId = $_SESSION['org_id'];
$orgId = $_POST['orgId'] ?? $SessionOrgId;
$patientId = $_POST['patientId'] ?? '';
$applicationId = $_POST['applicationId'] ?? '';

if (empty($orgId)) {
    echo json_encode(['status' => 'error', 'message' => 'Organization ID is missing']);
    exit;
}

$query = "SELECT inv_id, inv_id_val FROM inp_investigations 
          WHERE org_id = ? AND patient_id = ? AND application_id = ?
          ORDER BY created_at DESC LIMIT 1";
$stmt = $conn->prepare($query);
$stmt->bind_param("iss", $orgId, $patientId, $applicationId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode([
        'status' => 'success',
        'inv_id' => $row['inv_id'],
        'inv_id_val' => $row['inv_id_val']
    ]);
} else {
    echo json_encode([
        'status' => 'not_found',
        'message' => 'No matching investigation found'
    ]);
}
?>