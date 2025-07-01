<?php
require_once("../../config/functions.php");

$SessionOrgId = $_SESSION['org_id'];
$orgId = $_POST['orgId'] ?? $SessionOrgId;

header('Content-Type: application/json');

if (empty($orgId)) {
    echo json_encode(['status' => 'error', 'message' => 'Organization ID is missing']);
    exit;
}

// Escape the inputs manually (if using mysqli_real_escape_string)
$orgIdEscaped = escape($orgId);

// Get current date in ddmmyy format
$datePrefix = date('dmy');
$todayPattern = "INV" . $datePrefix;

// Build query without bind_param
$query = "SELECT MAX(inv_id_val) as max_val 
          FROM inp_investigations 
          WHERE org_id = '$orgIdEscaped' AND inv_id LIKE '{$todayPattern}%'";

$result = mysqli_query($conn, $query);

if (!$result) {
    echo json_encode(['status' => 'error', 'message' => 'Database query failed: ' . mysqli_error($conn)]);
    exit;
}

$row = mysqli_fetch_assoc($result);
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
