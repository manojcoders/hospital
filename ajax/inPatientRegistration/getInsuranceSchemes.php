<?php
require_once("../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = $_POST['orgId'];

if (empty($orgId)) {
    $orgId = $SessionOrgId;
}

$getInsSchemes = mysqli_query($conn, "SELECT * FROM inp_scheme_type WHERE status='1' AND org_id='$orgId'") or die(mysqli_error($conn));

$schemes = [];
while ($scheme = mysqli_fetch_object($getInsSchemes)) {
    $schemes[] = [
        'schemeId' => $scheme->scheme_type_id,
        'schemeName' => $scheme->scheme_type_name
    ];
}

echo json_encode($schemes);
?>