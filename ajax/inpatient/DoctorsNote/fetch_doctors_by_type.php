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

    // Sanitize inputs
    $doctor_type = mysqli_real_escape_string($conn, $doctor_type);
    $patientId   = mysqli_real_escape_string($conn, $patientId);
    $org_id      = mysqli_real_escape_string($conn, $org_id);

    if ($doctor_type === 'General Doctor') {
        // Step 1: Get doctor_in_charge
        $query1 = "
            SELECT doctor_in_charge
            FROM inp_patient_registration
            WHERE patient_id = '$patientId' AND admission_status = 'Admitted' AND org_id = '$org_id'
        ";
        $result1 = mysqli_query($conn, $query1);
        if ($row1 = mysqli_fetch_assoc($result1)) {
            $doctorInCharge = $row1['doctor_in_charge'];
        }

        // Step 2: Get all doctors from doctor_allocation
        $query2 = "
            SELECT DISTINCT d.doc_id, d.doctor_name
            FROM inp_doctor_allocation a
            JOIN doctors d ON a.doctor_name = d.doc_id
            WHERE a.patient_id = '$patientId' AND a.status1 = '1' AND a.org_id = '$org_id'
        ";
        $result2 = mysqli_query($conn, $query2);
        while ($row = mysqli_fetch_assoc($result2)) {
            $doctorMap[$row['doc_id']] = [
                'id' => $row['doc_id'],
                'name' => $row['doctor_name'],
                'is_incharge' => ($row['doc_id'] == $doctorInCharge)
            ];
        }

        // Step 3: If doctor_in_charge not in allocation, add manually
        if (!empty($doctorInCharge) && !isset($doctorMap[$doctorInCharge])) {
            $query3 = "
                SELECT doc_id, doctor_name
                FROM doctors
                WHERE doc_id = '$doctorInCharge' AND status = '1' AND org_id = '$org_id'
            ";
            $result3 = mysqli_query($conn, $query3);
            if ($row = mysqli_fetch_assoc($result3)) {
                $doctorMap[$row['doc_id']] = [
                    'id' => $row['doc_id'],
                    'name' => $row['doctor_name'],
                    'is_incharge' => true
                ];
            }
        }

        $response = array_values($doctorMap);
    } else {
        // For Specialist Doctors
        $query = "
            SELECT DISTINCT d.doc_id, d.doctor_name
            FROM inp_doctor_visit_logs v
            JOIN doctors d ON v.doctor_name = d.doc_id
            WHERE v.patient_id = '$patientId' AND d.status = '1' AND d.org_id = '$org_id'
        ";
        $result = mysqli_query($conn, $query);
        while ($row = mysqli_fetch_assoc($result)) {
            $response[] = [
                'id' => $row['doc_id'],
                'name' => $row['doctor_name'],
                'is_incharge' => false
            ];
        }
    }
}

header('Content-Type: application/json');
echo json_encode($response);
