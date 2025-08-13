<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once("../../config/functions.php");
session_start();
header('Content-Type: application/json');

if (!$conn) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// Session values
$SessionUserId = isset($_SESSION['security_id']) ? intval($_SESSION['security_id']) : 1;
$SessionOrgId  = isset($_SESSION['org_id']) ? intval($_SESSION['org_id']) : 0;

// Get POST values and escape
$med_service_name     = $conn->real_escape_string($_POST['med_service_name']);
$med_service_category = $conn->real_escape_string($_POST['med_service_category']);
$med_service_code     = $conn->real_escape_string($_POST['med_service_code']);
$dept_id              = isset($_POST['dept_id']) ? intval($_POST['dept_id']) : 0;
$charges              = isset($_POST['charges']) ? floatval($_POST['charges']) : 0;
$gst                  = isset($_POST['gst']) ? floatval($_POST['gst']) : 0;
$final_charges        = isset($_POST['final_charges']) ? floatval($_POST['final_charges']) : 0;
$description          = $conn->real_escape_string($_POST['description']);
$serviceId            = isset($_POST['medical_service_id']) ? intval($_POST['medical_service_id']) : 0;
$org_id = isset($_POST['org_id']) && $_POST['org_id'] !== "" ? $_POST['org_id'] : $SessionOrgId;
if (!$med_service_name || !$charges || !$final_charges) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill all required fields.']);
    exit;
}

if (!empty($serviceId)) {
    // Update existing record, including org_id
    $updateSql = "UPDATE inp_medical_services SET 
        med_service_name = '$med_service_name', 
        med_service_category = '$med_service_category', 
        med_service_code = '$med_service_code', 
        dept_id = $dept_id, 
        charges = $charges, 
        gst = $gst, 
        final_charges = $final_charges, 
        description = '$description',
        org_id = $org_id,
        updated_by = $SessionUserId, 
        updated_at = NOW()
        WHERE medical_service_id = $serviceId";

    if ($conn->query($updateSql)) {
        echo json_encode(['status' => 'success', 'message' => 'Medical service updated successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Update failed: ' . $conn->error]);
    }
    exit;
}

// ➤ Check for duplicate code
$checkSql = "SELECT medical_service_id FROM inp_medical_services WHERE med_service_code = '$med_service_code'";
$checkResult = $conn->query($checkSql);
if ($checkResult && $checkResult->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Duplicate service code.']);
    exit;
}
$insertSql = "INSERT INTO inp_medical_services (
    med_service_name, med_service_category, med_service_code,
    dept_id, charges, gst, final_charges,
    description, org_id, created_by, updated_by
) VALUES (
    '$med_service_name', '$med_service_category', '$med_service_code',
    $dept_id, $charges, $gst, $final_charges,
    '$description', '$org_id', $SessionUserId, $SessionUserId
)";

if ($conn->query($insertSql)) {
    echo json_encode(['status' => 'success', 'message' => 'Medical service added successfully.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Insert failed: ' . $conn->error]);
}
?>
