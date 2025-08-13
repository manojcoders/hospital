<?php
require_once("../../config/functions.php");
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if (isset($_POST['id']) && is_numeric($_POST['id'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);

    error_log("Soft deleting medicine row ID: " . $id);

    $sql = "UPDATE inp_prescription_list SET status1 = '0' WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        if (mysqli_affected_rows($conn) > 0) {
            $response['success'] = true;
            $response['message'] = 'Prescription deleted successfully';
        } else {
            $response['message'] = 'No record found with this ID.';
        }
    } else {
        $response['message'] = 'Execution error: ' . mysqli_error($conn);
    }
} else {
    $response['message'] = 'Invalid ID.';
}

echo json_encode($response);
exit();
