<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'] ?? null;
$SessionRoleId = $_SESSION['role_id'] ?? null;
$SessionOrgId = $_SESSION['org_id'] ?? null;
$orgId = isset($_GET['org_id']) && !empty($_GET['org_id']) ? $_GET['org_id'] : $SessionOrgId;
$action = isset($_GET['action']) ? $_GET['action'] : null;


if ($action == '1') {
    $roomquery = mysqli_query($conn, "SELECT DISTINCT(floor_number) FROM inp_rooms_beds WHERE status1 = '1' AND org_id = '$orgId'") or die(mysqli_error($conn));
    
    $response = [];
    while ($row = mysqli_fetch_assoc($roomquery)) {
        $response[] = $row['floor_number'];
    }
    echo json_encode($response);
    exit;
} else if ($action == '2') {

    $floor_number = isset($_GET['floor_number']) ? $_GET['floor_number'] : null;

    if ($floor_number) {
        $wardIdsQuery = mysqli_query($conn, "
            SELECT DISTINCT(ward_id) AS department
            FROM inp_rooms_beds 
            WHERE status1 = '1' AND org_id = '$orgId' AND floor_number = '$floor_number'
        ") or die(mysqli_error($conn));

        $wardIds = [];
        while ($row = mysqli_fetch_assoc($wardIdsQuery)) {
            $wardIds[] = $row['department'];
        }

        $response = [];

        if (!empty($wardIds)) {
            $wardIdsStr = "'" . implode("','", $wardIds) . "'";
            $wardsQuery = mysqli_query($conn, "
                SELECT ward_id, ward_name 
                FROM inp_wards 
                WHERE ward_id IN ($wardIdsStr)
            ") or die(mysqli_error($conn));

            while ($ward = mysqli_fetch_assoc($wardsQuery)) {
                $response[] = [
                    'ward_id' => $ward['ward_id'],
                    'ward_name' => $ward['ward_name']
                ];
            }
        }

        echo json_encode($response);
        exit;
    } else {
        echo json_encode(['error' => 'Missing floor number']);
        exit;
    }
} else if ($action == '3') {

    $wardId = isset($_GET['ward_id']) ? $_GET['ward_id'] : null;
    $floor_number = isset($_GET['floor_number']) ? $_GET['floor_number'] : null;

    if ($wardId && $floor_number) {
        $roomQuery = mysqli_query($conn, "
            SELECT DISTINCT room_number 
            FROM inp_beds 
            WHERE status1 = '1' 
            AND org_id = '$orgId' 
            AND ward_id = '$wardId' 
            AND floor_number = '$floor_number'
        ") or die(mysqli_error($conn));

        $response = [];
        while ($row = mysqli_fetch_assoc($roomQuery)) {
            $response[] = $row['room_number'];
        }

        echo json_encode($response);
        exit;
    } else {
        echo json_encode(['error' => 'Missing ward ID or floor number']);
        exit;
    }
} else if ($action == '4') {

    $roomNumber = isset($_GET['room_number']) ? $_GET['room_number'] : null;
    $wardId = isset($_GET['ward_id']) ? $_GET['ward_id'] : null;
    $floor_number = isset($_GET['floor_number']) ? $_GET['floor_number'] : null;

    if ($roomNumber && $wardId && $floor_number) {
        $bedsQuery = mysqli_query($conn, "
            SELECT * 
            FROM inp_beds 
            WHERE status1 = '1' 
            AND org_id = '$orgId' 
            AND room_number = '$roomNumber' 
            AND ward_id = '$wardId' 
            AND floor_number = '$floor_number'
        ") or die(mysqli_error($conn));

        $response = [];
        while ($row = mysqli_fetch_assoc($bedsQuery)) {
            $response[] = [
                'bed_number' => $row['bed_number'],
                'bed_type' => $row['bed_type'],
                'bed_features' => $row['bed_features'],
                'price' => $row['bed_price']
            ];
        }

        echo json_encode($response);
        exit;
    } else {
        echo json_encode(['error' => 'Missing room number, ward ID, or floor number']);
        exit;
    }
} else {
    echo json_encode(['error' => 'Invalid action']);
    exit;
}

// // Use prepared statements to prevent SQL injection
// $stmt = $conn->prepare("SELECT * FROM inp_rooms_beds WHERE room_number IS NOT NULL AND room_type IS NOT NULL AND org_id = ?");
// $stmt->bind_param("i", $orgId);
// $stmt->execute();
// $result = $stmt->get_result();

// while ($row = $result->fetch_assoc()) {
//     // Decode the beds JSON string safely
//     $bedsData = json_decode($row['beds'], true);

//     if (json_last_error() !== JSON_ERROR_NONE || !is_array($bedsData)) {
//         // JSON parse error or not an array, skip or handle
//         continue;
//     }

//     foreach ($bedsData as $bed) {
//         $room[] = [
//             'ward_name'      => $row['department'] ?? null,
//             'room_name'      => $row['room_number'] ?? null,
//             'bed_number'     => $bed['bed_number'] ?? null,
//             'bed_type'       => $bed['bed_type'] ?? null,
//             'bed_features'   => $bed['bed_features'] ?? null,
//             'price'          => $bed['bed_price'] ?? null,
//             'floor_number'   => $row['floor_number'] ?? null,
//             'number_of_beds' => $row['number_of_beds'] ?? null,
//         ];
//     }
// }

// header('Content-Type: application/json');
// echo json_encode($room);
