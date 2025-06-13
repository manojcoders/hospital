<?php
require_once("../../config/functions.php");

$bed_id = $_POST['bed_no_id'];
$modified_by = $_SESSION['security_id'];

$delete = "
    UPDATE inp_bed_no 
    SET status = '0', modified_by = '$modified_by', modified_at = NOW()
    WHERE bed_no_id = '$bed_id'
";

mysqli_query($conn, $delete) or die(mysqli_error($conn));
echo "success";