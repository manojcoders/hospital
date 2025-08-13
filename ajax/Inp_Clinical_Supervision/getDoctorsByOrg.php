<?php
// File: ajax/Inp_Clinical_Supervision/getDoctorsByOrg.php
require_once("../../config/functions.php"); // ensures session started and $conn is available

$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id']   ?? '';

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
    $orgIdEscaped = escape($orgId); // safe escaping

    $sql = "
      SELECT doc_id AS id,
             doctor_name AS name
      FROM doctors
      WHERE org_id = '$orgIdEscaped'
        AND status = '1' AND doctor_type = 'in'
      ORDER BY doctor_name ASC
    ";

    $res = mysqli_query($conn, $sql);
    if (!$res) {
        throw new Exception("Query error: " . mysqli_error($conn));
    }

    $out = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $out[] = [
            'id'   => $row['id'],
            'name' => $row['name']
        ];
    }
    echo json_encode($out);

} catch (Exception $e) {
    // Optional: error_log($e->getMessage());
    echo json_encode([]);
}
