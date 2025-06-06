<?php
require_once("../../config/functions.php");

$package_type_id = $_POST['package_type_id'] ?? '';
$modified_by = $_SESSION['security_id'];

$delete = "
    UPDATE inp_package_type
    SET status = '0', modified_by = '$modified_by', modified_at = NOW()
    WHERE package_type_id = '$package_type_id'
";

mysqli_query($conn, $delete) or die(mysqli_error($conn));
echo "success";