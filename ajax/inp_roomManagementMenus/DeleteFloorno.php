<?php
require_once("../../config/functions.php");

$floor_no_id = $_POST['floor_id'];
$modified_by = $_SESSION['security_id'];

$delete = "
    UPDATE inp_floor 
    SET status = '0', modified_by = '$modified_by', modified_at = NOW()
    WHERE floor_id = '$floor_no_id'
";

mysqli_query($conn, $delete) or die(mysqli_error($conn));
echo "success";