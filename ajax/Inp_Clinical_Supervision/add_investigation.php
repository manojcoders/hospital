<?php

require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id']      ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 2;
    exit;
}
$selectedTestsRaw = $_POST['items'] ?? [];

if (!is_array($selectedTestsRaw)) {
    // Convert single string to array
    $selectedTests = [$selectedTestsRaw];
} else {
    $selectedTests = $selectedTestsRaw;
}

// Sanitize inputs
$patientId         = mysqli_real_escape_string($conn, $_POST['patient_id'] ?? '');
$applicationId     = mysqli_real_escape_string($conn, $_POST['application_id'] ?? '');
// $selectedTests     = $_POST['items'] ?? [];
$prescribedBy      = mysqli_real_escape_string($conn, $_POST['prescribed_by'] ?? '');
$performedBy       = mysqli_real_escape_string($conn, $_POST['performed_by'] ?? '');
$performedOn       = mysqli_real_escape_string($conn, $_POST['performed_on'] ?? '');
$investigationStatus = mysqli_real_escape_string($conn, $_POST['treatsment_status'] ?? '');
$remarks           = mysqli_real_escape_string($conn, $_POST['remarks'] ?? '');
$orgId             = intval($_POST['org_id'] ?? $SessionOrgId);
$invnum = mysqli_real_escape_string($conn, $_POST['invnum'] ?? '');


if (
    empty($patientId) || empty($applicationId) || empty($selectedTests) ||
    empty($prescribedBy) || empty($performedBy) || empty($investigationStatus)
) {
    echo 3;
    exit;
}

$insertedCount = 0;

foreach ($selectedTests as $rawTest) {
    $testName = mysqli_real_escape_string($conn, $rawTest);

    // Get department and charge info
    $lookupSql = "
      SELECT department_name, charge, created_at AS list_created_at, updated_at AS list_updated_at
      FROM inp_investigations
      WHERE application_id = '{$applicationId}' AND test_name = '{$testName}' AND status1 = '1'
      LIMIT 1
    ";
    $lookupRes = mysqli_query($conn, $lookupSql);
    if (!$lookupRes || mysqli_num_rows($lookupRes) === 0) {
        continue;
    }

    $row = mysqli_fetch_assoc($lookupRes);
    $departmentName = mysqli_real_escape_string($conn, $row['department_name']);
    $charge         = mysqli_real_escape_string($conn, $row['charge']);
    $listCreatedAt  = $row['list_created_at'];
    $listUpdatedAt  = $row['list_updated_at'];

    // Check if this test already exists for this patient
    $checkSql = "
        SELECT investigation_id
        FROM inp_investigations
        WHERE patient_id     = '{$patientId}'
          AND application_id = '{$applicationId}'
          AND test_name     = '{$testName}'
          AND org_id         = '{$orgId}'
          AND status1        = '1'
          AND inv_id         = '{$invnum}'
         ORDER BY investigation_id DESC
        LIMIT 1
    ";
    $checkRes = mysqli_query($conn, $checkSql);
         
    if ($checkRes && mysqli_num_rows($checkRes) > 0) {
        // Update existing
        $existing = mysqli_fetch_assoc($checkRes);
        $investigationId = $existing['investigation_id'];

        $checkPerformedSql = "
            SELECT performed_by, performaed_on 
            FROM inp_investigations 
            WHERE investigation_id = '{$investigationId}' 
              AND performed_by IS NOT NULL 
              AND performed_by != '' 
              AND performaed_on IS NOT NULL 
              AND performaed_on != ''
        ";

        $checkPerformedRes = mysqli_query($conn, $checkPerformedSql);

        if ($checkPerformedRes && mysqli_num_rows($checkPerformedRes) > 0) {
            // Already performed — do not allow update
            echo 56;
            exit;
        }


        $updateSql = "
            UPDATE inp_investigations
            SET department_name      = '{$departmentName}',
                charge               = '{$charge}',
                prescribed_by        = '{$prescribedBy}',
                performed_by         = '{$performedBy}',
                performaed_on        = '{$performedOn}',
                investigation_status = '{$investigationStatus}',
                remarks              = '{$remarks}',
                modified_by          = '{$SessionUserId}',
                updated_at           = NOW()
            WHERE investigation_id   = '{$investigationId}'
        ";
        if( mysqli_query($conn, $updateSql)){
        $insertedCount++;
         if ($investigationStatus === 'Completed') {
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
                status1,
                org_id,
                modified_by,
                created_at,
                updated_at
              ) VALUES (
                '{$patientId}',
                '{$applicationId}',
                'investigations',
                '{$testName}',
                '{$remarks}',
                '{$charge}',
                '{$taxAmount}',
                '{$discountAmount}',
                '{$additionalCharges}',
                '{$netAmount}',
                '{$SessionUserId}',
                '1',
                '{$orgId}',
                '{$SessionUserId}',
                '{$listCreatedAt}',
                '{$listUpdatedAt}'
              )
            ";
            mysqli_query($conn, $chargeSql);
         }
        }

    } else {
        // Insert new investigation

        $insertSql = "
          INSERT INTO inp_investigations (
            patient_id,
            application_id,
            department_name,
            test_name,
            charge,
            prescribed_by,
            performed_by,
            performaed_on,
            investigation_status,
            remarks,
            status1,
            org_id,
            created_by,
            modified_by,
            created_at,
            updated_at
          ) VALUES (
            '{$patientId}',
            '{$applicationId}',
            '{$departmentName}',
            '{$testName}',
            '{$charge}',
            '{$prescribedBy}',
            '{$performedBy}',
            '{$performedOn}',
            '{$investigationStatus}',
            '{$remarks}',
            '1',
            '{$orgId}',
            '{$SessionUserId}',
            '{$SessionUserId}',
            '{$listCreatedAt}',
            '{$listUpdatedAt}'
          )
        ";
        if (mysqli_query($conn, $insertSql)) {
            $insertedCount++;

            // Insert charge
            $totalAmount       = $charge;
            $taxAmount         = 0;
            $discountAmount    = 0;
            $additionalCharges = 0;
            $netAmount         = $totalAmount;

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
                status1,
                org_id,
                modified_by,
                created_at,
                updated_at
              ) VALUES (
                '{$patientId}',
                '{$applicationId}',
                'investigations',
                '{$testName}',
                '{$remarks}',
                '{$totalAmount}',
                '{$taxAmount}',
                '{$discountAmount}',
                '{$additionalCharges}',
                '{$netAmount}',
                '{$SessionUserId}',
                '1',
                '{$orgId}',
                '{$SessionUserId}',
                '{$listCreatedAt}',
                '{$listUpdatedAt}'
              )
            ";
            mysqli_query($conn, $chargeSql);
        }
    }
}

echo ($insertedCount > 0) ? 1 : 4;
exit;
?>
