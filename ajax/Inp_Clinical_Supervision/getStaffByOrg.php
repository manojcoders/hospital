<?php
// File: ajax/Inp_Clinical_Supervision/getStaffByOrg.php
require_once("../../config/functions.php"); // ensures session started and $conn is available

// Session info
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id']   ?? '';

// Determine orgId
if (isset($_GET['org_id']) && $SessionRoleId === '1') {
    $orgId = intval($_GET['org_id']);
} else {
    $orgId = intval($SessionOrgId);
}

header('Content-Type: application/json');

if ($orgId <= 0) {
    echo json_encode([]);
    exit;
}

try {
    // Directly interpolate the escaped $orgId
    $sql = "
      SELECT staff_id AS id,
             fullname AS name
      FROM inp_staff_details
      WHERE org_id = '$orgId'
        AND status = '1'
      ORDER BY fullname ASC
    ";

    $res = mysqli_query($conn, $sql);
    $out = [];

    while ($row = mysqli_fetch_assoc($res)) {
        $out[] = [
            'id'   => $row['id'],
            'name' => $row['name']
        ];
    }

    echo json_encode($out);
} catch (Exception $e) {
    echo json_encode([]);
}
