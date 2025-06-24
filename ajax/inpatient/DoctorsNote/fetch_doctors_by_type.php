<?php
require_once("../../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$doctor_type = $_POST['doctor_type'] ?? '';
$patientId   = $_POST['patientId'] ?? '';
$org_id   = $_POST['org_id'] ??$SessionOrgId;
$response    = [];

if (!empty($doctor_type) && !empty($patientId)) {
    if ($doctor_type === 'General Doctor') {
    // doctor_name in inp_doctor_allocation holds doc_id
        $stmt = $conn->prepare("
            SELECT DISTINCT d.doc_id, d.doctor_name
            FROM inp_doctor_allocation a
            JOIN doctors d ON a.doctor_name = d.doc_id
            WHERE a.patient_id = ? AND d.status = '1' AND d.org_id = ?
        ");
    } else {
        // doctor_name in visit_logs holds doc_id
        $stmt = $conn->prepare("
            SELECT DISTINCT d.doc_id, d.doctor_name
            FROM inp_doctor_visit_logs v
            JOIN doctors d ON v.doctor_name = d.doc_id
            WHERE v.patient_id = ? AND d.status = '1' AND d.org_id = ?
        ");
    }


    $stmt->bind_param("si", $patientId, $org_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $response[] = [
            'id'   => $row['doc_id'],
            'name' => $row['doctor_name']
        ];
    }

    $stmt->close();
}

header('Content-Type: application/json');
echo json_encode($response);