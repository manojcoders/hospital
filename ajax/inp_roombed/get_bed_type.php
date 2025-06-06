<?php
require_once("../../config/functions.php");
header('Content-Type: application/json');

// $org_id = isset($_GET['org_id']) ? intval($_GET['org_id']) : 0;

$org_id = $_POST['org_id'];

if ($org_id <= 0) {
    echo json_encode(["error" => "Invalid org_id", "org_id" => $org_id]);
    exit;
}

$data = [];

$query = "SELECT bed_type_id, bed_type_name FROM inp_bed_type WHERE org_id = $org_id AND status = '1'";
$result = mysqli_query($conn, $query);

if (!$result) {
    echo json_encode(["error" => mysqli_error($conn)]);
    exit;
}

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>