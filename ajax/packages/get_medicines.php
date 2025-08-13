<?php
require_once ("../../config/functions.php");
session_start();

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$addorgid = " AND org_id='" . mysqli_real_escape_string($conn, $SessionOrgId) . "'";
if ($SessionUserId == "1") {
    $addorgid = " ";
}

$query = "SELECT medicine_id, medicine_name,scientific_name,dosage, price FROM medicines WHERE status = '1' $addorgid ORDER BY medicine_name";
$result = mysqli_query($conn, $query);

$medicines = [];
while ($row = mysqli_fetch_assoc($result)) {
    $medicines[] = $row;
}

header('Content-Type: application/json');
echo json_encode($medicines);
?>