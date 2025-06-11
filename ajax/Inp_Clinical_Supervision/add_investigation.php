<?php

require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id']      ?? '';

$msg = 0;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 2;
    exit;
}

$patientId         = isset($_POST['patient_id'])
                       ? mysqli_real_escape_string($conn, $_POST['patient_id'])
                       : '';

$applicationId     = isset($_POST['application_id'])
                       ? mysqli_real_escape_string($conn, $_POST['application_id'])
                       : '';

$selectedTests     = $_POST['items'] ?? []; 
if (!is_array($selectedTests)) {
    $selectedTests = [];
}

$prescribedBy      = isset($_POST['prescribed_by'])
                       ? mysqli_real_escape_string($conn, $_POST['prescribed_by'])
                       : '';

$performedBy       = isset($_POST['performed_by'])
                       ? mysqli_real_escape_string($conn, $_POST['performed_by'])
                       : '';

$investigationStatus = isset($_POST['treatsment_status'])
                         ? mysqli_real_escape_string($conn, $_POST['treatsment_status'])
                         : '';

$remarks           = isset($_POST['remarks'])
                       ? mysqli_real_escape_string($conn, $_POST['remarks'])
                       : '';

$orgId             = isset($_POST['org_id'])
                       ? intval($_POST['org_id'])
                       : intval($SessionOrgId);

if (
    empty($patientId) ||
    empty($applicationId) ||
    empty($selectedTests) ||
    empty($prescribedBy) ||
    empty($performedBy) ||
    empty($investigationStatus)
) {
    echo 3;
    exit;
}

$insertedCount = 0;
foreach ($selectedTests as $rawTest) {
    $testName = mysqli_real_escape_string($conn, $rawTest);

    $lookupSql = "
      SELECT
        department_name,
        charge,
        created_at AS list_created_at,
        updated_at AS list_updated_at
      FROM inp_investigations
      WHERE application_id = '{$applicationId}'
        AND test_name       = '{$testName}'
        AND status1         = '1'
      LIMIT 1
    ";
    $lookupRes = mysqli_query($conn, $lookupSql);
    if (!$lookupRes) {
        continue;
    }
    $row = mysqli_fetch_assoc($lookupRes);
    if (empty($row['department_name'])) {
        continue;
    }
    $departmentName  = mysqli_real_escape_string($conn, $row['department_name']);
    $charge          = mysqli_real_escape_string($conn, $row['charge']);
    $listCreatedAt   = $row['list_created_at'];
    $listUpdatedAt   = $row['list_updated_at'];

    $insertSql = "
      INSERT INTO inp_investigations (
        patient_id,
        application_id,
        department_name,
        test_name,
        charge,
        prescribed_by,
        performed_by,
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

        // Insert corresponding charge into inp_charges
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

if ($insertedCount > 0) {
    echo 1;
} else {
    echo 4;
}
exit;
?>
