<?php
require_once("../../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

header("Content-Type: application/json");

try {
    $orgId = $_POST['organizations'] ?? null;
    $patientId = $_POST['patientId'] ?? null;
    $applicationId = $_POST['applicationId'] ?? null;
    $dateOfNote = $_POST['date_of_note'] ?? null;
    $visitType = $_POST['doctor_type'] ?? null;
    $doctorName = $_POST['doctor_name'] ?? null;
    $patientStatus = $_POST['patient_status'] ?? null;
    $clinicalNote = escape($_POST['clinical_note']);
    
    $doctor_note_id = $_POST['doctor_note_id'] ?? null;

    if (!$orgId || !$patientId || !$applicationId || !$dateOfNote || !$doctorName) {
        echo json_encode([
            "status" => "error",
            "message" => "Missing required fields."
        ]);
        exit;
    }

    if (empty($doctor_note_id)) {
        // INSERT new note
        $query = "INSERT INTO inp_doctor_notes (org_id, patient_id, application_id, date_of_note, doctor_type, doctor_name, patient_status, clinical_note, created_by)
                  VALUES ('$orgId', '$patientId', '$applicationId', '$dateOfNote', '$visitType', '$doctorName', '$patientStatus', '$clinicalNote', '$SessionUserId')";

        if (mysqli_query($conn, $query)) {
            echo json_encode([
                "status" => "success",
                "message" => "Doctor's note saved successfully."
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Failed to save note: " . mysqli_error($conn)
            ]);
        }
    } else {
        // UPDATE existing note
        $query = "UPDATE inp_doctor_notes 
                  SET org_id='$orgId', patient_id='$patientId', application_id='$applicationId', 
                      date_of_note='$dateOfNote', doctor_type='$visitType', doctor_name='$doctorName', 
                      patient_status='$patientStatus', clinical_note='$clinicalNote', modified_by='$SessionUserId'
                  WHERE doctor_note_id='$doctor_note_id'";

        if (mysqli_query($conn, $query)) {
            echo json_encode([
                "status" => "success",
                "message" => "Doctor's note updated successfully."
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Failed to update note: " . mysqli_error($conn)
            ]);
        }
    }

    mysqli_close($conn);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Server error: " . $e->getMessage()
    ]);
}
?>
