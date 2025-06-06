<?php
require_once("../../config/functions.php");

header('Content-Type: application/json');

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['error' => 'Invalid JSON data']);
    exit;
}

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId = $_SESSION['org_id'] ?? '';

if (!$SessionUserId) {
    echo json_encode(['error' => 'Unauthorized access']);
    exit;
}

$medicine = $data['medicine'] ?? [];
$patientId = $data['patient_id'] ?? '';

$application_id = $data['appoint_register_id'] ?? '';
$prescription_date = $data['prescription_date'] ?? date('Y-m-d');
$prescription_id = $data['prescription_id'] ?? '';
$isUpdate = $data['isUpdate'] ?? false;
$created_at = date('Y-m-d H:i:s');
$updated_at = date('Y-m-d H:i:s');
$id = $data['id'];
$org_id = ($SessionUserId == "1" && isset($data['organizations'])) ? $data['organizations'] : $SessionOrgId;

if (empty($medicine)) {
    echo json_encode(['error' => 'No medicine data provided']);
    exit;
}

if (empty($patientId) || empty($application_id)) {
    echo json_encode(['error' => 'Patient ID and Application ID are required']);
    exit;
}

try {
    $conn->autocommit(FALSE); // Start transaction

    // Insert into inp_prescription if new
    if (empty($id)) {
        $insertPrescription = "INSERT INTO inp_prescription (
            patient_id, 
            application_id, 
            prescribed_by, 
            prescribed_on, 
            org_id, 
            created_by, 
            modified_by, 
            created_at, 
            updated_at, 
            status1
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, '1')";

        $stmt = $conn->prepare($insertPrescription);
        $stmt->bind_param("ssssissss", 
            $patientId,
            $application_id,
            $SessionUserId,
            $prescription_date,
            $org_id,
            $SessionUserId,
            $SessionUserId,
            $created_at,
            $updated_at
        );

        if (!$stmt->execute()) {
            throw new Exception("Failed to insert prescription: " . $stmt->error);
        }

        $prescription_id = $conn->insert_id;
        $stmt->close();
    }

    // Loop through medicines
    foreach ($medicine as $item) {
        $id = trim($item['id'] ?? '');
        $medicine_name = trim($item['drugName'] ?? '');
        $dosage = trim($item['dosageId'] ?? '');
        $unit = trim($item['unitText'] ?? '');
        $intake_period = trim($item['whenId'] ?? '');
        $time = trim($item['timeId'] ?? '');
        $duration_value = trim($item['duration_value'] ?? '');
        $duration_unit = trim($item['duration'] ?? '');
        $duration_combined = trim($duration_value . ' ' . $duration_unit);
        $route = trim($item['routeText'] ?? '');
        $medicine_status = trim($item['medicineStatus'] ?? 'CONTINUE');
        $instructions = trim($item['notes'] ?? '');
        $status1 = 1;

        if (!empty($id)) {
            $updateList = "UPDATE inp_prescription_list SET 
                medicine_name = ?, dosage = ?, unit = ?, intake_period = ?, time = ?, 
                duration_days = ?, route = ?, medicine_status = ?, instructions = ?, 
                modified_by = ?, updated_at = ? 
                WHERE id = ? AND prescription_id = ? AND org_id = ?";

            $stmt = $conn->prepare($updateList);
            $stmt->bind_param("sssssssssssiii", 
                $medicine_name,
                $dosage,
                $unit,
                $intake_period,
                $time,
                $duration_combined,
                $route,
                $medicine_status,
                $instructions,
                $SessionUserId,
                $updated_at,
                $id,
                $prescription_id,
                $org_id
            );
        } else {
            // Insert new item
            $insertList = "INSERT INTO inp_prescription_list (
                prescription_id, patient_id, application_id, medicine_name, dosage, unit,
                intake_period, time, duration_days, route, medicine_status, instructions,
                org_id, created_by, modified_by, created_at, updated_at, status1
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($insertList);
            $stmt->bind_param("isssssssssssissssi",
                $prescription_id,
                $patientId,
                $application_id,
                $medicine_name,
                $dosage,
                $unit,
                $intake_period,
                $time,
                $duration_combined,
                $route,
                $medicine_status,
                $instructions,
                $org_id,
                $SessionUserId,
                $SessionUserId,
                $created_at,
                $updated_at,
                $status1
            );
        }

        if (!$stmt->execute()) {
            throw new Exception("Failed to insert/update prescription item: " . $stmt->error);
        }

        $stmt->close();
    }

    $conn->commit();

    echo json_encode([
        'success' => true, 
        'message' => $isUpdate ? 'Prescription updated successfully' : 'Prescription saved successfully',
        'prescription_id' => $prescription_id
    ]);

} catch (Exception $e) {
    $conn->rollback();
    error_log("Prescription Error: " . $e->getMessage());
    echo json_encode([
        'error' => $e->getMessage(),
        'debug' => [
            'patientId' => $patientId,
            'application_id' => $application_id,
            'prescription_id' => $prescription_id,
            'isUpdate' => $isUpdate
        ]
    ]);
} finally {
    $conn->autocommit(TRUE);
}
?>
