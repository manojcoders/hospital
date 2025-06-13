<?php
require_once("../../config/functions.php");

$room_no_id = $_POST['room_no_id'];
$modified_by = $_SESSION['security_id'];

$delete = "
    UPDATE inp_room_no 
    SET status = '0', modified_by = '$modified_by', modified_at = NOW()
    WHERE room_no_id = '$room_no_id'
";

mysqli_query($conn, $delete) or die(mysqli_error($conn));
echo "success";
?>