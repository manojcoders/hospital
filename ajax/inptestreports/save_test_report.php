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
    if (!$conn) {
        throw new Exception('Database connection failed');
    }

    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        throw new Exception('Invalid request method');
    }

    if (
        !isset($_POST['organizations'], $_POST['application_id'], $_POST['appoint_unicode']) ||
        empty($_POST['organizations']) || empty($_POST['application_id']) || empty($_POST['appoint_unicode'])
    ) {
        throw new Exception('Organization, Application ID, and Patient ID are required');
    }

    $org_id = mysqli_real_escape_string($conn, $_POST['organizations']);
    $application_id = mysqli_real_escape_string($conn, $_POST['application_id']);
    $patient_id = mysqli_real_escape_string($conn, $_POST['appoint_unicode']);

    $test_name = mysqli_real_escape_string($conn, $_POST['test_name'] ?? '');
    $test_date = mysqli_real_escape_string($conn, $_POST['test_date'] ?? '');
    $result = mysqli_real_escape_string($conn, $_POST['result'] ?? '');
    $normal_range = mysqli_real_escape_string($conn, $_POST['normal_range'] ?? '');
    $unit = mysqli_real_escape_string($conn, $_POST['Lab_unit'] ?? '');
    $lab_technician = mysqli_real_escape_string($conn, $_POST['lab_technician'] ?? '');
    $remarks = mysqli_real_escape_string($conn, $_POST['remarks'] ?? '');
    $status = '1';

    $upload_dir = __DIR__ . "/iptestreports/";
    $relative_dir = "iptestreports/";

    if (!is_dir($upload_dir)) {
        if (!mkdir($upload_dir, 0777, true)) {
            throw new Exception('Failed to create upload directory');
        }
    }

    // Get existing file URLs if record already exists
    $existing_images = [];
    $checkQuery = "SELECT file_url FROM inp_testreports 
                   WHERE org_id='$org_id' AND application_id='$application_id' AND patient_id='$patient_id'";
    $resultCheck = mysqli_query($conn, $checkQuery);
    if ($resultCheck && mysqli_num_rows($resultCheck) > 0) {
        $existingRow = mysqli_fetch_assoc($resultCheck);
        if (!empty($existingRow['file_url'])) {
            $existing_images = explode(',', $existingRow['file_url']);
        }
    }

    $uploaded_files = [];
    if (!empty($_FILES['file_upload']['name'][0])) {
        foreach ($_FILES['file_upload']['name'] as $index => $original_name) {
            if ($_FILES['file_upload']['error'][$index] === UPLOAD_ERR_OK) {
                $ext = pathinfo($original_name, PATHINFO_EXTENSION);
                $unique_prefix = $patient_id ?: $org_id;
                $new_filename = $unique_prefix . "_" . time() . "_$index." . $ext;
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

    $all_files = array_merge($existing_images, $uploaded_files);
    $file_url_str = implode(',', $all_files);

    // Insert or Update logic
    if (mysqli_num_rows($resultCheck) > 0) {
        $updateQuery = "UPDATE inp_testreports SET
            test_name = '$test_name',
            test_date = '$test_date',
            result = '$result',
            normal_range = '$normal_range',
            unit = '$unit',
            lab_technician = '$lab_technician',
            file_url = '$file_url_str',
            remarks = '$remarks',
            status1 = '$status'
            WHERE org_id='$org_id' AND application_id='$application_id' AND patient_id='$patient_id'";
        if (mysqli_query($conn, $updateQuery)) {
            $response = ['status' => 'success', 'message' => 'Test report updated successfully'];
        } else {
            throw new Exception('Update query failed: ' . mysqli_error($conn));
        }
    } else {
        $insertQuery = "INSERT INTO inp_testreports (
            org_id, patient_id, application_id, test_name, test_date, result, 
            normal_range, unit, lab_technician, file_url, remarks, status1
        ) VALUES (
            '$org_id', '$patient_id', '$application_id', '$test_name', '$test_date', '$result', 
            '$normal_range', '$unit', '$lab_technician', '$file_url_str', '$remarks', '$status'
        )";
        if (mysqli_query($conn, $insertQuery)) {
            $response = ['status' => 'success', 'message' => 'Test report saved successfully'];
        } else {
            throw new Exception('Insert query failed: ' . mysqli_error($conn));
        }
    }
} catch (Exception $e) {
    $response = ['status' => 'error', 'message' => $e->getMessage()];
}

ob_end_clean();
echo json_encode($response);
exit;
