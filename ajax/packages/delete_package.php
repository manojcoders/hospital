<?php

require_once ("../../config/functions.php");
session_start();

if (!isset($_POST['package_id']) || empty($_POST['package_id'])) {
    die(json_encode(['success' => false, 'message' => 'Package ID missing']));
}

$packageId = mysqli_real_escape_string($conn, $_POST['package_id']);
error_log("PACKAGE ID: " . $packageId);
// Soft delete by setting status = 0
$result = mysqli_query($conn, "UPDATE inp_package SET status1 = '0' WHERE package_id = '$packageId'");

if ($result) {
    echo json_encode(['success' => true, 'message' => 'Package deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: '.mysqli_error($conn)]);
}
?>
