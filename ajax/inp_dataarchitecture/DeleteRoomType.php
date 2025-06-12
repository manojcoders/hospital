<?php
require_once("../../config/functions.php");

$room_type_id = $_POST['room_type_id'];
$modified_by  = $_SESSION['security_id'];

$delete = "
    UPDATE inp_room_types 
    SET status = '0', modified_by = '$modified_by', modified_at = NOW()
    WHERE room_type_id = '$room_type_id'
";

mysqli_query($conn, $delete) or die(mysqli_error($conn));
echo "success";