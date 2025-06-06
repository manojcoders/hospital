<?php
require_once("../../config/functions.php");

$role_id = $_POST['id'];
$modified_by = $_SESSION['security_id'];

$delete = "
    UPDATE inp_roles 
    SET status = '0', modified_by = '$modified_by', modified_at = NOW()
    WHERE roles_id = '$role_id'
";

mysqli_query($conn, $delete) or die(mysqli_error($conn));
echo "success";