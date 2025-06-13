<?php
require_once("../../config/functions.php");

$org_id = isset($_POST['org_id']) ? $_POST['org_id'] : '';
$response = [];

if (!empty($org_id)) {
    $stmt = $conn->prepare("SELECT room_no_id, room_no_name FROM inp_room_no WHERE org_id = ? AND status = 1");
    $stmt->bind_param("i", $org_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $response[] = $row;
    }
}

echo json_encode($response);
?>
