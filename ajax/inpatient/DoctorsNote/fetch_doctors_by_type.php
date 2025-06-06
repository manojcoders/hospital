<?php
require_once("../../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

    $doctor_type = $_POST['doctor_type'] ?? '';
    $patientId = $_POST['patientId'] ?? '';
    $response = [];

    if ($doctor_type === '1') {
        $stmt = $conn->prepare("SELECT doctor_name FROM inp_doctor_allocation WHERE patient_id = ?");
        $stmt->bind_param("s", $patientId);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $response[] = [
                // 'id' => $row['doctor_id'],
                'name' => $row['doctor_name']
            ];
        }
    } else {
        $stmt = $conn->prepare("SELECT doctor_name FROM inp_doctor_visit_logs WHERE patient_id = ?");
        $stmt->bind_param("s", $patientId);

        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $response[] = [
                // 'id' => $row['doctor_id'],
                'name' => $row['doctor_name']
            ];
        }
    }

    $stmt->close();


echo json_encode($response);
?>
