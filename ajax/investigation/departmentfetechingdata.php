<?php
require_once("../../config/functions.php");
session_start();

$orgId = isset($_POST['orgId']) ? mysqli_real_escape_string($conn, $_POST['orgId']) : ($_SESSION['org_id'] ?? null);
$deptId = isset($_POST['deptId']) ? mysqli_real_escape_string($conn, $_POST['deptId']) : null;

$departments = [];

$query = "SELECT dept_id, departmentName FROM department WHERE org_id='$orgId' AND status='1'";

if ($deptId) {
    $query .= " AND dept_id='$deptId'";
}

$result = mysqli_query($conn, $query);

if (!$result) {
    die(json_encode(["error" => mysqli_error($conn)]));
}

while ($row = mysqli_fetch_assoc($result)) {
    $departments[] = [
        'dept_id' => $row['dept_id'],
        'departmentName' => $row['departmentName'],
    ];
}

header('Content-Type: application/json');
echo json_encode($departments);
exit;
