<?php
require_once("../../config/functions.php");

$orgId = isset($_GET['org_id']) && !empty($_GET['org_id']) ? $_GET['org_id'] : $SessionOrgId;
$roomtypeId = $_GET['room_type_id'] ?? null;
$bedPrice = isset($_GET['bed_price']) ? (float)$_GET['bed_price'] : null;
$action = $_GET['action'] ?? null;

header('Content-Type: application/json');

function respond($data) {
    echo json_encode($data);
    exit;
}

if ($action === '1') {
    // Step 1: Get distinct floor IDs from inp_beds
    if($bedPrice){
        $floorIdQuery = mysqli_query($conn, "
        SELECT DISTINCT floor_id 
        FROM inp_beds 
        WHERE status = '1' AND org_id = '$orgId' AND bed_price > '$bedPrice' OR ward_type = 'Emergency'
    ") or die(mysqli_error($conn));

    }elseif($roomtypeId){
        $floorIdQuery = mysqli_query($conn, "
        SELECT DISTINCT floor_id 
        FROM inp_beds 
        WHERE status = '1' AND org_id = '$orgId' AND room_type_id = '$roomtypeId'OR ward_type = 'Emergency'
    ") or die(mysqli_error($conn));

    }else{
    $floorIdQuery = mysqli_query($conn, "
        SELECT DISTINCT floor_id 
        FROM inp_beds 
        WHERE status = '1' AND org_id = '$orgId'
    ") or die(mysqli_error($conn));
    }
    $floorIds = [];
    while ($row = mysqli_fetch_assoc($floorIdQuery)) {
        $floorIds[] = $row['floor_id'];
    }

    $response = [];

    // Step 2: Use those floor IDs to fetch floor names
    if (!empty($floorIds)) {
        $floorIdsStr = "'" . implode("','", $floorIds) . "'";
        $floorNameQuery = mysqli_query($conn, "
            SELECT floor_id, floor_name 
            FROM inp_floor 
            WHERE floor_id IN ($floorIdsStr)
              AND org_id = '$orgId'
              AND status = '1'
        ") or die(mysqli_error($conn));

        while ($floor = mysqli_fetch_assoc($floorNameQuery)) {
            $response[] = [
                'floor_id' => $floor['floor_id'],
                'floor_name' => $floor['floor_name']
            ];
        }
    }

    respond($response);
} elseif ($action === '2') {
    // Get ward IDs linked to this floor
   $floor_id = $_GET['floor_id'] ?? null;

    if (!$floor_id) {
        respond(['error' => 'Missing floor number']);
    }
    if ($bedPrice) {
        $wardIdsQuery = mysqli_query($conn, "
            SELECT DISTINCT ward_id 
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId' AND floor_id = '$floor_id' AND bed_price > '$bedPrice'OR ward_type = 'Emergency'
        ") or die(mysqli_error($conn));
    } elseif ($roomtypeId) {
        $wardIdsQuery = mysqli_query($conn, "
            SELECT DISTINCT ward_id 
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId' AND floor_id = '$floor_id' AND room_type_id = '$roomtypeId'OR ward_type = 'Emergency'
        ") or die(mysqli_error($conn));
    } else {
        $wardIdsQuery = mysqli_query($conn, "
            SELECT DISTINCT ward_id 
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId' AND floor_id = '$floor_id'
        ") or die(mysqli_error($conn));
    }

    $wardIds = [];
    while ($row = mysqli_fetch_assoc($wardIdsQuery)) {
        $wardIds[] = $row['ward_id'];
    }
    // Step 2: Fetch ward_id and ward_name from ward_id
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

    respond($response);

} elseif ($action === '3') {
    // Step 1: Get distinct room_no_id from inp_beds
    $wardId = $_GET['ward_id'] ?? null;
    $floor_id = $_GET['floor_id'] ?? null;
    $room_type_id = $_GET['room_type_id'] ?? null;

    if (!$wardId || !$floor_id || !$room_type_id) {
        respond(['error' => 'Missing ward ID, floor ID, or room type ID']);
    }
    if ($bedPrice) {
        $query = mysqli_query($conn, "
            SELECT DISTINCT room_no_id 
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId' AND ward_id = '$wardId' AND floor_id = '$floor_id' AND bed_price > '$bedPrice'OR ward_type = 'Emergency'
        ") or die(mysqli_error($conn));
    } elseif ($roomtypeId) {
        $query = mysqli_query($conn, "
            SELECT DISTINCT room_no_id 
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId' AND ward_id = '$wardId' AND floor_id = '$floor_id' AND room_type_id = '$roomtypeId'OR ward_type = 'Emergency'
        ") or die(mysqli_error($conn));
    } else {
        $query = mysqli_query($conn, "
            SELECT DISTINCT room_no_id 
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId' AND ward_id = '$wardId' AND floor_id = '$floor_id'
        ") or die(mysqli_error($conn));
    }
    $roomIds = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $roomIds[] = $row['room_no_id'];
    }

    $response = [];

    // Step 2: Fetch room_no_id and room_no_name from inp_room_no
    if (!empty($roomIds)) {
        $roomIdsStr = "'" . implode("','", $roomIds) . "'";
        $roomQuery = mysqli_query($conn, "
            SELECT room_no_id, room_no_name 
            FROM inp_room_no 
            WHERE room_no_id IN ($roomIdsStr)
              AND org_id = '$orgId'
              AND status = '1'
        ") or die(mysqli_error($conn));

        while ($room = mysqli_fetch_assoc($roomQuery)) {
            $response[] = [
                'room_no_id' => $room['room_no_id'],
                'room_no_name' => $room['room_no_name']
            ];
        }
    }

    respond($response);
}elseif ($action === '4') {
    // Step 1: Get distinct bed_type_id from inp_beds
    $room_id = $_GET['room_id'] ?? null;
    $room_type_id = $_GET['room_type_id'] ?? null;
    $wardId = $_GET['ward_id'] ?? null;
    $floor_id = $_GET['floor_id'] ?? null;
    if (!$room_id || !$wardId || !$floor_id || !$room_type_id) {
        respond(['error' => 'Missing room number, ward ID, floor number, or room type ID']);
    }
    if ($bedPrice) {
        $bedTypesQuery = mysqli_query($conn, "
            SELECT DISTINCT bed_type_id 
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId' AND room_no_id = '$room_id' 
              AND ward_id = '$wardId' AND floor_id = '$floor_id' AND bed_price > '$bedPrice'
        ") or die(mysqli_error($conn));
    } elseif ($roomtypeId) {
        $bedTypesQuery = mysqli_query($conn, "
            SELECT DISTINCT bed_type_id 
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId' AND room_no_id = '$room_id' 
              AND ward_id = '$wardId' AND floor_id = '$floor_id' AND room_type_id = '$roomtypeId'
        ") or die(mysqli_error($conn));
    } else {
        $bedTypesQuery = mysqli_query($conn, "
            SELECT DISTINCT bed_type_id 
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId' AND room_no_id = '$room_id' 
              AND ward_id = '$wardId' AND floor_id = '$floor_id'
        ") or die(mysqli_error($conn));
    }

    $bedTypeIds = [];
    while ($row = mysqli_fetch_assoc($bedTypesQuery)) {
        $bedTypeIds[] = $row['bed_type_id'];
    }

    if (empty($bedTypeIds)) respond([]);

    $bedTypeIdsString = "'" . implode("','", $bedTypeIds) . "'";

    // Step 2: Fetch names of bed types
    $bedTypeDetailsQuery = mysqli_query($conn, "
        SELECT bed_type_id, bed_type_name 
        FROM inp_bed_type 
        WHERE bed_type_id IN ($bedTypeIdsString)
        AND org_id = '$orgId'
        AND status = '1'
    ") or die(mysqli_error($conn));

    $response = [];
    while ($row = mysqli_fetch_assoc($bedTypeDetailsQuery)) {
        $response[] = [
            'bed_type_id' => $row['bed_type_id'],
            'bed_type_name' => $row['bed_type_name']
        ];
    }

    respond($response);
}elseif ($action === '5') {
    // Step 1: Get available bed entries from inp_beds
    $bed_type = $_GET['bed_type_id'] ?? null;
    $room_id = $_GET['room_id'] ?? null;
    $room_type_id = $_GET['room_type_id'] ?? null;
    $wardId = $_GET['ward_id'] ?? null;
    $floor_id = $_GET['floor_id'] ?? null;

    if (!$room_id || !$wardId || !$floor_id || !$bed_type || !$room_type_id) {
        respond(['error' => 'Missing room number, ward ID, floor number, room type, or bed type']);
    }
    if ($bedPrice) {
        $query = mysqli_query($conn, "
            SELECT bed_id, bed_no_id, bed_price
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId'
              AND room_no_id = '$room_id' AND ward_id = '$wardId'
              AND floor_id = '$floor_id' AND bed_type_id = '$bed_type'
              AND bed_price > '$bedPrice'OR ward_type = 'Emergency'
        ") or die(mysqli_error($conn));
    } elseif ($roomtypeId) {
        $query = mysqli_query($conn, "
            SELECT bed_id, bed_no_id, bed_price
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId'
              AND room_no_id = '$room_id' AND ward_id = '$wardId'
              AND floor_id = '$floor_id' AND bed_type_id = '$bed_type'
              AND room_type_id = '$roomtypeId'OR ward_type = 'Emergency'
        ") or die(mysqli_error($conn));
    } else {
        $query = mysqli_query($conn, "
            SELECT bed_id, bed_no_id, bed_price
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId'
              AND room_no_id = '$room_id' AND ward_id = '$wardId'
              AND floor_id = '$floor_id' AND bed_type_id = '$bed_type'
        ") or die(mysqli_error($conn));
    }

    $response = [];
    $bedNoIds = [];

    // Collect data and prepare for mapping names
    while ($row = mysqli_fetch_assoc($query)) {
        $bedNoIds[$row['bed_no_id']] = [
            'bed_id' => $row['bed_id'],
            'bed_no_id' => $row['bed_no_id'],
            'bed_price' => $row['bed_price']
        ];
    }

    if (empty($bedNoIds)) respond([]);

    // Step 2: Fetch bed_no_name from inp_bed_no
    $bedNoIdList = "'" . implode("','", array_keys($bedNoIds)) . "'";
    $bedNamesQuery = mysqli_query($conn, "
        SELECT bed_no_id, bed_no_name 
        FROM inp_bed_no 
        WHERE bed_no_id IN ($bedNoIdList)
        AND org_id = '$orgId'
        AND status = '1'
    ") or die(mysqli_error($conn));

    // Map names back to response
    while ($row = mysqli_fetch_assoc($bedNamesQuery)) {
        $id = $row['bed_no_id'];
        if (isset($bedNoIds[$id])) {
            $response[] = [
                'bed_id' => $bedNoIds[$id]['bed_id'],
                'bed_no_id' => $row['bed_no_id'],
                'bed_number' => $row['bed_no_name'],
                'bed_price' => $bedNoIds[$id]['bed_price']
            ];
        }
    }

    respond($response);
}elseif ($action === '6') {
    $appointmentId = $_GET['appointment_id'] ?? null;
    $patientId = $_GET['patient_id'] ?? null;

    if (!$appointmentId || !$patientId || !$orgId) {
        respond(['error' => 'Missing appointment ID, patient ID, or org ID']);
    }

   $query = mysqli_query($conn, "
    SELECT * 
    FROM inp_room_allocation 
    WHERE application_id = '$appointmentId' 
      AND patient_id = '$patientId' 
      AND org_id = '$orgId'
      AND status1 = '1' 
      AND ward_type != 'Emergency'
    ORDER BY room_allocation_id DESC 
    LIMIT 1
") or die(mysqli_error($conn));

    $roomData = mysqli_fetch_assoc($query);

    respond($roomData ? $roomData : ['error' => 'No room allocation found']);

} elseif ($action == '7') {
    $floor_id = isset($_GET['floor_id']) ? $_GET['floor_id'] : null;
    $ward_id = isset($_GET['ward_id']) ? $_GET['ward_id'] : null;

    if (!$floor_id || !$ward_id) respond(['error' => 'Missing floor or ward']);


    if ($bedPrice) {
        $roomtypesQuery = mysqli_query($conn, "
            SELECT DISTINCT room_type_id 
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId' 
              AND floor_id = '$floor_id' AND ward_id = '$ward_id'
              AND bed_price > '$bedPrice'OR ward_type = 'Emergency'
        ") or die(mysqli_error($conn));
    } elseif ($roomtypeId) {
        $roomtypesQuery = mysqli_query($conn, "
            SELECT DISTINCT room_type_id 
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId' 
              AND floor_id = '$floor_id' AND ward_id = '$ward_id'
              AND room_type_id = '$roomtypeId'OR ward_type = 'Emergency'
        ") or die(mysqli_error($conn));
    } else {
        $roomtypesQuery = mysqli_query($conn, "
            SELECT DISTINCT room_type_id 
            FROM inp_beds 
            WHERE status = '1' AND org_id = '$orgId' 
              AND floor_id = '$floor_id' AND ward_id = '$ward_id'
        ") or die(mysqli_error($conn));
    }
        $roomtypeIds = [];
        while ($row = mysqli_fetch_assoc($roomtypesQuery)) {
            $roomtypeIds[] = $row['room_type_id'];
        }

        $response = [];

        if (!empty($roomtypeIds)) {
            $roomtypeIdsStr = "'" . implode("','", $roomtypeIds) . "'";
            $roomtypeDetailsQuery = mysqli_query($conn, "
                SELECT room_type_id, room_type_name 
                FROM inp_room_types 
                WHERE room_type_id IN ($roomtypeIdsStr)
            ") or die(json_encode(['error' => mysqli_error($conn)]));

            while ($roomtype = mysqli_fetch_assoc($roomtypeDetailsQuery)) {
                $response[] = [
                    'room_type_id' => $roomtype['room_type_id'],
                    'room_type_name' => $roomtype['room_type_name']
                ];
            }
        }

        echo json_encode($response);
}elseif ($action === '8') {
    $schemeid = $_GET['scheme_id'] ?? null;
    $orgId = $_GET['org_id'] ?? $SessionOrgId;

    if (!$schemeid || !$orgId) {
        respond(['error' => 'Missing scheme ID or org ID']);
    }

    $query = mysqli_query($conn, "
        SELECT room_type 
        FROM inp_scheme_management 
        WHERE scheme_management_id = '$schemeid' 
        AND org_id = '$orgId' 
        AND status1 = '1'
    ") or die(mysqli_error($conn));

    $roomData = mysqli_fetch_assoc($query);

    respond($roomData ?: ['error' => 'No room allocation found']);
}
else {
    respond(['error' => 'Invalid action']);
}
