<?php
require_once "../../config/functions.php";
$SessionUserId = $_SESSION["security_id"];
$SessionRoleId = $_SESSION["role_id"];
$SessionOrgId = $_SESSION["org_id"];

$orgId = $_POST["orgId"];
$staffRole = $_POST["staffRole"];
if (empty($orgId)) {
    $orgId = $SessionOrgId;
}


$staffName = [];

$query = mysqli_query($conn, "SELECT * FROM inp_staff_details JOIN inp_roles ON inp_roles.roles_id = inp_staff_details.role WHERE inp_staff_details.org_id = '$orgId' AND inp_staff_details.role = '$staffRole' AND inp_staff_details.status = '1' ORDER BY inp_staff_details.fullname ASC") or die(mysqli_error($conn));
while ($row = mysqli_fetch_object($query)) {
    $staffName[] = [
        "staffId" => $row->staff_id,
        "staffName" => $row->fullname,
    ];
}

echo json_encode($staffName);
?>