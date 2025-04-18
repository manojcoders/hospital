<?php
require_once("../../config/functions.php");

header("Content-Type: application/json");

// Query to fetch templates
$result = mysqli_query($conn, "SELECT test_group_id , test_group_name, test_id, test_group_price FROM test_group WHERE status = 1 ORDER BY test_group_id  DESC");

$templates = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $templates[] = [
            'test_group_id' => $row['test_group_id'], // Include the id of the template
            'test_group_name' => $row['test_group_name'],
            'test_id' => json_decode($row['test_id'], true) ?? [], // Decode and return the tests as an array
            'test_group_price' => $row['test_group_price'],
        ];
    }

    // Respond with JSON
    echo json_encode([
        'success' => true,
        'templates' => $templates
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch templates.',
        'error' => mysqli_error($conn)
    ]);
}
?>
