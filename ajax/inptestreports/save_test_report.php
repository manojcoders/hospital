<?php
// Start output buffering
ob_start();

// Set content type header
header('Content-Type: application/json');

// Error reporting
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'error.log');
error_reporting(E_ALL);

// Include database connection
require_once("../../config/functions.php");

// Initialize response
$response = array('status' => 'error', 'message' => 'Unknown error occurred');

// Try-catch for safer error handling
try {
    // Check database connection
    if (!$conn) {
        throw new Exception('Database connection failed');
    }

    // Only allow POST requests
    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        throw new Exception('Invalid request method');
    }

    // Required fields check
    if (!isset($_POST['organizations']) || !isset($_POST['application_id']) || !isset($_POST['appoint_unicode']) || 
        empty($_POST['organizations']) || empty($_POST['application_id']) || empty($_POST['appoint_unicode'])) {
        throw new Exception('Organization, Application ID, and Patient ID are required');
    }

    // Sanitize inputs
    $org_id = mysqli_real_escape_string($conn, $_POST['organizations']);
    $application_id = mysqli_real_escape_string($conn, $_POST['application_id']);
    $patient_id = mysqli_real_escape_string($conn, $_POST['appoint_unicode']);

    $test_name = isset($_POST['test_name']) ? mysqli_real_escape_string($conn, $_POST['test_name']) : '';
    $test_date = isset($_POST['test_date']) ? mysqli_real_escape_string($conn, $_POST['test_date']) : '';
    $result = isset($_POST['result']) ? mysqli_real_escape_string($conn, $_POST['result']) : '';
    $normal_range = isset($_POST['normal_range']) ? mysqli_real_escape_string($conn, $_POST['normal_range']) : '';
    $unit = isset($_POST['Lab_unit']) ? mysqli_real_escape_string($conn, $_POST['Lab_unit']) : '';
    $lab_technician = isset($_POST['lab_technician']) ? mysqli_real_escape_string($conn, $_POST['lab_technician']) : '';
    $remarks = isset($_POST['remarks']) ? mysqli_real_escape_string($conn, $_POST['remarks']) : '';
    $status = '1';

    // File upload handling
    $file_urls = array();
    if (isset($_FILES['file_upload']['name'][0]) && $_FILES['file_upload']['name'][0] != '') {
        $upload_dir = 'Uploads/test_reports/';
        
        if (!is_dir($upload_dir)) {
            if (!mkdir($upload_dir, 0777, true)) {
                throw new Exception('Failed to create upload directory');
            }
        }

        foreach ($_FILES['file_upload']['name'] as $key => $name) {
            if ($_FILES['file_upload']['error'][$key] == UPLOAD_ERR_OK) {
                $tmp_name = $_FILES['file_upload']['tmp_name'][$key];
                $file_name = time() . '_' . basename($name);
                $file_path = $upload_dir . $file_name;

                if (move_uploaded_file($tmp_name, $file_path)) {
                    $file_urls[] = $file_path;
                } else {
                    throw new Exception('File upload failed for ' . $name);
                }
            }
        }
    }

    // Convert file array to comma-separated string
    $file_url_str = implode(',', $file_urls);

    // Insert query
    $query = "INSERT INTO inp_testreports (
        org_id, patient_id, application_id, test_name, test_date, result, 
        normal_range, unit, lab_technician, file_url, remarks, status1
    ) VALUES (
        '$org_id', '$patient_id', '$application_id', '$test_name', '$test_date', '$result', 
        '$normal_range', '$unit', '$lab_technician', '$file_url_str', '$remarks', '$status'
    )";

    if (mysqli_query($conn, $query)) {
        $response = array('status' => 'success', 'message' => 'Test report saved successfully');
    } else {
        throw new Exception('Database error: ' . mysqli_error($conn));
    }

} catch (Exception $e) {
    $response = array('status' => 'error', 'message' => $e->getMessage());
}

// Send final JSON response
ob_end_clean();
echo json_encode($response);
exit;
