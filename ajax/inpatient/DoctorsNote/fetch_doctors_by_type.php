<?php
require_once("../../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$doctor_type = $_POST['doctor_type'] ?? '';
$patientId   = $_POST['patientId'] ?? '';
$org_id      = $_POST['org_id'] ?? $SessionOrgId;
$response    = [];

if (!empty($doctor_type) && !empty($patientId)) {
    $doctorInCharge = null;
    $doctorMap = [];

    if ($doctor_type === 'General Doctor') {
        // Step 1: Get doctor_in_charge from inp_patient_registration
        $stmt1 = $conn->prepare("
            SELECT doctor_in_charge
            FROM inp_patient_registration
            WHERE patient_id = ? AND admission_status = 'Admitted' AND org_id = ?
        ");
        $stmt1->bind_param("si", $patientId, $org_id);
        $stmt1->execute();
        $result1 = $stmt1->get_result();
        if ($row1 = $result1->fetch_assoc()) {
            $doctorInCharge = $row1['doctor_in_charge'];
        }
        $stmt1->close();

        // Step 2: Get all doctors from doctor_allocation for this patient
        $stmt2 = $conn->prepare("
            SELECT DISTINCT d.doc_id, d.doctor_name
            FROM inp_doctor_allocation a
            JOIN doctors d ON a.doctor_name = d.doc_id
            WHERE a.patient_id = ? AND a.status1 = '1' AND a.org_id = ?
        ");
        $stmt2->bind_param("si", $patientId, $org_id);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        while ($row = $result2->fetch_assoc()) {
            $doctorMap[$row['doc_id']] = [
                'id' => $row['doc_id'],
                'name' => $row['doctor_name'],
                'is_incharge' => ($row['doc_id'] == $doctorInCharge)
            ];
        }
        $stmt2->close();

        // Step 3: If doctor_in_charge is not already in allocation, add it separately
        if (!empty($doctorInCharge) && !isset($doctorMap[$doctorInCharge])) {
            $stmt3 = $conn->prepare("
                SELECT doc_id, doctor_name
                FROM doctors
                WHERE doc_id = ? AND status = '1' AND org_id = ?
            ");
            $stmt3->bind_param("si", $doctorInCharge, $org_id);
            $stmt3->execute();
            $result3 = $stmt3->get_result();
            if ($row = $result3->fetch_assoc()) {
                $doctorMap[$row['doc_id']] = [
                    'id' => $row['doc_id'],
                    'name' => $row['doctor_name'],
                    'is_incharge' => true
                ];
            }
            $stmt3->close();
        }

        // Final Response from combined list
        $response = array_values($doctorMap);
    } else {
        // Specialist doctors via visit logs
        $stmt = $conn->prepare("
            SELECT DISTINCT d.doc_id, d.doctor_name
            FROM inp_doctor_visit_logs v
            JOIN doctors d ON v.doctor_name = d.doc_id
            WHERE v.patient_id = ? AND d.status = '1' AND d.org_id = ?
        ");
        $stmt->bind_param("si", $patientId, $org_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $response[] = [
                'id' => $row['doc_id'],
                'name' => $row['doctor_name'],
                'is_incharge' => false
            ];
        }
        $stmt->close();
    }
}

header('Content-Type: application/json');
echo json_encode($response);
