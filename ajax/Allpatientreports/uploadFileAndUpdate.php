<?php
require_once __DIR__ . "/../../config/functions.php";

header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = "Invalid request method. Use POST.";
    echo json_encode($response);
    exit;
}

$org_id            = $_POST['org_id'] ?? '';
$appoint_id        = $_POST['appoint_register_id'] ?? '';
$patient_name_id   = $_POST['patient_name'] ?? '';
$patientid  =$_POST['appoint_unicode']??'';

if (empty($_FILES['file_upload'])) {
    $response['message'] = "No files uploaded.";
    echo json_encode($response);
    exit;
}

$uploadDir =  __DIR__ . "/../Testimages/";
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}
$appoint_id_safe = mysqli_real_escape_string($conn, $appoint_id);
$org_id_safe     = mysqli_real_escape_string($conn, $org_id);

$checkSql = "SELECT patient_history FROM appointment_online WHERE appoint_register_id = '$appoint_id_safe' AND appoint_unicode='$patientid' AND org_id = '$org_id_safe' LIMIT 1";
$result = mysqli_query($conn, $checkSql);

$existingFiles = [];
if ($result && mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);
    $existingFiles = array_filter(explode(',', $row['patient_history'] ?? ''));
}

// Handle new uploads
$uploadedNames = [];
$files = $_FILES['file_upload'];
$total = count($files['name']);

// Determine current max index to avoid filename collision
$maxIndex = 0;
foreach ($existingFiles as $file) {
    if (preg_match('/_(\d+)\.\w+$/', $file, $matches)) {
        $index = (int)$matches[1];
        if ($index > $maxIndex) {
            $maxIndex = $index;
        }
    }
}

for ($i = 0; $i < $total; $i++) {
    if ($files['error'][$i] === UPLOAD_ERR_OK) {
        $ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
        $newIndex = $maxIndex + $i + 1;
        $newFilename = "{$appoint_id}_{$newIndex}.{$ext}";
        $destination = $uploadDir . $newFilename;

        if (move_uploaded_file($files['tmp_name'][$i], $destination)) {
            $uploadedNames[] = $newFilename;
        }
    }
}

if (empty($uploadedNames)) {
    $response['message'] = "File upload failed.";
    echo json_encode($response);
    exit;
}

// Merge old and new filenames
$finalFileList = array_merge($existingFiles, $uploadedNames);
$fileList = mysqli_real_escape_string($conn, implode(',', $finalFileList));

// Update DB
$sql = "UPDATE appointment_online SET patient_history = '$fileList' WHERE appoint_register_id = '$appoint_id_safe' AND appoint_unicode='$patientid' AND org_id = '$org_id_safe' LIMIT 1";

if (!mysqli_query($conn, $sql)) {
    $response['message'] = "DB Error: " . mysqli_error($conn);
    echo json_encode($response);
    exit;
}

$response['success'] = true;
$response['message'] = "Files uploaded and Appointment Updated Successfullly.";
echo json_encode($response);

