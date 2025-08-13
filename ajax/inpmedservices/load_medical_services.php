<?php
require_once("../../config/functions.php");
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$SessionRoleId = $_SESSION['role_id'] ?? null;
$SessionOrgId  = $_SESSION['org_id'] ?? null;
$SessionUserId = $_SESSION['user_id'] ?? null;
$isSuperAdmin  = ($SessionRoleId == "1");

$filterOrgId  = $_GET['org_id'] ?? null;
$filterDeptId = $_GET['dept_id'] ?? null;

if (!isset($conn) || !$conn) {
    echo json_encode(['data' => [], 'error' => 'Database connection failed']);
    exit;
}

// Base query
$sql = "SELECT ms.medical_service_id, ms.med_service_name, ms.charges, ms.gst, ms.final_charges,
               o.organization_name, d.departmentName
        FROM inp_medical_services ms
        LEFT JOIN organization o ON ms.org_id = o.org_id
        LEFT JOIN department d ON ms.dept_id = d.dept_id
        WHERE ms.status1 = '1'";

// Add filters using escaped input (instead of bind_param)
if (!empty($filterOrgId)) {
    $escapedOrgId = intval($filterOrgId);
    $sql .= " AND ms.org_id = '$escapedOrgId'";
} elseif (!$isSuperAdmin) {
    $escapedOrgId = intval($SessionOrgId);
    $sql .= " AND ms.org_id = '$escapedOrgId'";
}

if (!empty($filterDeptId)) {
    $escapedDeptId = intval($filterDeptId);
    $sql .= " AND ms.dept_id = '$escapedDeptId'";
}

$sql .= " ORDER BY ms.medical_service_id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode(['data' => [], 'error' => 'Query failed: ' . mysqli_error($conn)]);
    exit;
}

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
        'serial'         => $serial++,
        'name'           => htmlspecialchars($row['med_service_name']),
        'charges'        => number_format($row['charges'], 2),
        'gst'            => number_format($row['gst'], 2),
        'final_charges'  => number_format($row['final_charges'], 2),
        'actions'        => $actions,
        'organization'   => htmlspecialchars($row['organization_name'] ?? 'N/A', ENT_QUOTES)
    ];

    $data[] = $record;
}

echo json_encode(['data' => $data]);
exit;
