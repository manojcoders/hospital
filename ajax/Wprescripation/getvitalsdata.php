<?php
require_once "../../config/functions.php";

header('Content-Type: application/json');

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$results = [];

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['appointment_id'])) {  // Change GET to POST
    $appointment_id = mysqli_real_escape_string($conn, $_POST['appointment_id']);

    // Debugging: Log the query
    $query = "SELECT * FROM vitals WHERE appointment_id='$appointment_id' AND org_id='$SessionOrgId' AND status='1' ORDER BY vital_id ASC";
    error_log("Executing Query: " . $query);  // Logs query execution

    $sql = mysqli_query($conn, $query);

    if (!$sql) {
        die(json_encode(["error" => mysqli_error($conn)])); // Capture SQL error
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

