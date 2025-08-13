<?php
require_once("../config/functions.php");
header('Content-Type: application/json');

$medicineId = isset($_POST['medicine_id']) ? escape($_POST['medicine_id']) : '';

if (empty($medicineId)) {
    echo json_encode(['success' => false, 'message' => 'Medicine ID is required']);
    exit;
}

$sql = "SELECT price FROM medicines WHERE medicine_id = '$medicineId' LIMIT 1";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo json_encode(['success' => true, 'price' => $row['price']]);
} else {
    echo json_encode(['success' => false, 'message' => 'Price not found']);
}
