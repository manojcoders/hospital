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

if (!empty($_POST['appointment_id'])) { // Ensure appointment_id is not empty
    $appointment_id = mysqli_real_escape_string($conn, $_POST['appointment_id']);

    // Debugging: Log the query
    $query = "SELECT * FROM prescripition WHERE appoint_register_id='$appointment_id' AND org_id='$SessionOrgId' AND status='1' ORDER BY prescription_id ASC";
    error_log("Executing Query: " . $query);  // Logs query execution

    $sql = mysqli_query($conn, $query);

    if (!$sql) {
        error_log("SQL Error: " . mysqli_error($conn)); // Log error before dying
        die(json_encode(["error" => mysqli_error($conn)]));
    }

    while ($row = mysqli_fetch_object($sql)) {
        $results[] = $row;
    }

    echo json_encode($results);
} else {
    error_log("appointment_id is missing");
    echo json_encode(["error" => "No appointment_id provided"]);
}
?>
