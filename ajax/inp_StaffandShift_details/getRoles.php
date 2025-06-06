<?php

require_once ("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$results = [];

// Apply org_id filter unless user is superadmin (ID = 1)
$adminQry = " AND org_id='$SessionOrgId'";
if ($SessionUserId == "1") {
    $adminQry = "";
}

$getroles = mysqli_query($conn, "SELECT DISTINCT roles_id, roles_name FROM inp_roles WHERE status='1' $adminQry ORDER BY roles_id ASC") or die(mysqli_error($conn));

while ($row = mysqli_fetch_object($getroles)) {
    $results[] = $row;
}

echo json_encode($results);

?>


