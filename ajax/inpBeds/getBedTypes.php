<?php
require_once "../../config/functions.php";
header('Content-Type: application/json');

$orgId = $_POST["orgId"] ?? '';
$SessionOrgId = $_SESSION["org_id"] ?? '';
$action = $_POST["action"] ?? '';

if (empty($orgId)) {
    $orgId = $SessionOrgId;
}

if ($action == '1' ) {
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
} else if ($action == '2') {
    $query = "
        SELECT * FROM inp_bed_no 
        WHERE status = '1' 
        AND org_id = '$orgId'
        AND bed_no_id NOT IN (
            SELECT bed_no_id FROM inp_beds 
            WHERE org_id = '$orgId' AND status = '1'
        )
    ";
    $get = mysqli_query($conn, $query) or die(mysqli_error($conn));
    $bedNums = [];
    while ($row = mysqli_fetch_object($get)) {
        $bedNums[] = [
            "bedNumId" => $row->bed_no_id,
            "bedNum" => $row->bed_no_name,
        ];
    }
    echo json_encode(["data" => $bedNums]);

}
    

?>
