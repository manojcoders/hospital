<?php
// Start output buffering
ob_start();
header('Content-Type: application/json');

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'error.log');
error_reporting(E_ALL);

require_once("../../config/functions.php");

$response = ['status' => 'error', 'message' => 'Unknown error occurred'];

try {
    if (!$conn) throw new Exception('Database connection failed');
    if ($_SERVER['REQUEST_METHOD'] != 'POST') throw new Exception('Invalid request method');

    if (
        !isset($_POST['organizations'], $_POST['application_id'], $_POST['appoint_unicode']) ||
        empty($_POST['organizations']) || empty($_POST['application_id']) || empty($_POST['appoint_unicode'])
    ) {
        throw new Exception('Organization, Application ID, and Patient ID are required');
    }

    $org_id = mysqli_real_escape_string($conn, $_POST['organizations']);
    $application_id = mysqli_real_escape_string($conn, $_POST['application_id']);
    $patient_id = mysqli_real_escape_string($conn, $_POST['appoint_unicode']);

    // New inputs
    $inputs = [
        'test_name'       => mysqli_real_escape_string($conn, $_POST['test_name'] ?? ''),
        'test_date'       => mysqli_real_escape_string($conn, $_POST['test_date'] ?? ''),
        'result'          => mysqli_real_escape_string($conn, $_POST['result'] ?? ''),
        'normal_range'    => mysqli_real_escape_string($conn, $_POST['normal_range'] ?? ''),
        'unit'            => mysqli_real_escape_string($conn, $_POST['Lab_unit'] ?? ''),
        'lab_technician'  => mysqli_real_escape_string($conn, $_POST['lab_technician'] ?? ''),
        'remarks'         => mysqli_real_escape_string($conn, $_POST['remarks'] ?? ''),
    ];
    $status = '1';

    $upload_dir = __DIR__ . "/iptestreports/";
    $relative_dir = "iptestreports/";

    if (!is_dir($upload_dir)) {
        if (!mkdir($upload_dir, 0777, true)) {
            throw new Exception('Failed to create upload directory');
        }
    }

    // Get existing data
    $existing = [];
    $checkQuery = "SELECT * FROM inp_testreports 
                   WHERE org_id='$org_id' AND application_id='$application_id' AND patient_id='$patient_id'";
    $resultCheck = mysqli_query($conn, $checkQuery);
    if ($resultCheck && mysqli_num_rows($resultCheck) > 0) {
        $existing = mysqli_fetch_assoc($resultCheck);
    }

    // File upload logic
    $existing_files = !empty($existing['file_url']) ? explode(',', $existing['file_url']) : [];
    $uploaded_files = [];
    if (!empty($_FILES['file_upload']['name'][0])) {
        foreach ($_FILES['file_upload']['name'] as $index => $original_name) {
            if ($_FILES['file_upload']['error'][$index] === UPLOAD_ERR_OK) {
                $ext = pathinfo($original_name, PATHINFO_EXTENSION);
                $new_filename = $patient_id . "_" . time() . "_$index." . $ext;
                $destination = $upload_dir . $new_filename;
                $relative_path = $relative_dir . $new_filename;

                if (move_uploaded_file($_FILES['file_upload']['tmp_name'][$index], $destination)) {
                    $uploaded_files[] = $relative_path;
                } else {
                    throw new Exception("Failed to upload file: $original_name");
                }
            }
        }
    }
    $file_url_str = mysqli_real_escape_string($conn, implode(',', array_merge($existing_files, $uploaded_files)));

    // Append all values
    $final = [];
    foreach ($inputs as $key => $new_val) {
        $existing_val = $existing[$key] ?? '';
        $merged = trim($existing_val) ? $existing_val . ',' . $new_val : $new_val;
        $final[$key] = mysqli_real_escape_string($conn, $merged);
    }

    // Insert or update
    if (!empty($existing)) {
        $updateQuery = "UPDATE inp_testreports SET
            test_name = '{$final['test_name']}',
            test_date = '{$final['test_date']}',
            result = '{$final['result']}',
            normal_range = '{$final['normal_range']}',
            unit = '{$final['unit']}',
            lab_technician = '{$final['lab_technician']}',
            file_url = '$file_url_str',
            remarks = '{$final['remarks']}',
            status1 = '$status',
            updated_by = '$SessionUserId'
            WHERE org_id='$org_id' AND application_id='$application_id' AND patient_id='$patient_id'";
        if (mysqli_query($conn, $updateQuery)) {
            $response = ['status' => 'success', 'message' => 'Test report updated with appended values'];
        } else {
            throw new Exception('Update failed: ' . mysqli_error($conn));
        }
    } else {
        $insertQuery = "INSERT INTO inp_testreports (
            org_id, patient_id, application_id, test_name, test_date, result, 
            normal_range, unit, lab_technician, file_url, remarks, status1, created_by
        ) VALUES (
            '$org_id', '$patient_id', '$application_id',
            '{$final['test_name']}', '{$final['test_date']}', '{$final['result']}',
            '{$final['normal_range']}', '{$final['unit']}', '{$final['lab_technician']}',
            '$file_url_str', '{$final['remarks']}', '$status', '$SessionUserId'
        )";
        if (mysqli_query($conn, $insertQuery)) {
            $response = ['status' => 'success', 'message' => 'Test report saved successfully'];
        } else {
            throw new Exception('Insert failed: ' . mysqli_error($conn));
        }
    }
} catch (Exception $e) {
    $response = ['status' => 'error', 'message' => $e->getMessage()];
}

ob_end_clean();
echo json_encode($response);
exit;
