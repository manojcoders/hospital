<?php
require_once("../../config/functions.php");
session_start();

// Sanitize input
$id = trim($_POST['id'] ?? '');
$modified_by  = $_SESSION['security_id'] ?? '';

if ($id === '' || $modified_by === '') {
    echo "error: missing data";
    exit;
}

// Prepare query
$delete = "
    UPDATE consumables_stock 
    SET status = '0', 
        modified_by = '$modified_by', 
        modified_on = NOW()
    WHERE id = '$id'
";

// Execute query
$result = mysqli_query($conn, $delete);

if ($result) {
    echo "success";
} else {
    error_log("Delete Failed: " . mysqli_error($conn));
    echo "error";
}
?>
