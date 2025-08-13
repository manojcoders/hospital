<?php
require_once("../../../config/config.php");
$langDeleted = 0;

$delete_id = $_POST['role_id'];
$roleDelete = mysqli_query($conn,"UPDATE roles SET status='0' WHERE role_id ='$delete_id'") or die(mysqli_error($conn));

$deletePrevRoles = mysqli_query($conn, "DELETE FROM role_menus WHERE role_id='$delete_id'") or die(mysqli_error($conn));

if($roleDelete) {
    $langDeleted = 1;
}

echo $langDeleted;







