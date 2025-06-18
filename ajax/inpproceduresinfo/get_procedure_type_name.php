<?php
require_once("../../config/functions.php");

// Set content type to JSON
header('Content-Type: application/json');

// Initialize response
$response = [
    'success' => false,
    'procedure_type_name' => '',
    'message' => ''
];

try {
    // Get and sanitize input parameters
    $procedure_type_id = isset($_POST['procedure_type_id']) ? trim($_POST['procedure_type_id']) : '';
    $org_id = isset($_POST['org_id']) ? trim($_POST['org_id']) : '';

    // Validate required parameters
    if (empty($procedure_type_id)) {
        $response['message'] = 'Procedure type ID is required';
        echo json_encode($response);
        exit;
    }

    if (empty($org_id)) {
        $response['message'] = 'Organization ID is required';
        echo json_encode($response);
        exit;
    }

    // Prepare and execute query using prepared statement for security
    $stmt = mysqli_prepare($conn, "SELECT procedure_type_name FROM inp_procedure_type 
                                   WHERE procedure_type_id = ? AND org_id = ? AND status = '1' LIMIT 1");
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "ss", $procedure_type_id, $org_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $response['success'] = true;
        $response['procedure_type_name'] = $row['procedure_type_name'];
        $response['message'] = 'Procedure type found successfully';
    } else {
        $response['message'] = 'No procedure type found for the given parameters';
    }

    mysqli_stmt_close($stmt);

} catch (Exception $e) {
    $response['message'] = 'Database error: ' . $e->getMessage();
    error_log('Error in get_procedure_type_name.php: ' . $e->getMessage());
}

echo json_encode($response);
?>