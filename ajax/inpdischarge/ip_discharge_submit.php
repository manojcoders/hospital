<?php
ob_start();
header('Content-Type: application/json');
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'error.log');
error_reporting(E_ALL);
session_start();
require_once("../../config/functions.php");

$response = array('status' => 'error', 'message' => 'Unknown error occurred');

try {
    if (!$conn) throw new Exception('Database connection failed');
    if ($_SERVER['REQUEST_METHOD'] != 'POST') throw new Exception('Invalid request method');

    $conn->begin_transaction(); // START TRANSACTION

    $sessionUserId = $_SESSION['security_id'] ?? '';
    $sessionOrgId  = $_SESSION['org_id'] ?? '';
    $created_by = $updated_by = $sessionUserId;

    if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['discharge_id'])) {
        $discharge_id = mysqli_real_escape_string($conn, $_POST['discharge_id']);
        $query = "UPDATE inp_discharge SET status1 = '0' WHERE discharge_id = '$discharge_id'";

        if (!mysqli_query($conn, $query)) {
            throw new Exception("Delete failed: " . mysqli_error($conn));
        }

        $conn->commit(); // SUCCESS
        echo json_encode(['status' => 'success', 'message' => 'Discharge record deleted successfully']);
        exit;
    }

    // Validation
    if (
        empty($_POST['organizations']) || empty($_POST['application_id']) ||
        empty($_POST['appoint_unicode']) || empty($_POST['doctor_name'])
    ) {
        throw new Exception('Organization, Application ID, Patient ID, and Approved By are required');
    }

    // Sanitize inputs
    $discharge_id = $_POST['id'] ?? null;
    $org_id = mysqli_real_escape_string($conn, $_POST['organizations']);
    $patient_id = mysqli_real_escape_string($conn, $_POST['appoint_unicode']);
    $application_id = mysqli_real_escape_string($conn, $_POST['application_id']);
    $discharge_date = $_POST['discharge_date'] ?? '';
    $final_diagnosis = $_POST['final_diagnosis'] ?? '';
    $treatment_summary = $_POST['treatment_summary'] ?? '';
    $medications_on_discharge = $_POST['medications_on_discharge'] ?? '';
    $follow_up_date = $_POST['follow_up_date'] ?? '';
    $scheme_processed_date = $_POST['scheme_processed_date'] ?? '';
    $scheme_bill_status = $_POST['scheme_bill_status'] ?? '';
    $department_id = $_POST['department_name'];
    $discharged_by = $_POST['doctor_name'];
    $refered_hospital = $_POST['refered_hospital_name'] ?? '';
    $scheme_approval = ($_POST['insurance_team_approval'] ?? '') === 'true' ? 'Approved' : 'No Scheme';
    $doctor_approval = ($_POST['doctor_approval'] ?? '') === 'true' ? 'Approved' : 'Pending';
    $follow_up_instructions = $_POST['follow_up_instructions'] ?? '';
    $remarks = escape($_POST['remarks'] ?? '');
    $status = '1';

    if (
        ($_POST['refer_to_another_hospital'] ?? '') === 'true' &&
        empty($refered_hospital)
    ) {
        throw new Exception('Referred hospital name is required when referring to another hospital');
    }

    // Format dates
    $discharge_date = $discharge_date ? date('Y-m-d H:i:s', strtotime($discharge_date)) : null;
    $follow_up_date = $follow_up_date ? date('Y-m-d', strtotime($follow_up_date)) : null;
    $scheme_processed_date = $scheme_processed_date ? date('Y-m-d', strtotime($scheme_processed_date)) : null;

    if (!$discharge_id) {
        $check_query = "SELECT discharge_id FROM inp_discharge 
                        WHERE patient_id = '$patient_id' 
                        AND application_id = '$application_id' 
                        AND status1 = '1' LIMIT 1";
        $check_result = mysqli_query($conn, $check_query);
        if ($check_result && mysqli_num_rows($check_result) > 0) {
            throw new Exception("This patient is already discharged. Cannot submit again.");
        }

        // INSERT logic
        $insert_query = "INSERT INTO inp_discharge (
            org_id, patient_id, application_id, discharge_date, final_diagnosis, 
            treatment_summary, medications_on_discharge, follow_up_date,
            scheme_processed_date, scheme_bill_status, department_id, discharged_by, 
            refered_hospital, scheme_approval, doctor_approval, 
            follow_up_instructions, remarks, status1, created_by, updated_by
        ) VALUES (
            '$org_id', '$patient_id', '$application_id',
            " . ($discharge_date ? "'$discharge_date'" : "NULL") . ",
            " . (!empty($final_diagnosis) ? "'$final_diagnosis'" : "NULL") . ",
            " . (!empty($treatment_summary) ? "'$treatment_summary'" : "NULL") . ",
            " . (!empty($medications_on_discharge) ? "'$medications_on_discharge'" : "NULL") . ",
            " . ($follow_up_date ? "'$follow_up_date'" : "NULL") . ",
            " . ($scheme_processed_date ? "'$scheme_processed_date'" : "NULL") . ",
            '$scheme_bill_status', '$department_id', '$discharged_by',
            " . (!empty($refered_hospital) ? "'$refered_hospital'" : "NULL") . ",
            '$scheme_approval', '$doctor_approval',
            " . (!empty($follow_up_instructions) ? "'$follow_up_instructions'" : "NULL") . ",
            " . (!empty($remarks) ? "'$remarks'" : "NULL") . ",
            '$status', '$created_by', '$updated_by'
        )";

        if (!mysqli_query($conn, $insert_query)) {
            throw new Exception('Insert failed: ' . mysqli_error($conn));
        }

        $discharge_id = mysqli_insert_id($conn);
        $action = "saved";
    } else {
        // UPDATE logic
        $update_query = "UPDATE inp_discharge SET
            org_id = '$org_id', patient_id = '$patient_id', application_id = '$application_id',
            discharge_date = " . ($discharge_date ? "'$discharge_date'" : "NULL") . ",
            final_diagnosis = " . (!empty($final_diagnosis) ? "'$final_diagnosis'" : "NULL") . ",
            treatment_summary = " . (!empty($treatment_summary) ? "'$treatment_summary'" : "NULL") . ",
            medications_on_discharge = " . (!empty($medications_on_discharge) ? "'$medications_on_discharge'" : "NULL") . ",
            follow_up_date = " . ($follow_up_date ? "'$follow_up_date'" : "NULL") . ",
            scheme_processed_date = " . ($scheme_processed_date ? "'$scheme_processed_date'" : "NULL") . ",
            scheme_bill_status = '$scheme_bill_status', department_id = '$department_id',
            discharged_by = '$discharged_by',
            refered_hospital = " . (!empty($refered_hospital) ? "'$refered_hospital'" : "NULL") . ",
            scheme_approval = '$scheme_approval', doctor_approval = '$doctor_approval',
            follow_up_instructions = " . (!empty($follow_up_instructions) ? "'$follow_up_instructions'" : "NULL") . ",
            remarks = " . (!empty($remarks) ? "'$remarks'" : "NULL") . ",
            status1 = '$status', updated_by = '$updated_by'
            WHERE discharge_id = '$discharge_id'";

        if (!mysqli_query($conn, $update_query)) {
            throw new Exception("Update failed: " . mysqli_error($conn));
        }

        $action = "updated";
    }

    // Update bed status
    $bed_message = '';
    $allocation_query = "SELECT bed_id FROM inp_room_allocation 
                         WHERE patient_id = '$patient_id' AND application_id = '$application_id' 
                         AND status1 = '1' LIMIT 1";
    $allocation_result = mysqli_query($conn, $allocation_query);

    if ($allocation_result && mysqli_num_rows($allocation_result) > 0) {
        $bed_id = mysqli_fetch_assoc($allocation_result)['bed_id'];

        $update_bed_query = "UPDATE inp_beds SET occupancy_status = '0' WHERE bed_id = '$bed_id'";
        if (!mysqli_query($conn, $update_bed_query)) {
            throw new Exception("Failed to update bed status: " . mysqli_error($conn));
        }

        $update_alloc_query = "UPDATE inp_room_allocation SET allocation_status = '2'
                               WHERE bed_id = '$bed_id' AND patient_id = '$patient_id' AND application_id = '$application_id'";
        mysqli_query($conn, $update_alloc_query); // Soft failure acceptable
        $bed_message = ' Bed has been emptied.';
    }

    // Update patient record as discharged
    $update_patient = "UPDATE inp_patient_registration SET admission_status = 'Discharged'
                       WHERE patient_id = '$patient_id' AND application_id = '$application_id' AND org_id = '$sessionOrgId'";
    if (!mysqli_query($conn, $update_patient)) {
        throw new Exception("Failed to update patient status: " . mysqli_error($conn));
    }

    $conn->commit(); // ✅ COMMIT
    $response = [
        'status' => 'success',
        'message' => "Discharge record $action successfully.$bed_message",
        'discharge_id' => $discharge_id
    ];

} catch (Exception $e) {
    $conn->rollback(); // ❌ ROLLBACK
    error_log("Discharge Error: " . $e->getMessage());
    $response = ['status' => 'error', 'message' => $e->getMessage()];
}

ob_end_clean();
echo json_encode($response);
exit;
?>
