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
    if (!$conn) {
        throw new Exception('Database connection failed');
    }

    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        throw new Exception('Invalid request method');
    }

    $sessionUserId = isset($_SESSION['security_id']) ? $_SESSION['security_id'] : '';
    $sessionOrgId = isset($_SESSION['org_id']) ? $_SESSION['org_id'] : '';
    $created_by = $updated_by = $sessionUserId;

    // Delete section
    if (isset($_POST['action']) && $_POST['action'] == 'delete' && isset($_POST['discharge_id'])) {
        error_log("Delete request received for discharge_id: " . $_POST['discharge_id']);
        
        $discharge_id = mysqli_real_escape_string($conn, $_POST['discharge_id']);
        $query = "UPDATE inp_discharge SET status1 = '0' WHERE discharge_id = '$discharge_id'";
        
        error_log("Executing query: " . $query);
        
        if (mysqli_query($conn, $query)) {
            error_log("Delete successful for discharge_id: " . $discharge_id);
            $response = array(
                'status' => 'success', 
                'message' => 'Discharge record deleted successfully'
            );
        } else {
            $error = 'Delete failed: ' . mysqli_error($conn);
            error_log($error);
            throw new Exception($error);
        }
    } else {
        // Validation
        if (!isset($_POST['organizations']) || !isset($_POST['application_id']) || 
            !isset($_POST['appoint_unicode']) || !isset($_POST['doctor_name']) ||
            empty($_POST['organizations']) || empty($_POST['application_id']) || 
            empty($_POST['appoint_unicode']) || empty($_POST['doctor_name'])) {
            throw new Exception('Organization, Application ID, Patient ID, and Approved By are required');
        }

        // Sanitize inputs
        $discharge_id = isset($_POST['id']) ? mysqli_real_escape_string($conn, $_POST['id']) : null;
        $org_id = mysqli_real_escape_string($conn, $_POST['organizations']);
        $patient_id = mysqli_real_escape_string($conn, $_POST['appoint_unicode']);
        $application_id = mysqli_real_escape_string($conn, $_POST['application_id']);
        $discharge_date = isset($_POST['discharge_date']) ? mysqli_real_escape_string($conn, $_POST['discharge_date']) : '';
        $final_diagnosis = isset($_POST['final_diagnosis']) ? mysqli_real_escape_string($conn, $_POST['final_diagnosis']) : '';
        $treatment_summary = isset($_POST['treatment_summary']) ? mysqli_real_escape_string($conn, $_POST['treatment_summary']) : '';
        $medications_on_discharge = isset($_POST['medications_on_discharge']) ? mysqli_real_escape_string($conn, $_POST['medications_on_discharge']) : '';
        $follow_up_date = isset($_POST['follow_up_date']) ? mysqli_real_escape_string($conn, $_POST['follow_up_date']) : '';
        $scheme_processed_date = isset($_POST['scheme_processed_date']) ? mysqli_real_escape_string($conn, $_POST['scheme_processed_date']) : '';
        $scheme_bill_status = isset($_POST['scheme_bill_status']) ? mysqli_real_escape_string($conn, $_POST['scheme_bill_status']) : '';
        $department_id = mysqli_real_escape_string($conn, $_POST['department_name']);
        $discharged_by = mysqli_real_escape_string($conn, $_POST['doctor_name']);
        $refered_hospital = isset($_POST['refered_hospital_name']) ? mysqli_real_escape_string($conn, $_POST['refered_hospital_name']) : '';
        $scheme_approval = isset($_POST['insurance_team_approval']) && $_POST['insurance_team_approval'] == 'true' ? 'Approved' : 'No Scheme';
        $doctor_approval = isset($_POST['doctor_approval']) && $_POST['doctor_approval'] == 'true' ? 'Approved' : 'Pending';
        $follow_up_instructions = isset($_POST['follow_up_instructions']) ? mysqli_real_escape_string($conn, $_POST['follow_up_instructions']) : '';
        $remarks = isset($_POST['remarks']) ? mysqli_real_escape_string($conn, $_POST['remarks']) : '';
        $status = '1';

        // Additional validation
        if (isset($_POST['refer_to_another_hospital']) && $_POST['refer_to_another_hospital'] === 'true' && empty($refered_hospital)) {
            throw new Exception('Referred hospital name is required when referring to another hospital');
        }

        // Format dates
        $discharge_date = !empty($discharge_date) ? date('Y-m-d H:i:s', strtotime($discharge_date)) : null;
        $follow_up_date = !empty($follow_up_date) ? date('Y-m-d', strtotime($follow_up_date)) : null;
        $scheme_processed_date = !empty($scheme_processed_date) ? date('Y-m-d', strtotime($scheme_processed_date)) : null;

        // Prevent duplicate discharge
        if (!$discharge_id) {
            $check_query = "SELECT discharge_id FROM inp_discharge 
                            WHERE patient_id = '$patient_id' 
                            AND application_id = '$application_id' 
                            AND status1 = '1' 
                            LIMIT 1";
            $check_result = mysqli_query($conn, $check_query);
            if ($check_result && mysqli_num_rows($check_result) > 0) {
                throw new Exception("This patient is already discharged. Cannot submit again.");
            }
        }

        if ($discharge_id) {
            // Update existing record
            $query = "UPDATE inp_discharge SET
                org_id = '$org_id',
                patient_id = '$patient_id',
                application_id = '$application_id',
                discharge_date = " . ($discharge_date ? "'$discharge_date'" : 'NULL') . ",
                final_diagnosis = " . (!empty($final_diagnosis) ? "'$final_diagnosis'" : 'NULL') . ",
                treatment_summary = " . (!empty($treatment_summary) ? "'$treatment_summary'" : 'NULL') . ",
                medications_on_discharge = " . (!empty($medications_on_discharge) ? "'$medications_on_discharge'" : 'NULL') . ",
                follow_up_date = " . ($follow_up_date ? "'$follow_up_date'" : 'NULL') . ",
                scheme_processed_date = " . ($scheme_processed_date ? "'$scheme_processed_date'" : 'NULL') . ",
                scheme_bill_status = '$scheme_bill_status',
                department_id = '$department_id',
                discharged_by = '$discharged_by',
                refered_hospital = " . (!empty($refered_hospital) ? "'$refered_hospital'" : 'NULL') . ",
                scheme_approval = '$scheme_approval',
                doctor_approval = '$doctor_approval',
                follow_up_instructions = " . (!empty($follow_up_instructions) ? "'$follow_up_instructions'" : 'NULL') . ",
                remarks = " . (!empty($remarks) ? "'$remarks'" : 'NULL') . ",
                status1 = '$status',
                updated_by = '$updated_by'
                WHERE discharge_id = '$discharge_id'";

                 $query = "UPDATE inp_patient_registration SET
            admission_status = 'Discharged' 
          WHERE patient_id = '$patient_id' 
            AND appointment_id = '$application_id' 
            AND org_id = '$sessionOrgId'";
            if (mysqli_query($conn, $query)) {
                
            $response = array(
                'status' => 'success', 
                'message' => "Discharge record $action successfully.$bed_update_message",
                'discharge_id' => $new_discharge_id
            );}else{
            error_log("Executing query: " . $e->getMessage());
                
            }   
        } else {
            // Insert new record

            $query = "INSERT INTO inp_discharge (
                org_id, patient_id, application_id, discharge_date, final_diagnosis, 
                treatment_summary, medications_on_discharge, follow_up_date,
                scheme_processed_date, scheme_bill_status, department_id, discharged_by, 
                refered_hospital, scheme_approval, doctor_approval, follow_up_instructions, remarks, status1,
                created_by, updated_by
            ) VALUES (
                '$org_id', '$patient_id', '$application_id', 
                " . ($discharge_date ? "'$discharge_date'" : 'NULL') . ", 
                " . (!empty($final_diagnosis) ? "'$final_diagnosis'" : 'NULL') . ", 
                " . (!empty($treatment_summary) ? "'$treatment_summary'" : 'NULL') . ", 
                " . (!empty($medications_on_discharge) ? "'$medications_on_discharge'" : 'NULL') . ", 
                " . ($follow_up_date ? "'$follow_up_date'" : 'NULL') . ",
                " . ($scheme_processed_date ? "'$scheme_processed_date'" : 'NULL') . ",
                '$scheme_bill_status',
                '$department_id',
                '$discharged_by', 
                " . (!empty($refered_hospital) ? "'$refered_hospital'" : 'NULL') . ", 
                '$scheme_approval', '$doctor_approval', 
                " . (!empty($follow_up_instructions) ? "'$follow_up_instructions'" : 'NULL') . ", 
                " . (!empty($remarks) ? "'$remarks'" : 'NULL') . ", 
                '$status',
                '$created_by', '$updated_by'
            )";
        }

        error_log("Executing query: " . $query);
        
        if (mysqli_query($conn, $query)) {
            $action = $discharge_id ? 'updated' : 'saved';
            $new_discharge_id = $discharge_id ?: mysqli_insert_id($conn);
            
            // Check room allocation to find the bed ID
            $bed_update_message = '';
            $allocation_query = "SELECT bed_id FROM inp_room_allocation 
                               WHERE patient_id = '$patient_id' 
                               AND application_id = '$application_id' 
                               AND status1 = '1' 
                               LIMIT 1";
            $allocation_result = mysqli_query($conn, $allocation_query);
            
            if ($allocation_result && mysqli_num_rows($allocation_result) > 0) {
                $allocation_row = mysqli_fetch_assoc($allocation_result);
                $bed_id = $allocation_row['bed_id'];
                
                // Update the bed status in inp_beds table
                $update_bed_query = "UPDATE inp_beds SET occupancy_status = '0' WHERE bed_id = '$bed_id'";
                if (mysqli_query($conn, $update_bed_query)) {
                    // Also update the room allocation status to 0 (inactive)
                    $update_allocation_query = "UPDATE inp_room_allocation SET allocation_status = '2' 
                                              WHERE patient_id = '$patient_id' 
                                              AND application_id = '$application_id' 
                                              AND bed_id = '$bed_id'";
                    mysqli_query($conn, $update_allocation_query);
                    
                    $bed_update_message = ' Bed has been emptied';
                } else {
                    error_log("Failed to update bed occupancy: " . mysqli_error($conn));
                    $bed_update_message = ' (Note: Failed to update bed occupancy status)';
                }
            } else {
                $bed_update_message = ' (Note: No active room allocation found for this patient)';
            }
             $query = "UPDATE inp_patient_registration SET
            admission_status = 'Discharged' 
          WHERE patient_id = '$patient_id' 
            AND appointment_id = '$application_id' 
            AND org_id = '$sessionOrgId'";
            if (mysqli_query($conn, $query)) {
                
            $response = array(
                'status' => 'success', 
                'message' => "Discharge record $action successfully.$bed_update_message",
                'discharge_id' => $new_discharge_id
            );}else{
            error_log("Executing query: " . $e->getMessage());
                
            }   
            
        } else {
            throw new Exception('Database error: ' . mysqli_error($conn));
        }
    }

} catch (Exception $e) {
    $response = array('status' => 'error', 'message' => $e->getMessage());
    error_log("Error: " . $e->getMessage());
}

ob_end_clean();
echo json_encode($response);
exit;
?>