<?php
require_once("../../config/functions.php");
session_start();

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id'] ?? '';

$query = "SELECT ward_id, ward_name FROM inp_wards WHERE status = '1'";

if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
    $query .= " AND org_id = '$SessionOrgId'";
}

$query .= " ORDER BY ward_name ASC";

$result = mysqli_query($conn, $query);

echo '<option value="">Select Ward Number</option>';
while ($row = mysqli_fetch_assoc($result)) {
    echo '<option value="' . $row['ward_id'] . '">' . htmlspecialchars($row['ward_name']) . '</option>';
}
?>
