  <?php

  require_once("../../config/functions.php");

  $SessionUserId = $_SESSION['security_id'] ?? '';
  $SessionOrgId  = $_SESSION['org_id']      ?? '';

  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      echo 2;
      exit;
  }
  $selectedTestsRaw = $_POST['items'] ?? [];

  $selectedTests = is_array($selectedTestsRaw) ? $selectedTestsRaw : [$selectedTestsRaw];


  $patientId         = escape($_POST['patient_id'] ?? '');
  $applicationId     = escape($_POST['application_id'] ?? '');
  $prescribedBy      = escape($_POST['prescribed_by'] ?? '');
  $performedBy       = escape($_POST['performed_by'] ?? '');
  $performedOn       = escape($_POST['performed_on'] ?? '');
  $investigationStatus = escape($_POST['treatsment_status'] ?? '');
  $remarks           = escape($_POST['remarks'] ?? '');
  $orgId             = intval($_POST['org_id'] ?? $SessionOrgId);
  $invnum            = escape($_POST['invnum'] ?? '');


  if (empty($patientId) || empty($applicationId) || empty($selectedTests) || empty($prescribedBy) || empty($performedBy) || empty($investigationStatus)) {
      echo 3;
      exit;
  }

  $insertedCount = 0;
  $testName = escape($selectedTests[0] ?? '');

  try{

    $conn->begin_transaction();

    $checkSql = "
        SELECT investigation_id, department_name, charge
        FROM inp_investigations
        WHERE patient_id = '{$patientId}' 
        AND application_id = '{$applicationId}' 
        AND test_name = '{$testName}' 
        AND org_id = '{$orgId}' 
        AND status1 = '1' 
        AND inv_id = '{$invnum}'
        ORDER BY investigation_id DESC
        LIMIT 1
    ";

    $checkRes = mysqli_query($conn, $checkSql);

    if ($checkRes && mysqli_num_rows($checkRes) > 0) {
        $existing = mysqli_fetch_assoc($checkRes);

        $investigationId   = $existing['investigation_id'];
        $departmentName    = $existing['department_name'];
        $charge            = floatval($existing['charge']);

        $taxAmount         = 0;
        $discountAmount    = 0;
        $additionalCharges = 0;
        $netAmount         = $charge;

        $checkPerformedSql = "
            SELECT performed_by, performaed_on
            FROM inp_investigations
            WHERE investigation_id = '{$investigationId}'
              AND performed_by IS NOT NULL AND performed_by != ''
              AND performaed_on IS NOT NULL AND performaed_on != ''
        ";

        $checkPerformedRes = mysqli_query($conn, $checkPerformedSql);
        if ($checkPerformedRes && mysqli_num_rows($checkPerformedRes) > 0) {
            // throw new Exception("Investigation already performed.");
            throw new Exception("56");
        }

        $updateSql = "
            UPDATE inp_investigations
            SET department_name = '{$departmentName}',
                charge = '{$charge}',
                prescribed_by = '{$prescribedBy}',
                performed_by = '{$performedBy}',
                performaed_on = '{$performedOn}',
                investigation_status = '{$investigationStatus}',
                remarks = '{$remarks}',
                modified_by = '{$SessionUserId}',
                updated_at = NOW()
            WHERE investigation_id = '{$investigationId}'
        ";

        if (!mysqli_query($conn, $updateSql)) {
            // throw new Exception("Failed to update investigation.");
            throw new Exception("57");
        }

        if ($investigationStatus === 'Completed') {
            $chargeSql = "
                INSERT INTO inp_charges (
                    patient_id, application_id, charge_type, charge_name, description,
                    total_amount, tax_amount, discount_amount, additional_charges, net_amount,
                    created_by, status1, org_id, modified_by, created_at, updated_at
                ) VALUES (
                    '{$patientId}', '{$applicationId}', 'investigations', '{$testName}', '{$remarks}',
                    '{$charge}', '{$taxAmount}', '{$discountAmount}', '{$additionalCharges}', '{$netAmount}',
                    '{$SessionUserId}', '1', '{$orgId}', '{$SessionUserId}', NOW(), NOW()
                )
            ";

            if (!mysqli_query($conn, $chargeSql)) {
                // throw new Exception("Failed to insert charge.");
                throw new Exception("58");
            }
        }

        $conn->commit();
        echo 1;

    } else {
        echo 4;
        $conn->rollback();
    }

  }  catch (Exception $e) {
      $conn->rollback();
      $errorCode = $e->getMessage();
      if (is_numeric($errorCode)) {
          echo $errorCode;
      } else {
          echo '99'; 
      }

      exit;
  }



  ?>
