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

    // Escape inputs
    $procedure_type_id_esc = mysqli_real_escape_string($conn, $procedure_type_id);
    $org_id_esc = mysqli_real_escape_string($conn, $org_id);

    // Direct query execution without bind_param
    $query = "SELECT procedure_type_name 
              FROM inp_procedure_type 
              WHERE procedure_type_id = '$procedure_type_id_esc' 
              AND org_id = '$org_id_esc' 
              AND status = '1' 
              LIMIT 1";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        throw new Exception('Query execution failed: ' . mysqli_error($conn));
    }

    if ($row = mysqli_fetch_assoc($result)) {
        $response['success'] = true;
        $response['procedure_type_name'] = $row['procedure_type_name'];
        $response['message'] = 'Procedure type found successfully';
    } else {
        $response['message'] = 'No procedure type found for the given parameters';
    }

} catch (Exception $e) {
    $response['message'] = 'Database error: ' . $e->getMessage();
    error_log('Error in get_procedure_type_name.php: ' . $e->getMessage());
}

echo json_encode($response);
?>
