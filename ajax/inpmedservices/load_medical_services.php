<?php
require_once("../../config/functions.php");
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$SessionRoleId = isset($_SESSION['role_id']) ? $_SESSION['role_id'] : null;
$SessionOrgId  = isset($_SESSION['org_id']) ? $_SESSION['org_id'] : null;
$SessionUserId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$isSuperAdmin = ($SessionRoleId == "1");

$filterOrgId   = isset($_GET['org_id']) ? $_GET['org_id'] : null;
$filterDeptId  = isset($_GET['dept_id']) ? $_GET['dept_id'] : null;
if (!isset($conn) || !$conn) {
    echo json_encode(['data' => [], 'error' => 'Database connection failed']);
    exit;
}
$sql = "SELECT ms.medical_service_id, ms.med_service_name, ms.charges, ms.gst, ms.final_charges,
               o.organization_name, d.departmentName
        FROM inp_medical_services ms
        LEFT JOIN organization o ON ms.org_id = o.org_id
        LEFT JOIN department d ON ms.dept_id = d.dept_id
        WHERE ms.status1 = '1'";


$params = [];
if (!empty($filterOrgId)) {
    $sql .= " AND ms.org_id = ?";
    $params[] = $filterOrgId;

} 
elseif (!$isSuperAdmin) {
    $sql .= " AND ms.org_id = ?";
    $params[] = $SessionOrgId;
}
if (!empty($filterDeptId)) {
    $sql .= " AND ms.dept_id = ?";
    $params[] = $filterDeptId;
}
$sql .= " ORDER BY ms.medical_service_id DESC";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    echo json_encode(['data' => [], 'error' => 'Query preparation failed']);
    exit;
}
if ($params) {
    $types = str_repeat('i', count($params));
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = [];
$serial = 1;
while ($row = mysqli_fetch_assoc($result)) {
  $actions = "
    <button class='editBtn' data-id='{$row['medical_service_id']}' title='Edit'>
        <i class='fa fa-edit fa-lg'></i>
    </button>
    <button class='deleteBtn' data-id='{$row['medical_service_id']}' title='Delete'>
        <i class='fa fa-trash fa-lg'></i>
    </button>
";
$record = [
    'serial' => $serial++,
    'name' => htmlspecialchars($row['med_service_name']),
    'charges' => number_format($row['charges'], 2),
    'gst' => number_format($row['gst'], 2),
    'final_charges' => number_format($row['final_charges'], 2),
    'actions' => $actions,
'organization' => htmlspecialchars($row['organization_name'], ENT_QUOTES),

];
    $data[] = $record;
}
//  if ($isSuperAdmin) {
//       $record['organization'] = isset($row['organization_name']) ? $row['organization_name'] : 'N/A';

//     }
    echo json_encode(['data' => $data]);
exit;