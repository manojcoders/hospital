<?php
require_once("../../config/functions.php");

$procedure_type_id = $_POST['id'];
$modified_by = $_SESSION['security_id'];

$delete = "
    UPDATE inp_procedure_types 
    SET status = '0', modified_by = '$modified_by', modified_at = NOW()
    WHERE procedure_type_id = '$procedure_type_id'
";

mysqli_query($conn, $delete) or die(mysqli_error($conn));
echo "success";
?>