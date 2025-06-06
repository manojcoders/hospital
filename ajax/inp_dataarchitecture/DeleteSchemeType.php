<?php
require_once("../../config/functions.php");

$scheme_type_id = $_POST['scheme_type_id'];
$modified_by = $_SESSION['security_id'];

$delete = "
    UPDATE inp_scheme_type 
    SET status = '0', modified_by = '$modified_by', modified_at = NOW()
    WHERE scheme_type_id = '$scheme_type_id'
";

mysqli_query($conn, $delete) or die(mysqli_error($conn));
echo "success";