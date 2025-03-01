<?php
require_once "../config/functions.php";
$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];

$result = [];

$old_password = md5($_POST['old_password']);
$new_password = md5($_POST['new_password']);
$confirm_password = md5($_POST['confirm_password']);

$qryCheckOldPassword = mysqli_query($conn, "SELECT * FROM security WHERE security_password='$old_password' AND security_id='$SessionUserId'") or die(mysqli_error($conn));
$countCheck = mysqli_num_rows($qryCheckOldPassword);

if($countCheck == 1) {
    $UpdateMenuData = mysqli_query($conn, "UPDATE security SET security_password='$new_password' WHERE security_id='$SessionUserId'") or die(mysqli_error($conn));

    $result = array(
        'status' => "success",
        'message' => "Create Password Successfully.",
        'data' => []
    );
} else {
    $result = array(
        'status' => "failed",
        'message' => "Create Password Failed.",
        'data' => []
    );
}   


echo json_encode($result);

