<?php
require_once ("../../config/functions.php");


$result = mysqli_query($conn, "SELECT test_id, test_name, test_price FROM tests WHERE status = '1' ORDER BY test_name");

if (!$result) {
    http_response_code(500); 
    echo json_encode(["error" => "Query failed: " . mysqli_error($conn)]);
    exit;
}
$tests = [];
while ($row = mysqli_fetch_assoc($result)) {
    $tests[] = $row;
}

header('Content-Type: application/json');
echo json_encode($tests);
?>