<?php
require_once("../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];



$org_id = $_POST['org_id'];
if($SessionUserId=='1'){
    $SessionOrgId = $org_id;
}
$id = generateNextDocID($conn, $SessionOrgId, $SessionUserId, $currentDate);

echo json_encode($id);
?>


