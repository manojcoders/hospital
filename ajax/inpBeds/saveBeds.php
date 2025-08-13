<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$orgId  = $_POST['orgId'];
$org_id = ($SessionUserId == "1" && $SessionRoleId == "1") ? $orgId : $SessionOrgId;

$floor     = escape($_POST['floor']);
$ward      = escape($_POST['ward']);
$roomType  = escape($_POST['roomType']);
$rooms     = $_POST['room'];
$bedNumbers = $_POST['bedNumber'];
$bedTypes   = $_POST['bedType'];
$prices     = $_POST['price'];

$response = [];

// ✅ Step 1: Get ward_type from inp_wards
$wardType = '';
$wardTypeQuery = mysqli_query($conn, "SELECT ward_type FROM inp_wards WHERE ward_id = '$ward' AND status = '1' LIMIT 1");
if ($wardTypeQuery && mysqli_num_rows($wardTypeQuery) > 0) {
    $wardTypeRow = mysqli_fetch_assoc($wardTypeQuery);
    $wardType = $wardTypeRow['ward_type'];
}

// Group beds by room
$roomBeds = [];
for ($i = 0; $i < count($bedNumbers); $i++) {
    $room = $rooms[$i];
    $price = escape($prices[$i]);
    $roomBeds[$room][] = [
        'bedNumber' => $bedNumbers[$i],
        'bedType'   => $bedTypes[$i],
        'price'     => $price
    ];
}

// Process each room
foreach ($roomBeds as $room => $bedsToInsert) {
    $bedLimitQuery = mysqli_query($conn, "
        SELECT number_of_beds 
        FROM inp_rooms_beds        
        WHERE floor_id = '$floor' AND ward_id = '$ward' AND room_type_id = '$roomType' AND room_no_id = '$room' AND status1 = '1' AND org_id = '$org_id' 
        LIMIT 1
    ") or die(mysqli_error($conn));

    if (mysqli_num_rows($bedLimitQuery) > 0) {
        $bedLimitRow = mysqli_fetch_assoc($bedLimitQuery);
        $maxBedsAllowed = (int)$bedLimitRow['number_of_beds'];

        $currentBedsQuery = mysqli_query($conn, "
            SELECT COUNT(*) as total 
            FROM inp_beds 
            WHERE floor_id = '$floor' AND ward_id = '$ward' AND room_type_id = '$roomType' AND room_no_id = '$room' AND status = '1' AND org_id = '$org_id' 
        ") or die(mysqli_error($conn));

        $currentBedsRow = mysqli_fetch_assoc($currentBedsQuery);
        $currentBedCount = (int)$currentBedsRow['total'];
        $newBedsCount = count($bedsToInsert);

        if (($currentBedCount + $newBedsCount) <= $maxBedsAllowed) {
            foreach ($bedsToInsert as $bed) {
                $bedNoId = $bed['bedNumber']; 

                $bedAvailabilityQuery = mysqli_query($conn, "
                    SELECT bed_no_id 
                    FROM inp_beds 
                    WHERE floor_id = '$floor' 
                    AND ward_id = '$ward' 
                    AND room_type_id = '$roomType' 
                    AND room_no_id = '$room' 
                    AND bed_no_id = '$bedNoId' 
                    AND status = '1' 
                    AND org_id = '$org_id'
                    LIMIT 1
                ") or die(mysqli_error($conn));

                if (mysqli_num_rows($bedAvailabilityQuery) > 0) {
                    $response[] = [
                        'status' => 'error',
                        'bedNumber' => $bedNoId,
                        'room' => $room,
                        'message' => "Bed number $bedNoId is already occupied in Room $room."
                    ];
                    continue;
                }

                // ✅ Step 2: Add ward_type into insert
                $insertBedQuery = "
                    INSERT INTO inp_beds (
                        floor_id, ward_id, ward_type, room_type_id, room_no_id, bed_no_id, bed_type_id, bed_price, created_by, org_id
                    ) VALUES (
                        '$floor', '$ward', '$wardType', '$roomType', '$room', '$bedNoId', '{$bed['bedType']}', '{$bed['price']}', '$SessionUserId', '$org_id'
                    )
                ";

                $insertBedResult = mysqli_query($conn, $insertBedQuery);

                if ($insertBedResult) {
                    $response[] = [
                        'status' => 'success',
                        'bedNumber' => $bedNoId,
                        'room' => $room,
                        'message' => "Bed $bedNoId successfully added to Room $room."
                    ];
                } else {
                    $response[] = [
                        'status' => 'error',
                        'bedNumber' => $bedNoId,
                        'room' => $room,
                        'message' => "Database error: " . mysqli_error($conn)
                    ];
                }
            }
        } else {
            $response[] = [
                'status' => 'error',
                'room' => $room,
                'message' => "Cannot insert beds for Room $room. Adding $newBedsCount beds would exceed the limit of $maxBedsAllowed beds. Current beds: $currentBedCount."
            ];
        }
    } else {
        $response[] = [
            'status' => 'error',
            'room' => $room,
            'message' => "Room configuration not found for Room $room."
        ];
    }
}

echo json_encode($response);
?>
