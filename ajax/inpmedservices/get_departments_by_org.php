<?php
require_once("../../config/functions.php");

header('Content-Type: application/json');

$departments = [];

if (isset($_GET['org_id']) && is_numeric($_GET['org_id'])) {
    $orgId = intval($_GET['org_id']);
    $query = "SELECT dept_id, departmentName FROM department WHERE org_id = '$orgId' AND status = '1' ORDER BY departmentName ASC";
} else {
    // Load all departments
    $query = "SELECT dept_id, departmentName FROM department WHERE status = '1' ORDER BY departmentName ASC";
}

$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $departments[] = $row;
}

echo json_encode([
    'status' => 'success',
    'departments' => $departments
]);
?>
