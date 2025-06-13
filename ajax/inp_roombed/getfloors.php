<?php
require_once("../../config/functions.php");

$org_id = isset($_POST['org_id']) ? $_POST['org_id'] : '';
$response = [];

if (!empty($org_id)) {
  $stmt = $conn->prepare("SELECT floor_id, floor_name FROM inp_floor WHERE org_id = ? AND status = 1");
  $stmt->bind_param("i", $org_id);
  $stmt->execute();
  $result = $stmt->get_result();

  while ($row = $result->fetch_assoc()) {
    $response[] = $row;
  }
}

echo json_encode($response);
