<?php
require_once("../../config/functions.php");
session_start();

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id'] ?? '';

$query = "SELECT item_type_id, item_type FROM consumables_item_types WHERE status = '1'";

if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
    $query .= " AND org_id = '$SessionOrgId'";
}

$query .= " ORDER BY item_type ASC";

$result = mysqli_query($conn, $query);

echo '<option value="">Select Item Type</option>';
while ($row = mysqli_fetch_assoc($result)) {
    echo '<option value="' . $row['item_type_id'] . '">' . htmlspecialchars($row['item_type']) . '</option>';
}
?>
