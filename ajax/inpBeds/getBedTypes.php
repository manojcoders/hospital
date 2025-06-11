<?php
require_once "../../config/functions.php";
header('Content-Type: application/json');

$orgId = $_POST["orgId"] ?? '';
$floor = $_POST["floor"] ?? '';
$ward = $_POST["ward"] ?? '';
$SessionOrgId = $_SESSION["org_id"] ?? '';

if (empty($orgId)) {
    $orgId = $SessionOrgId;
}

    $query = "SELECT * FROM inp_bed_type WHERE status = '1' AND org_id = '$orgId';";
    $get = mysqli_query($conn, $query) or die(mysqli_error($conn));
    $bedTypes = [];
    while ($row = mysqli_fetch_object($get)) {
        $bedTypes[] = [
            "bedTypeId" => $row->bed_type_id,
            "bedType" => $row->bed_type_name,
        ];
    }
    echo json_encode(["data" => $bedTypes]);

?>
