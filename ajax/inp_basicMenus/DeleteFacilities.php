<?php
require_once("../../config/functions.php");

$facility_id  = $_POST['facility_id'];
$modified_by  = $_SESSION['security_id'];

$delete = "
    UPDATE inp_facilities 
    SET status = '0', modified_by = '$modified_by', modified_at = NOW()
    WHERE facility_id = '$facility_id'
";

mysqli_query($conn, $delete) or die(mysqli_error($conn));
echo "success";
?>