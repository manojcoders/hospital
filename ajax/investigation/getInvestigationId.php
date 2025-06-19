<?php
require_once("../../config/functions.php");

$SessionOrgId = $_SESSION['org_id'];
$orgId = $_POST['orgId'] ?? $SessionOrgId;

if (empty($orgId)) {
    echo json_encode(['status' => 'error', 'message' => 'Organization ID is missing']);
    exit;
}

// Get current date in ddmmyy format
$datePrefix = date('dmy');

// Get the maximum inv_id_val for today
$query = "SELECT MAX(inv_id_val) as max_val FROM inp_investigations 
          WHERE org_id = ? AND inv_id LIKE ?";
$todayPattern = "INV" . $datePrefix . "%";
$stmt = $conn->prepare($query);
$stmt->bind_param("is", $orgId, $todayPattern);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    echo json_encode(['status' => 'error', 'message' => 'Database query failed']);
    exit;
}

$row = $result->fetch_assoc();
$maxInvIdVal = $row['max_val'] ?? 0;
$nextCountVal = $maxInvIdVal + 1;

// Generate formatted ID
$inv_id = "INV" . $datePrefix . str_pad($nextCountVal, 4, '0', STR_PAD_LEFT);

echo json_encode([
    'status' => 'success',
    'inv_id' => $inv_id,
    'inv_id_val' => $nextCountVal,
    'date_prefix' => $datePrefix
]);
?>