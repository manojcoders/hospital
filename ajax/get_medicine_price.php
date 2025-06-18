<?php
require_once("../config/functions.php");
header('Content-Type: application/json');

$medicineId = $_POST['medicine_id'] ?? '';

if (empty($medicineId)) {
    echo json_encode(['success' => false, 'message' => 'Medicine ID is required']);
    exit;
}

$sql = "SELECT price FROM medicines WHERE medicine_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $medicineId);  
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode(['success' => true, 'price' => $row['price']]);
} else {
    echo json_encode(['success' => false, 'message' => 'Price not found']);
}
?>
