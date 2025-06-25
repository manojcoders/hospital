<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = $_POST['orgId'];
$org_id = ($SessionUserId == "1" && $SessionRoleId == "1") ? $orgId : $SessionOrgId;

$floor     = escape($_POST['floor']);
$ward      = escape($_POST['ward']);
$roomType  = escape($_POST['roomType']);
$rooms = $_POST['room'];
$bedNumbers = $_POST['bedNumber'];
$bedTypes = $_POST['bedType'];
$prices = $_POST['price'];

$response = [];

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
    // Check room configuration and bed limit
    $bedLimitQuery = mysqli_query($conn, "
        SELECT number_of_beds 
        FROM inp_rooms_beds        
        WHERE floor_id = '$floor' AND ward_id = '$ward' AND room_type_id = '$roomType' AND room_no_id = '$room' AND status1 = '1' AND org_id = '$org_id' 
        LIMIT 1
    ") or die(mysqli_error($conn));
    
    if (mysqli_num_rows($bedLimitQuery) > 0) {
        $bedLimitRow = mysqli_fetch_assoc($bedLimitQuery);
        $maxBedsAllowed = (int)$bedLimitRow['number_of_beds'];
        
        // Get current bed count in the room
        $currentBedsQuery = mysqli_query($conn, "
            SELECT COUNT(*) as total 
            FROM inp_beds 
            WHERE floor_id = '$floor' AND ward_id = '$ward' AND room_type_id = '$roomType' AND room_no_id = '$room' AND status = '1' AND org_id = '$org_id' 
        ") or die(mysqli_error($conn));

        $currentBedsRow = mysqli_fetch_assoc($currentBedsQuery);
        $currentBedCount = (int)$currentBedsRow['total'];
        $newBedsCount = count($bedsToInsert);
        
        // Check if adding new beds would exceed the limit
        if (($currentBedCount + $newBedsCount) <= $maxBedsAllowed) {
            
            // Check availability of each bed before inserting
            foreach ($bedsToInsert as $bed) {
                $bedNoId = $bed['bedNumber']; 
                
                // Check if this specific bed number already exists in this room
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
                
                // If bed number is already taken
                if (mysqli_num_rows($bedAvailabilityQuery) > 0) {
                    $response[] = [
                        'status' => 'error',
                        'bedNumber' => $bedNoId,
                        'room' => $room,
                        'message' => "Bed number $bedNoId is already occupied in Room $room."
                    ];
                    continue; // Skip this bed and move to next
                }
                
                // If bed is available, proceed with insertion
                $insertBedQuery = "
                    INSERT INTO inp_beds (
                        floor_id, ward_id, room_type_id, room_no_id, bed_no_id, bed_type_id, bed_price, created_by, org_id
                    ) VALUES (
                        '$floor', '$ward', '$roomType', '$room', '$bedNoId', '{$bed['bedType']}', '{$bed['price']}', '$SessionUserId', '$org_id'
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
            // Room capacity would be exceeded
            $response[] = [
                'status' => 'error',
                'room' => $room,
                'message' => "Cannot insert beds for Room $room. Adding $newBedsCount beds would exceed the limit of $maxBedsAllowed beds. Current beds: $currentBedCount."
            ];
        }
    } else {
        // Room configuration not found
        $response[] = [
            'status' => 'error',
            'room' => $room,
            'message' => "Room configuration not found for Room $room."
        ];
    }
}

echo json_encode($response);
?>