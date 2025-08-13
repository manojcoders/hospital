<?php
require_once("../../config/functions.php");
session_start();

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id'] ?? '';

$query = "SELECT item_name_id, item_name FROM consumables_item_names WHERE status = '1'";

if (!($SessionUserId == 1 && $SessionRoleId == 1)) {
    $query .= " AND org_id = '$SessionOrgId'";
}

$query .= " ORDER BY item_name ASC";

$result = mysqli_query($conn, $query);

echo '<option value="">Select Procedure Name</option>';
while ($row = mysqli_fetch_assoc($result)) {
    echo '<option value="' . $row['item_name_id'] . '">' . htmlspecialchars($row['item_name']) . '</option>';
}
?>
