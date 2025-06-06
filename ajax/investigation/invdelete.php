<?php
require_once("../../config/functions.php");
session_start();

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id'] ?? '';

$langDeleted = 0;
$investigation_id = $_POST['investigation_id'] ?? '';
$org_id = $_POST['org_id'] ?? '';

if (empty($investigation_id) || !is_numeric($investigation_id)) {
    echo 0;  // Invalid or missing ID
    exit;
}

$investigation_id = intval($investigation_id);
$SessionOrgId = intval($SessionOrgId);

// Build SQL depending on user role and org_id
if ($SessionUserId == "1" && $SessionRoleId == "1") {
    // Super admin can delete any record regardless of org_id
    $sql = "UPDATE inp_investigations SET status1='0' WHERE investigation_id=$investigation_id";
} else {
    // Normal users can delete records for their org_id or org_id = 0 (global)
    $sql = "UPDATE inp_investigations SET status1='0' WHERE investigation_id=$investigation_id AND org_id=$org_id";
}

$result = mysqli_query($conn, $sql);

if (!$result) {
    // Query failed
    echo "SQL_ERROR: " . mysqli_error($conn);
    exit;
}

if (mysqli_affected_rows($conn) > 0) {
    $langDeleted = 1;
} else {
    // No rows matched the criteria
    echo "NO_MATCHING_RECORD";
    exit;
}

echo $langDeleted;
?>
