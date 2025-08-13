<?php
require_once("../../config/functions.php"); 

header('Content-Type: application/json');

$response = [];

if (isset($_POST['org_id']) && !empty($_POST['org_id'])) {
    $org_id = $_POST['org_id']; 

    $query = mysqli_query($conn, 
        "SELECT facility_id, facility_name, facility_cost 
         FROM inp_facilities 
         WHERE org_id = '$org_id' AND status = '1' 
         ORDER BY facility_name ASC"
    ) or die(json_encode(['error' => mysqli_error($conn)]));

    while ($row = mysqli_fetch_assoc($query)) {
        $response[] = [
            'id'   => $row['facility_id'],
            'name' => $row['facility_name'],
            'cost' => $row['facility_cost']
        ];
    }
}

echo json_encode($response);
?>
