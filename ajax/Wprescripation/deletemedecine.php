<?php
require_once("../../config/functions.php");
header('Content-Type: application/json');


// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }

// $response = ['success' => false, 'message' => ''];


    $id = $_POST['id'];

    error_log("Soft deleting medicine row ID: " . $id);

    $sql = "UPDATE inp_prescription_list SET status1 = '0' WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $affected = mysqli_stmt_affected_rows($stmt);
            if ($affected > 0) {
                $response['success'] = true;
                $response['message'] = 'Prescription deleted successfully';
            } else {
                $response['message'] = 'No record found with this ID.';
            }
        } else {
            $response['message'] = 'Execution error: ' . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        $response['message'] = 'Preparation error: ' . mysqli_error($conn);
    }

// error_log("Delete response: " . print_r($response, true));

echo json_encode($response);
exit();
?>
