<?php
require_once ("../../config/functions.php");

$query = "SELECT medicine_id, medicine_name, price FROM medicines WHERE status = '1' ORDER BY medicine_name";
$result = mysqli_query($conn, $query);

$medicines = [];
while ($row = mysqli_fetch_assoc($result)) {
    $medicines[] = $row;
}

header('Content-Type: application/json');
echo json_encode($medicines);
?>