<?php
require_once("../../config/functions.php");
session_start();

// Sanitize input
$item_used_id = trim($_POST['item_used_id'] ?? '');
$modified_by  = $_SESSION['security_id'] ?? '';

if ($item_used_id === '' || $modified_by === '') {
    echo "error: missing data";
    exit;
}

// Prepare query
$delete = "
    UPDATE inp_consumables_used  
    SET status1 = '0', 
        modified_by = '$modified_by', 
        modified_on = NOW()
    WHERE item_used_id = '$item_used_id'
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
