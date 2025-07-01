<?php
require_once("../../config/functions.php");

$SessionOrgId = $_SESSION['org_id'];
$orgId = $_POST['orgId'] ?? $SessionOrgId;
$patientId = $_POST['patientId'] ?? '';
$applicationId = $_POST['applicationId'] ?? '';

header('Content-Type: application/json');

if (empty($orgId)) {
    echo json_encode(['status' => 'error', 'message' => 'Organization ID is missing']);
    exit;
}

// Escape all inputs to prevent SQL injection
$orgIdEscaped = escape($orgId);
$patientIdEscaped = escape($patientId);
$applicationIdEscaped = escape($applicationId);

// Build query without bind_param
$query = "
    SELECT inv_id, inv_id_val 
    FROM inp_investigations 
    WHERE org_id = '$orgIdEscaped' 
      AND patient_id = '$patientIdEscaped' 
      AND application_id = '$applicationIdEscaped'
    ORDER BY created_at DESC 
    LIMIT 1
";

$result = mysqli_query($conn, $query);

if (!$result) {
    echo json_encode(['status' => 'error', 'message' => 'Query failed: ' . mysqli_error($conn)]);
    exit;
}

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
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
