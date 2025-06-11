<?php
require_once("../../config/functions.php");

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
            WHERE status = '1' 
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
        $bedTypesQuery = mysqli_query($conn, "
            SELECT DISTINCT bed_type 
            FROM inp_beds 
            WHERE status = '1' 
              AND org_id = '$orgId' 
              AND room_number = '$roomNumber' 
              AND ward_id = '$wardId' 
              AND floor_number = '$floor_number'
        ") or die(mysqli_error($conn));
    
        $bedTypeIds = [];
        while ($row = mysqli_fetch_assoc($bedTypesQuery)) {
            $bedTypeIds[] = $row['bed_type'];
        }
    
        if (empty($bedTypeIds)) {
            echo json_encode([]);
            exit;
        }
    
        $bedTypeIdsString = implode(",", array_map('intval', $bedTypeIds));
        $bedTypeDetailsQuery = mysqli_query($conn, "
            SELECT bed_type_id, bed_type_name 
            FROM inp_bed_type 
            WHERE bed_type_id IN ($bedTypeIdsString)
        ") or die(mysqli_error($conn));
    
        $response = [];
        while ($row = mysqli_fetch_assoc($bedTypeDetailsQuery)) {
            $response[] = [
                'bed_type_id' => $row['bed_type_id'],
                'bed_type_name' => $row['bed_type_name']
            ];
        }
    
        echo json_encode($response);
        exit;
    
    } else {
        echo json_encode(['error' => 'Missing room number, ward ID, or floor number']);
        exit;
    }
} else if ($action == '5') {

    $roomNumber = isset($_GET['room_number']) ? $_GET['room_number'] : null;
    $wardId = isset($_GET['ward_id']) ? $_GET['ward_id'] : null;
    $floor_number = isset($_GET['floor_number']) ? $_GET['floor_number'] : null;
    $bed_type = isset($_GET['bed_type']) ? $_GET['bed_type'] : null;

    if ($roomNumber && $wardId && $floor_number && $bed_type) {

        $bedsQuery = mysqli_query($conn, "
            SELECT bed_id, bed_number, bed_price
            FROM inp_beds 
            WHERE status = '1' 
              AND org_id = '$orgId'
              AND room_number = '$roomNumber' 
              AND ward_id = '$wardId' 
              AND floor_number = '$floor_number' 
              AND bed_type = '$bed_type'
              AND occupancy_status = '0'
        ") or die(mysqli_error($conn));
    
        $bedData = [];
        while ($row = mysqli_fetch_assoc($bedsQuery)) {
            $bedData[] = [
                'bed_number' => $row['bed_number'],
                'bed_price' => $row['bed_price'],
                'bed_id'  => $row['bed_id'],
            ];
        }
    
        echo json_encode($bedData);
        exit;
    
    } else {
        echo json_encode(['error' => 'Missing room number, ward ID, floor number, or bed type']);
        exit;
    }
} else if ($action == '6') {
    $appointmentId = isset($_GET['appointment_id']) ? $_GET['appointment_id'] : null;
    $patientId = isset($_GET['patient_id']) ? $_GET['patient_id'] : null;

    if ($appointmentId && $patientId && $orgId) {
        $query = mysqli_query($conn, "
            SELECT *
            FROM inp_room_allocation 
            WHERE application_id = '$appointmentId' 
              AND patient_id = '$patientId' 
              AND org_id = '$orgId' 
              AND status1 = '1'
        ") or die(mysqli_error($conn));

        $roomData = mysqli_fetch_assoc($query);

        if ($roomData) {
            echo json_encode($roomData);
        } else {
            echo json_encode(['error' => 'No room allocation found']);
        }
    } else {
        echo json_encode(['error' => 'Missing appointment ID, patient ID, or org ID']);
    }
    exit;
} else {
    echo json_encode(['error' => 'Invalid action']);
    exit;
}