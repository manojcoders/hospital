<?php
require_once("../../config/functions.php");

session_start();

$SessionUserId = $_SESSION['security_id'] ?? null;
$SessionRoleId = $_SESSION['role_id'] ?? null;
$SessionOrgId = $_SESSION['org_id'] ?? null;
$orgId = isset($_GET['org_id']) && !empty($_GET['org_id']) ? $_GET['org_id'] : $SessionOrgId;

$room = [];

if (!$orgId) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Organization ID missing']);
    exit;
}

// Use prepared statements to prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM inp_rooms_beds WHERE room_number IS NOT NULL AND room_type IS NOT NULL AND org_id = ?");
$stmt->bind_param("i", $orgId);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    // Decode the beds JSON string safely
    $bedsData = json_decode($row['beds'], true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($bedsData)) {
        // JSON parse error or not an array, skip or handle
        continue;
    }

    foreach ($bedsData as $bed) {
        $room[] = [
            'ward_name'      => $row['department'] ?? null,
            'room_name'      => $row['room_number'] ?? null,
            'bed_number'     => $bed['bed_number'] ?? null,
            'bed_type'       => $bed['bed_type'] ?? null,
            'bed_features'   => $bed['bed_features'] ?? null,
            'price'          => $bed['bed_price'] ?? null,
            'floor_number'   => $row['floor_number'] ?? null,
            'number_of_beds' => $row['number_of_beds'] ?? null,
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($room);
