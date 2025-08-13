<?php
require_once "../../config/functions.php";
$SessionUserId = $_SESSION["security_id"];
$SessionRoleId = $_SESSION["role_id"];
$SessionOrgId = $_SESSION["org_id"];

$orgId = $_POST["orgId"];
if(empty($orgId)) {
    $orgId = $SessionOrgId;
}

$staff = [];

if ($SessionUserId == "1") {
    // superadmin, do NOT filter by org_id
    $query = mysqli_query($conn, "SELECT * FROM inp_roles WHERE status = '1' ORDER BY roles_name ASC") or die(mysqli_error($conn));
} else {
    // filter by org_id for normal users
    $query = mysqli_query($conn, "SELECT * FROM inp_roles WHERE status = '1' AND org_id='$orgId' ORDER BY roles_name ASC") or die(mysqli_error($conn));
}

while ($row = mysqli_fetch_object($query)) {
    $staff[] = [
        "staffRoleId" => $row->roles_id,
        "staffRoleName" => $row->roles_name,
    ];
}

echo json_encode($staff);
?>