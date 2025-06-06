<?php
require_once("../../config/functions.php");

$ward_id = $_POST['ward_id'];
$modified_by = $_SESSION['security_id'];

$delete = "
    UPDATE inp_wards 
    SET status = '0', modified_by = '$modified_by', modified_at = NOW()
    WHERE ward_id = '$ward_id'
";

mysqli_query($conn, $delete) or die(mysqli_error($conn));
echo "success";