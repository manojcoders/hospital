<?php
require_once "../../config/functions.php";

header('Content-Type: application/json');

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$results = [];

if (isset($_POST['appointment_id'])) {  
    $appointment_id = mysqli_real_escape_string($conn, $_POST['appointment_id']);

    $query = "SELECT * FROM appointment_online WHERE appoint_register_id='$appointment_id' AND org_id='$SessionOrgId' ORDER BY appoint_id ASC";
    error_log("Executing Query: " . $query); 

    $sql = mysqli_query($conn, $query);

    if (!$sql) {
        die(json_encode(["error" => mysqli_error($conn)])); 
    }

    while ($row = mysqli_fetch_object($sql)) {
        $results[] = $row;
    }
} else {
    error_log("appointment_id is missing");
    echo json_encode(["error" => "No appointment_id provided"]);
}

echo json_encode($results);
?>

