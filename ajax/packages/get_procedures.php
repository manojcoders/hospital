<?php
require_once ("../../config/functions.php");

// Fetch active procedures
$query = "SELECT procedure_id, procedure_name, procedure_cost FROM inp_procedures WHERE status1 = '1' ORDER BY procedure_name";
$result = mysqli_query($conn, $query);

if (!$result) {
    http_response_code(500); 
    echo json_encode(["error" => "Query failed: " . mysqli_error($conn)]);
    exit;
}

$procedures = [];
while ($row = mysqli_fetch_assoc($result)) {
    $procedures[] = $row;
}

header('Content-Type: application/json');
echo json_encode($procedures);
?>