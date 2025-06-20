<?php
require_once("../../config/functions.php");

header('Content-Type: application/json');

$SessionUserId  = $_SESSION["security_id"];
$SessionRoleId  = $_SESSION["role_id"];
$SessionOrgId   = $_SESSION["org_id"];
$test_id        = $_POST['test_id'] ?? '';

if (!empty($test_id)) {
    $stmt = mysqli_prepare($conn, "SELECT normal_range FROM tests WHERE test_id = ? AND status = '1' AND org_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $test_id, $SessionOrgId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode(['normal_range' => $row['normal_range']]);
    } else {
        echo json_encode(['error' => 'Test not found']);
    }
} else {
    echo json_encode(['error' => 'Invalid test_id']);
}
?>
