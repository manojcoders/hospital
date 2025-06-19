<?php
require_once("../../config/functions.php");
session_start();

header('Content-Type: application/json');

// Get organization ID (from POST or session fallback)
$orgId = isset($_POST['orgId']) ? mysqli_real_escape_string($conn, $_POST['orgId']) : ($_SESSION['org_id'] ?? null);
$department = isset($_POST['departments']) ? mysqli_real_escape_string($conn, $_POST['departments']) : null;

// Basic validation
if (!$orgId || !$department) {
    echo json_encode([]);
    exit;
}

$doctors = [];
error_log("orgId: $orgId, department: $department");
// SQL query: Fetch only active in-doctors from given department and organization
$query = "
    SELECT doc_id, doctor_name 
    FROM doctors 
    WHERE status = '1' 
      AND org_id = '$orgId' 
      AND doctor_type = 'in'
      AND departments = '$department'
";

$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $doctors[] = [
            'doc_id' => $row['doc_id'],
            'doctor_name' => $row['doctor_name'],
        ];
    }
} else {
    echo json_encode(["error" => mysqli_error($conn)]);
    
    exit;
}

echo json_encode($doctors);
exit;