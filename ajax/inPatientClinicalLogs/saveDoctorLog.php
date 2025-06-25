<?php
require_once("../../config/functions.php");

$msg = 0;

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];
$datetime      = date('Y-m-d H:i:s');

$patient_id     = $_POST['doc_patient_id'] ?? '';
$application_id = $_POST['application_id'] ?? '';
$bed_id         = $_POST['doc_bed_id'] ?? '';
$dept_id        =$_POST['dept_id']??'';
$doctor_name    = $_POST['doctor_name'] ?? '';
$visit_date     = $_POST['visit_datetime'] ?? '';
$notes          = escape($_POST['notes'] ?? '');
$fee            =$_POST['fee']?? '';
$app_id          =$_POST['app_id']?? '';

$org_id = isset($_POST['organizations']) && $_POST['organizations'] !== "" ? $_POST['organizations'] : $SessionOrgId;

if ($SessionUserId == "1" && empty($_POST['organizations'])) {
    echo json_encode(["status" => "ORG_MISSING"]);
    exit;
}

if ($patient_id == "" || $visit_date == "") {
    echo json_encode(["status" => 0]);
    exit;
}

$existingId = $_POST['doctor_log_id'] ?? '';

if ($existingId != "") {
    // Update inp_doctor_visit_logs
    $updateQuery = "UPDATE inp_doctor_visit_logs SET 
        patient_id = '$patient_id',
        application_id = '$application_id',
        bed_id = '$bed_id',
        dept_id = '$dept_id',
        doctor_name = '$doctor_name',
        visit_date = '$visit_date',
        notes = '$notes',
        modified_by = '$SessionUserId',
        updated_at = '$datetime',
        org_id = '$org_id'
        WHERE id = '$existingId'";

    // Update inp_charges (related to this visit)
    $updateQuery1 = "UPDATE inp_charges SET 
        total_amount = '$fee',
        updated_at = '$datetime',
        modified_by = '$SessionUserId'
        WHERE  charge_name = '$existingId'";

    // Run both queries
    $result1 = mysqli_query($conn, $updateQuery);
    $result2 = mysqli_query($conn, $updateQuery1);

    // Check if both succeeded
    if ($result1 && $result2) {
        $msg = 2; // update success
    } else {
        $msg = 0; // failure
        echo "Error: " . mysqli_error($conn); // debug
    }
}
else {
    // Insert new record
  if ($existingId == "") {
    // Insert into inp_doctor_visit_logs
    $insertQuery = "INSERT INTO inp_doctor_visit_logs (
        patient_id, application_id, bed_id, dept_id, doctor_name, visit_date, notes, org_id, created_by, created_at, status1
    ) VALUES (
        '$patient_id', '$application_id', '$bed_id', '$dept_id', '$doctor_name', '$visit_date', '$notes', '$org_id', '$SessionUserId', '$datetime', 1
    )";

    $result1 = mysqli_query($conn, $insertQuery);

    if ($result1) {
        // Get the ID of the inserted visit log
        $visit_log_id = mysqli_insert_id($conn);

        // Insert corresponding charge entry (using visit log ID as charge_name)
        $insertQuery2 = "INSERT INTO inp_charges (
             patient_id, application_id, charge_name, charge_type, total_amount, created_at, created_by, org_id
        ) VALUES (
             '$patient_id', '$application_id', '$visit_log_id', 'doctor_visit_charge', '$fee', '$datetime', '$SessionUserId', '$org_id'
        )";

        $result2 = mysqli_query($conn, $insertQuery2);

        if ($result2) {
            $msg = 1; // Insert success
        } else {
            $msg = 0;
            echo "Charge Insert Error: " . mysqli_error($conn);
        }
    } else {
        $msg = 0;
        echo "Visit Log Insert Error: " . mysqli_error($conn);
    }
}


}

echo json_encode(["status" => $msg]);
?>