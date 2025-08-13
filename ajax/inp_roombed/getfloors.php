<?php
require_once("../../config/functions.php");

$org_id = isset($_POST['org_id']) ? intval($_POST['org_id']) : 0;
$response = [];

if ($org_id > 0) {
  $query = "SELECT floor_id, floor_name FROM inp_floor WHERE org_id = '$org_id' AND status = 1";
  $result = mysqli_query($conn, $query);

  if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
      $response[] = $row;
    }
  }
}

header('Content-Type: application/json');
echo json_encode($response);
