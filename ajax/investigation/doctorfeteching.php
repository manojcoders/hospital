<?php
require_once("../../config/functions.php");
session_start();

$orgId = isset($_POST['orgId']) ? mysqli_real_escape_string($conn, $_POST['orgId']) : ($_SESSION['org_id'] ?? null);
$department = isset($_POST['department']) ? mysqli_real_escape_string($conn, $_POST['department']) : null;

if (!$orgId) {
    echo json_encode(["error" => "Organization ID is required"]);
    exit;
}

$doctors = [];

$query = "SELECT doc_id, doctor_name, departments FROM doctors WHERE status='1' AND org_id='$orgId'";

if ($department) {
    $query .= " AND FIND_IN_SET('$department', departments)";
}

$result = mysqli_query($conn, $query);

if (!$result) {
    die(json_encode(["error" => mysqli_error($conn)]));
}

while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = [
        'doc_id' => $row['doc_id'],
        'doctor_name' => $row['doctor_name'],
    ];
}

header('Content-Type: application/json');
echo json_encode($doctors);
exit;

