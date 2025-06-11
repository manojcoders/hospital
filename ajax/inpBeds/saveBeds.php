<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = $_POST['orgId'] ?: $SessionOrgId;
$floor = $_POST['floor'];
$ward = $_POST['ward'];
$rooms = $_POST['room'];
$bedNumbers = $_POST['bedNumber'];
$bedTypes = $_POST['bedType'];
$prices = $_POST['price'];

$response = [];

// Group beds by room
$roomBeds = [];

for ($i = 0; $i < count($bedNumbers); $i++) {
    $room = $rooms[$i];

    $roomBeds[$room][] = [
        'bedNumber' => $bedNumbers[$i],
        'bedType'   => $bedTypes[$i],
        'price'     => $prices[$i]
    ];
}

// Now process room by room
foreach ($roomBeds as $room => $bedsToInsert) {
    $bedLimitQuery = mysqli_query($conn, "
        SELECT number_of_beds 
        FROM inp_rooms_beds 
        WHERE floor_number = '$floor' AND ward_id = '$ward' AND room_number = '$room' AND status1 = '1' 
        LIMIT 1
    ") or die(mysqli_error($conn));

    if (mysqli_num_rows($bedLimitQuery) > 0) {
        $bedLimitRow = mysqli_fetch_assoc($bedLimitQuery);
        $maxBedsAllowed = (int)$bedLimitRow['number_of_beds'];

        $currentBedsQuery = mysqli_query($conn, "
            SELECT COUNT(*) as total 
            FROM inp_beds 
            WHERE floor_number = '$floor' AND ward_id = '$ward' AND room_number = '$room' AND org_id = '$orgId'
        ") or die(mysqli_error($conn));

        $currentBedsRow = mysqli_fetch_assoc($currentBedsQuery);
        $currentBedCount = (int)$currentBedsRow['total'];

        $newBedsCount = count($bedsToInsert);

        if (($currentBedCount + $newBedsCount) <= $maxBedsAllowed) {
            // Insert all beds for this room
            foreach ($bedsToInsert as $bed) {
                $query = "
                    INSERT INTO inp_beds (
                        floor_number, ward_id, room_number, bed_number, bed_type, bed_price, created_by, org_id
                    ) VALUES (
                        '$floor', '$ward', '$room', '{$bed['bedNumber']}', '{$bed['bedType']}', '{$bed['price']}', '$SessionUserId', '$orgId'
                    )
                ";

                $result = mysqli_query($conn, $query);

                if ($result) {
                    $response[] = ['status' => 'success', 'bedNumber' => $bed['bedNumber']];
                } else {
                    $response[] = ['status' => 'error', 'bedNumber' => $bed['bedNumber'], 'message' => mysqli_error($conn)];
                }
            }
        } else {
            $response[] = [
                'status' => 'error',
                'room' => $room,
                'message' => "Cannot insert beds for Room $room. Limit of $maxBedsAllowed would be exceeded."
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
