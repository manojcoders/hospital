<?php
require_once("../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = $_POST['orgId'];
$department = $_POST['department'];

if (empty($orgId)) {
    $orgId = $SessionOrgId;
}

$getPackages = mysqli_query($conn, "SELECT * FROM inp_package WHERE department='$department' AND org_id='$orgId' AND status1='1'") or die(mysqli_error($conn));

$packages = [];
while ($package = mysqli_fetch_object($getPackages)) {
    $packages[] = [
        'packageId' => $package->package_id,
        'packageName' => $package->package_name
    ];
}

echo json_encode($packages);
?>