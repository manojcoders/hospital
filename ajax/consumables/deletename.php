<?php
require_once("../../config/functions.php");
session_start();

// Sanitize input
$item_name_id = trim($_POST['item_name_id'] ?? '');
$modified_by  = $_SESSION['security_id'] ?? '';

if ($item_name_id === '' || $modified_by === '') {
    echo "error: missing data";
    exit;
}

// Prepare query
$delete = "
    UPDATE consumables_item_names 
    SET status = '0', 
        modified_by = '$modified_by', 
        modified_on = NOW()
    WHERE item_name_id = '$item_name_id'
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
