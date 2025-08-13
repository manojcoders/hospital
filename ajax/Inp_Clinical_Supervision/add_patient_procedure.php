<?php

require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 2;
    exit;
}

$patientId     = escape($_POST['patient_id']     ?? '');
$applicationId = escape($_POST['application_id'] ?? '');
$procedureIdsRaw = $_POST['items'] ?? [];

$procedureIds = is_array($procedureIdsRaw) ? $procedureIdsRaw : [$procedureIdsRaw];
$procedureId = intval($procedureIds[0] ?? 0);

$prescribedBy  = intval($_POST['prescribed_by'] ?? 0);
$performedBy   = intval($_POST['performed_by'] ?? 0);
$performedFrom = escape($_POST['performed_from'] ?? '');
$performedTo   = escape($_POST['performed_to'] ?? '');
$remarks       = escape($_POST['remarks'] ?? '');
$status        = escape($_POST['treatsment_status'] ?? '');
$orgId         = intval($_POST['org_id'] ?? $SessionOrgId);

$createdBy  = escape($SessionUserId);
$modifiedBy = $createdBy;

if (
    empty($patientId) || empty($applicationId) || $procedureId <= 0 ||
    $prescribedBy <= 0 || $performedBy <= 0 ||
    empty($performedFrom) || empty($performedTo) || $orgId <= 0
) {
    echo 3;
    exit;
}

try {
    $conn->begin_transaction();

    $checkSql = "
        SELECT patient_procedure_id
        FROM inp_patient_procedures
        WHERE patient_id = '{$patientId}'
          AND procedure_id = '{$procedureId}'
          AND application_id = '{$applicationId}'
          AND org_id = '{$orgId}'
          AND status1 = '1'
        ORDER BY patient_procedure_id DESC
        LIMIT 1
    ";
    $checkRes = mysqli_query($conn, $checkSql);

    if ($checkRes && mysqli_num_rows($checkRes) > 0) {
        $row = mysqli_fetch_assoc($checkRes);
        $procedureRecordId = intval($row['patient_procedure_id']);

        $checkPerformedSql = "
            SELECT performed_by, performed_from 
            FROM inp_patient_procedures 
            WHERE patient_procedure_id = '{$procedureRecordId}' 
              AND performed_by IS NOT NULL AND performed_by != '' 
              AND performed_from IS NOT NULL AND performed_from != ''
        ";
        $checkPerformedRes = mysqli_query($conn, $checkPerformedSql);
        if ($checkPerformedRes && mysqli_num_rows($checkPerformedRes) > 0) {
            throw new Exception("56"); 
        }

        $updateSql = "
            UPDATE inp_patient_procedures SET
                prescribed_by    = '{$prescribedBy}',
                performed_by     = '{$performedBy}',
                performed_from   = '{$performedFrom}',
                performed_to     = '{$performedTo}',
                observations     = '{$remarks}',
                treatment_status = '{$status}',
                modified_by      = '{$modifiedBy}',
                updated_at       = NOW()
            WHERE patient_procedure_id = '{$procedureRecordId}'
        ";

        if (!mysqli_query($conn, $updateSql)) {
            throw new Exception("57"); 
        }

        if ($status === 'Completed') {
            $lookupSql = "
                SELECT procedure_cost, procedure_name
                FROM inp_procedures
                WHERE procedure_id = '{$procedureId}'
                LIMIT 1
            ";
            $lookupRes = mysqli_query($conn, $lookupSql);
            if ($lookupRes && $proc = mysqli_fetch_assoc($lookupRes)) {
                $cost = (float)$proc['procedure_cost'];
                $name = mysqli_real_escape_string($conn, $proc['procedure_name']);

                $chargeSql = "
                    INSERT INTO inp_charges (
                        patient_id, application_id, charge_type,
                        charge_name, description,
                        total_amount, tax_amount, discount_amount,
                        additional_charges, net_amount,
                        created_by, modified_by, status1, org_id,
                        created_at, updated_at
                    ) VALUES (
                        '{$patientId}', '{$applicationId}', 'procedures',
                        '{$name}', '{$remarks}',
                        '{$cost}', '0', '0', '0', '{$cost}',
                        '{$createdBy}', '{$modifiedBy}', '1', '{$orgId}',
                        NOW(), NOW()
                    )
                ";

                if (!mysqli_query($conn, $chargeSql)) {
                    throw new Exception("58"); // Charge insert failed
                }
            }
        }

        $conn->commit();
        echo 1;

    } else {
        $conn->rollback();
        echo 4; // Procedure not found
    }

} catch (Exception $e) {
    $conn->rollback();
    $err = $e->getMessage();
    echo is_numeric($err) ? $err : '99';
    exit;
}
    














require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 2;
    exit;
}

// Sanitize inputs
$patientId     = escape($_POST['patient_id']     ?? '');
$applicationId = escape($_POST['application_id'] ?? '');
$procedureIdsRaw = $_POST['items'] ?? [];

$procedureIds = is_array($procedureIdsRaw) ? $procedureIdsRaw : [$procedureIdsRaw];

$prescribedBy  = intval($_POST['prescribed_by'] ?? 0);
$performedBy   = intval($_POST['performed_by'] ?? 0);
$performedFrom = escape($_POST['performed_from'] ?? '');
$performedTo   = escape($_POST['performed_to'] ?? '');
$remarks       = escape($_POST['remarks'] ?? '');
$status        = escape($_POST['treatsment_status'] ?? '');
$orgId         = intval($_POST['org_id'] ?? $SessionOrgId);

$createdBy  = escape($SessionUserId);
$modifiedBy = $createdBy;


// Validate required fields
if (
    empty($patientId) || empty($applicationId) || empty($procedureIds) ||
    $prescribedBy <= 0 || $performedBy <= 0 ||
    empty($performedFrom) || empty($performedTo) || $orgId <= 0
) {
    echo 3;
    exit;
}

$insertedCount = 0;

foreach ($procedureIds as $rawPid) {
    if (!ctype_digit((string)$rawPid)) {
        continue;
    }

    $pid = intval($rawPid);

    // Check if already exists
    $checkSql = "
        SELECT patient_procedure_id
        FROM inp_patient_procedures
        WHERE patient_id = '{$patientId}'
          AND procedure_id = '{$pid}'
          AND application_id = '{$applicationId}'
          AND org_id = '{$orgId}'
          AND status1 = '1'
        ORDER BY patient_procedure_id DESC
        LIMIT 1
    ";
    $checkRes = mysqli_query($conn, $checkSql);

    if ($checkRes && mysqli_num_rows($checkRes) > 0) {
        // Update existing
        $row = mysqli_fetch_assoc($checkRes);
        $procedureRecordId = intval($row['patient_procedure_id']);

        // Step 1: Check if the procedure is already performed
        $checkPerformedSql = "
            SELECT performed_by, performed_from 
            FROM inp_patient_procedures 
            WHERE patient_procedure_id = '{$procedureRecordId}' 
            AND performed_by IS NOT NULL 
            AND performed_by != '' 
            AND performed_from IS NOT NULL 
            AND performed_from != ''
        ";

        $checkPerformedRes = mysqli_query($conn, $checkPerformedSql);

        if ($checkPerformedRes && mysqli_num_rows($checkPerformedRes) > 0) {
            echo 56;
            exit;
        }

        $updateSql = "
            UPDATE inp_patient_procedures SET
                prescribed_by    = '{$prescribedBy}',
                performed_by     = '{$performedBy}',
                performed_from   = '{$performedFrom}',
                performed_to     = '{$performedTo}',
                observations     = '{$remarks}',
                treatment_status = '{$status}',
                modified_by      = '{$modifiedBy}',
                updated_at       = NOW()
            WHERE patient_procedure_id = '{$procedureRecordId}'
        ";

        if (mysqli_query($conn, $updateSql)) {
            $insertedCount++;

            // Insert charge
            $lookupSql = "
                SELECT procedure_cost, procedure_name
                FROM inp_procedures
                WHERE procedure_id = '{$pid}'
                LIMIT 1
            ";
            $lookupRes = mysqli_query($conn, $lookupSql);
            if ($lookupRes && $proc = mysqli_fetch_assoc($lookupRes)) {
                 if ($status  === 'Completed') {
                $cost = (float)$proc['procedure_cost'];
                $name = mysqli_real_escape_string($conn, $proc['procedure_name']);

                $chargeSql = "
                    INSERT INTO inp_charges (
                        patient_id, application_id, charge_type,
                        charge_name, description,
                        total_amount, tax_amount, discount_amount,
                        additional_charges, net_amount,
                        created_by, modified_by, status1, org_id,
                        created_at, updated_at
                    ) VALUES (
                        '{$patientId}', '{$applicationId}', 'procedures',
                        '{$pid}', '{$remarks}',
                        '{$cost}', '0', '0', '0', '{$cost}',
                        '{$createdBy}', '{$modifiedBy}', '1', '{$orgId}',
                        NOW(), NOW()
                    )
                ";
                mysqli_query($conn, $chargeSql);
                 }
            }
        }

    } else {
        
    }
}

echo ($insertedCount > 0) ? 1 : 4;
exit;
