<?php
require_once("../../config/functions.php");
$procedure_id = isset($_POST['procedure_id']) ? (int) $_POST['procedure_id'] : 0;
$deleted_by   = isset($_SESSION['security_id']) ? $_SESSION['security_id'] : 0;
$current_time = date("Y-m-d H:i:s");

if ($procedure_id > 0) {
    $query = "
        UPDATE inp_procedures 
        SET status1     = '0',
            modified_by = '$deleted_by',
            updated_at  = '$current_time'
        WHERE procedure_id = '$procedure_id'
    ";
    $delete = mysqli_query($conn, $query);
    echo ($delete) ? 1 : "MySQL ERROR: " . mysqli_error($conn);
} else {
    echo "Invalid ID: $procedure_id";
}
