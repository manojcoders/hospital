<?php
// ──────────────────────────────────────────────────────────────────────────────
// ajax/Inp_Clinical_Supervision/add_medication.php
// (Follow the same pattern as your doctors script: pull inputs, do validations,
//  set $msg to an integer code, then echo $msg at the end.)
// ──────────────────────────────────────────────────────────────────────────────

require_once("../../config/functions.php");

// 0) Pull session info
session_start(); // if not already started in functions.php
$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id']      ?? '';

$msg = 0; // default “something went wrong or no insertion happened”

// 1) Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Code 2 = “Method not allowed” (you can choose any code you like)
    $msg = 2;
    echo $msg;
    exit;
}

// 2) Pull & sanitize inputs (same as before)
$patientId     = isset($_POST['patient_id']) 
                     ? mysqli_real_escape_string($conn, $_POST['patient_id']) 
                     : '';
$applicationId     = isset($_POST['application_id']) 
                     ? mysqli_real_escape_string($conn, $_POST['application_id']) 
                     : '';

$selectedMedicines = $_POST['items'] ?? [];
if (!is_array($selectedMedicines)) {
    $selectedMedicines = [];
}

$prescribedBy      = isset($_POST['prescribed_by']) 
                     ? mysqli_real_escape_string($conn, $_POST['prescribed_by']) 
                     : '';

$performedBy       = isset($_POST['performed_by']) 
                     ? mysqli_real_escape_string($conn, $_POST['performed_by']) 
                     : '';

$performedOn       = isset($_POST['performed_on']) 
                     ? mysqli_real_escape_string($conn, $_POST['performed_on']) 
                     : '';

$status            = isset($_POST['treatsment_status']) 
                     ? mysqli_real_escape_string($conn, $_POST['treatsment_status']) 
                     : ''; 

$remarks           = isset($_POST['remarks']) 
                     ? mysqli_real_escape_string($conn, $_POST['remarks']) 
                     : '';                     

$orgId             = isset($_POST['org_id']) 
                     ? intval($_POST['org_id']) 
                     : intval($SessionOrgId);

// 3) Basic validation
// if (empty($applicationId) 
//     || empty($prescribedBy) 
//     || empty($selectedMedicines) 
//     || empty($performedOn)
// ) {
//     // Code 3 = “Missing required fields”
//     $msg = 3;
//     echo $msg;
//     exit;
// }

// 4) Loop through each selected medicine and insert
$insertedCount = 0;
foreach ($selectedMedicines as $rawName) {
    $medName = mysqli_real_escape_string($conn, $rawName);

    // 4a) Lookup in inp_prescription_list
    $lookupSql = "
      SELECT
        prescription_id,
        created_at AS list_created_at,
        updated_at AS list_updated_at
      FROM inp_prescription_list
      WHERE application_id = '{$applicationId}'
        AND medicine_name  = '{$medName}'
        AND status1        = '1'
      LIMIT 1
    ";
    $lookupRes = mysqli_query($conn, $lookupSql);
    if (!$lookupRes) {
        // Skip this medicine if lookup fails (but continue with the next one)
        continue;
    }
    $row = mysqli_fetch_assoc($lookupRes);
    if (empty($row['prescription_id'])) {
        // No matching prescription_list entry → skip
        continue;
    }

    $prescriptionListId = intval($row['prescription_id']);
    $listCreatedAt      = $row['list_created_at'];
    $listUpdatedAt      = $row['list_updated_at'];

    // 4b) Insert into inp_medication
    $insertSql = "
      INSERT INTO inp_medication (
        patient_id,
        application_id,
        prescription_list_id,
        prescribed_by,
        performed_by,
        performed_on,
        observations,
        medication_status,
        org_id,
        created_by,
        modified_by,
        created_at,
        updated_at,
        status1
      ) VALUES (
       '{$patientId}',
       '{$applicationId}',
        '{$prescriptionListId}',
        '{$prescribedBy}',
        '{$performedBy}',
        '{$performedOn}',
        '{$remarks}',
        '{$status}', 
        '{$orgId}',
        '{$SessionUserId}',
        '{$SessionUserId}',
        '{$listCreatedAt}',
        '{$listUpdatedAt}',
        '1'
      )
    ";
    if (mysqli_query($conn, $insertSql)) {
        $insertedCount++;
    }
}

// 5) Decide which $msg code to echo
if ($insertedCount > 0) {
    // Code 1 = “At least one row was inserted successfully”
    $msg = 1;
} else {
    // If no rows were inserted (maybe because lookup failed for every medicine),
    // you can choose another code—let’s say 4 = “No matching prescription_list rows found”
    $msg = 4;
}

// 6) Echo the single‐integer code and exit
echo $msg;
exit;
