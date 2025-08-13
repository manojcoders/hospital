<?php
require_once("../../config/functions.php");
session_start();

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    if (!isset($conn)) {
        throw new Exception('Database connection not found.');
    }

    // Fetch data from POST using the frontend field names
    $shiftId          = $_POST['Timeslot_id1'] ?? '';
    $orgId            = $_POST['orgId'] ?? ($_SESSION['org_id'] ?? null);
    $shift_name       = $_POST['shift_name'] ?? '';
    $shift_type       = $_POST['shift_type'] ?? '';
    $department       = $_POST['department'] ?? '';
    $available_start_time  = $_POST['available_start_time'] ?? '';
    $available_ending_time = $_POST['available_ending_time'] ?? '';
    $weekdays         = $_POST['weekdays'] ?? '';

    if (empty($orgId)) {
        throw new Exception('Organization ID is required.');
    }

    // Validate required fields
    $required = [
        'Shift Name'       => $shift_name,
        'Shift Type'       => $shift_type,
        'Department'       => $department,
        'Start Time'       => $available_start_time,
        'End Time'         => $available_ending_time,
        'Weekdays'         => $weekdays,
    ];

    foreach ($required as $fieldName => $value) {
        if (empty($value)) {
            throw new Exception("$fieldName is required.");
        }
    }

  
    $orgId              = mysqli_real_escape_string($conn, $orgId);
    $shift_name         = mysqli_real_escape_string($conn, $shift_name);
    $shift_type         = mysqli_real_escape_string($conn, $shift_type);
    $department         = mysqli_real_escape_string($conn, $department);
    $available_start_time= mysqli_real_escape_string($conn, $available_start_time);
    $available_ending_time= mysqli_real_escape_string($conn, $available_ending_time);
    $weekdays           = mysqli_real_escape_string($conn, $weekdays);
    $shiftId            = mysqli_real_escape_string($conn, $shiftId);

    if (!empty($shiftId)) {
        
        $query = "UPDATE inp_shift_details SET
                    org_id = '$orgId',
                    shift_name = '$shift_name',
                    shift_type = '$shift_type',
                    dept_id = '$department',
                    start_time = '$available_start_time',
                    end_time = '$available_ending_time',
                    shift_days = '$weekdays',
                    modified_at = NOW()
                  WHERE shift_id = '$shiftId'";
    $action = "updated";
    } else {
        
        $query = "INSERT INTO inp_shift_details (
                    org_id, shift_name, shift_type, dept_id, start_time, end_time, shift_days, created_at
                  ) VALUES (
                    '$orgId', '$shift_name', '$shift_type', '$department', '$available_start_time', '$available_ending_time', '$weekdays', NOW()
                  )";
        $action = "created";
    }

    if (mysqli_query($conn, $query)) {
        $response['success'] = true;
        $response['message'] = "Shift $action successfully.";
    } else {
        throw new Exception('Database error: ' . mysqli_error($conn));
    }
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
