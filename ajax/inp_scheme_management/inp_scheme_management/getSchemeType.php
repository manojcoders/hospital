<?php
require_once("../../config/functions.php");
session_start();

$SessionOrgId = $_SESSION['org_id'] ?? '';
$addOrgId = " AND org_id='".mysqli_real_escape_string($conn, $SessionOrgId)."'";
if ($_SESSION['security_id'] == "1") {
    $addOrgId = "";
}

$query = "SELECT scheme_type_id, scheme_type_name 
          FROM inp_scheme_type 
          WHERE status = 1 $addOrgId 
          ORDER BY scheme_type_name ASC";

$result = mysqli_query($conn, $query);

$schemeTypes = [];
while ($row = mysqli_fetch_assoc($result)) {
    $schemeTypes[] = [
        'scheme_type_id' => $row['scheme_type_id'],
        'scheme_type_name' => $row['scheme_type_name']
    ];
}

header('Content-Type: application/json');
echo json_encode($schemeTypes);
?>
