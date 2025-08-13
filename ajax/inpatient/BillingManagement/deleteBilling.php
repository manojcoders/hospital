<?php
require_once("../../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['billing_id']) || empty($_POST['billing_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Billing ID is required']);
        exit;
    }
    
    $billing_id = mysqli_real_escape_string($conn, $_POST['billing_id']);
    
    // Check if record exists
    $checkQuery = "SELECT billing_id, patient_id, bill_number FROM inp_billing WHERE billing_id = '$billing_id'";
    if ($SessionUserId != "1") {
        $checkQuery .= " AND org_id = '$SessionOrgId'";
    }
    
    $checkResult = mysqli_query($conn, $checkQuery);
    
    if (!$checkResult || mysqli_num_rows($checkResult) == 0) {
        echo json_encode(['status' => 'error', 'message' => 'Billing record not found']);
        exit;
    }
    
    // Delete the record (soft delete)
    $deleteQuery = "UPDATE inp_billing SET status1 = '0', modified_by = '$SessionUserId', updated_at = NOW() WHERE billing_id = '$billing_id'";
    
    if (mysqli_query($conn, $deleteQuery)) {
        echo json_encode(['status' => 'success', 'message' => 'Billing record deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete billing record: ' . mysqli_error($conn)]);
    }
    
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

mysqli_close($conn);
?>