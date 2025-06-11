<?php

require_once("../../config/functions.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 2;
    exit;
}

// Sanitize inputs
$patientId     = isset($_POST['patient_id'])
                   ? mysqli_real_escape_string($conn, $_POST['patient_id'])
                   : '';
$applicationId = isset($_POST['application_id'])
                   ? mysqli_real_escape_string($conn, $_POST['application_id'])
                   : '';
$procedureIds  = $_POST['items'] ?? [];
if (!is_array($procedureIds)) {
    $procedureIds = [];
}
$prescribedBy  = isset($_POST['prescribed_by'])
                   ? intval($_POST['prescribed_by'])
                   : 0;
$performedBy   = isset($_POST['performed_by'])
                   ? intval($_POST['performed_by'])
                   : 0;
$performedFrom = isset($_POST['performed_from'])
                   ? mysqli_real_escape_string($conn, $_POST['performed_from'])
                   : '';
$performedTo   = isset($_POST['performed_to'])
                   ? mysqli_real_escape_string($conn, $_POST['performed_to'])
                   : '';
$remarks       = isset($_POST['remarks'])
                   ? mysqli_real_escape_string($conn, $_POST['remarks'])
                   : '';
$status        = isset($_POST['treatsment_status'])
                   ? mysqli_real_escape_string($conn, $_POST['treatsment_status'])
                   : '';
$orgId         = isset($_POST['org_id'])
                   ? intval($_POST['org_id'])
                   : 0;

$SessionUserId = $_SESSION['security_id'] ?? '';
$createdBy     = mysqli_real_escape_string($conn, $SessionUserId);
$modifiedBy    = $createdBy;

// Validate required fields
if (
    empty($patientId) ||
    empty($applicationId) ||
    empty($procedureIds) ||
    $prescribedBy <= 0 ||
    $performedBy <= 0 ||
    empty($performedFrom) ||
    empty($performedTo) ||
    $orgId <= 0
) {
    echo 3;
    exit;
}

$insertedCount = 0;
foreach ($procedureIds as $rawPid) {
    if (!ctype_digit($rawPid)) {
        continue;
    }
    $pid = intval($rawPid);

    // Insert into patient procedures
    $insertSql = "
      INSERT INTO inp_patient_procedures (
        patient_id,
        application_id,
        procedure_id,
        prescribed_by,
        performed_by,
        performed_from,
        performed_to,
        observations,
        treatment_status,
        org_id,
        created_by,
        modified_by,
        created_at,
        updated_at,
        status1
      ) VALUES (
        '{$patientId}',
        '{$applicationId}',
        '{$pid}',
        '{$prescribedBy}',
        '{$performedBy}',
        '{$performedFrom}',
        '{$performedTo}',
        '{$remarks}',
        '{$status}',
        '{$orgId}',
        '{$createdBy}',
        '{$modifiedBy}',
        NOW(),
        NOW(),
        '1'
      )
    ";
    if (mysqli_query($conn, $insertSql)) {
        $insertedCount++;

        // Fetch cost and name from procedures master
        $lookupSql = "
          SELECT
            procedure_cost,
            procedure_name
          FROM inp_procedures
          WHERE procedure_id = '{$pid}'
          LIMIT 1
        ";
        $lookupRes = mysqli_query($conn, $lookupSql);
        if ($lookupRes && $proc = mysqli_fetch_assoc($lookupRes)) {
            $cost = (float)$proc['procedure_cost'];
            $name = mysqli_real_escape_string($conn, $proc['procedure_name']);

            // Prepare charge fields
            $totalAmount       = $cost;
            $taxAmount         = 0;
            $discountAmount    = 0;
            $additionalCharges = 0;
            $netAmount         = $totalAmount;

            // Insert into charges table
            $chargeSql = "
              INSERT INTO inp_charges (
                patient_id,
                application_id,
                charge_type,
                charge_name,
                description,
                total_amount,
                tax_amount,
                discount_amount,
                additional_charges,
                net_amount,
                created_by,
                modified_by,
                status1,
                org_id,
                created_at,
                updated_at
              ) VALUES (
                '{$patientId}',
                '{$applicationId}',
                'procedures',
                '{$name}',
                '{$remarks}',
                '{$totalAmount}',
                '{$taxAmount}',
                '{$discountAmount}',
                '{$additionalCharges}',
                '{$netAmount}',
                '{$createdBy}',
                '{$modifiedBy}',
                '1',
                '{$orgId}',
                NOW(),
                NOW()
              )
            ";
            mysqli_query($conn, $chargeSql);
        }
    }
}

if ($insertedCount > 0) {
    echo 1;
} else {
    echo 4;
}
exit;
?>
