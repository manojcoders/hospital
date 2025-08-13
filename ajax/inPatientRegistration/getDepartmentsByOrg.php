<?php
require_once("../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = $_POST['orgId'];

if (empty($orgId)) {
    $orgId = $SessionOrgId;
}

$getDepartments = mysqli_query($conn, "SELECT * FROM department WHERE status='1' AND org_id='$orgId'") or die(mysqli_error($conn));

$departments = [];
while ($department = mysqli_fetch_object($getDepartments)) {
    $departments[] = [
        'dept_id' => $department->dept_id,
        'departmentName' => $department->departmentName
    ];
}

echo json_encode($departments);
?>