<?php
require_once("../../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$department_name = $_POST['department_name'];
$org_id = $_POST['org_id'];
$doctor_type = $_POST['doctor_type'] ?? null; 

$result = [];

$typeFilter = $doctor_type ? "AND doctor_type='$doctor_type'" : ""; 

// For superadmin
if ($SessionUserId == "1") {
    $get = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND departments='$department_name' AND org_id='$org_id' $typeFilter") or die(mysqli_error($conn));
} else {
    $get = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND departments='$department_name' AND org_id='$SessionOrgId' $typeFilter") or die(mysqli_error($conn));
}

while ($res = mysqli_fetch_object($get)) {
    $result[] = array(
        "doctor_name" => $res->doctor_name,
        "doctor_type" => $res->doctor_type,
        "doc_id" => $res->doc_id
    );
}

echo json_encode($result);
