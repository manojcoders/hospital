<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id']     ?? '';
$SessionOrgId  = $_SESSION['org_id']      ?? '';

// Restrict to your org if not super-admin:
$orgFilterMed  = ($SessionRoleId !== '1') ? "AND m.org_id = '{$SessionOrgId}'" : "";
$orgFilterInv  = ($SessionRoleId !== '1') ? "AND i.org_id = '{$SessionOrgId}'" : "";
$orgFilterProc = ($SessionRoleId !== '1') ? "AND p.org_id = '{$SessionOrgId}'" : "";

// 1) MEDICINES
$medSql = "
SELECT DISTINCT
    'Medicines'              AS treatment_type,
    m.id                     AS item_id,
    m.application_id         AS application_id,   
    pl.medicine_name         AS item_name,
    m.patient_id             AS patient_id,
    ''                       AS patient_name,
    m.prescribed_by          AS prescribed_by_id,
    d1.doctor_name           AS prescribed_by,
    m.performed_by           AS performed_by_id,
    s1.fullname              AS performed_by,
    m.performed_on           AS performed_on,
    m.medication_status      AS status,
    m.observations           AS remarks,
    ''                       AS performed_from,
    ''                       AS performed_to,
    m.org_id,
    o.organization_name,
    m.created_at
FROM inp_medication m
JOIN inp_prescription_list pl ON pl.id = m.prescription_list_id
JOIN doctors d1 ON d1.doc_id = m.prescribed_by
LEFT JOIN inp_staff_details s1 ON s1.staff_id = m.performed_by
JOIN organization o ON o.org_id = m.org_id
JOIN inp_patient_registration pr ON pr.patient_id = m.patient_id AND pr.appointment_id = m.application_id
WHERE
    m.status1 = '1'
    AND pr.admission_status = 'Admitted'
    {$orgFilterMed}
";


// 2) INVESTIGATIONS
$invSql = "
SELECT
    'Investigations'         AS treatment_type,
    i.investigation_id       AS item_id,
    pr.appointment_id        AS application_id,   
    ii.test_name             AS item_name,
    i.patient_id             AS patient_id,
    pr.full_name             AS patient_name,
    i.prescribed_by          AS prescribed_by_id,
    d2.doctor_name           AS prescribed_by,
    i.performed_by           AS performed_by_id,
    s2.fullname              AS performed_by,
    i.performaed_on          AS performed_on,
    i.investigation_status   AS status,
    i.remarks                AS remarks,
    ''                       AS performed_from,
    ''                       AS performed_to,
    i.org_id,
    o.organization_name,
    i.created_at
FROM inp_investigations i
JOIN inp_patient_registration pr ON pr.patient_id = i.patient_id AND pr.appointment_id = i.application_id
JOIN doctors d2 ON d2.doc_id = i.prescribed_by
LEFT JOIN inp_staff_details s2 ON s2.staff_id = i.performed_by
JOIN organization o ON o.org_id = i.org_id
JOIN tests ii ON ii.test_id = i.test_name
WHERE
    i.status1 = '1'
    AND pr.admission_status = 'Admitted'
    {$orgFilterInv}
";

// 3) PROCEDURES
$procSql = "
SELECT
    'Procedures'             AS treatment_type,
    p.patient_procedure_id   AS item_id,
    pr.appointment_id        AS application_id,    
    pd.procedure_name        AS item_name,
    p.patient_id             AS patient_id,
    pr.full_name             AS patient_name,
    p.prescribed_by          AS prescribed_by_id,
    d3.doctor_name           AS prescribed_by,
    p.performed_by           AS performed_by_id,
    s3.fullname              AS performed_by,
    CONCAT(p.performed_from, ' To ', p.performed_to) AS performed_on,
    p.treatment_status       AS status,
    p.observations           AS remarks,
    ''                       AS performed_from,
    ''                       AS performed_to,
    p.org_id,
    o.organization_name,
    p.created_at
FROM inp_patient_procedures p
JOIN inp_patient_registration pr ON pr.patient_id = p.patient_id AND pr.appointment_id = p.application_id
JOIN doctors d3 ON d3.doc_id = p.prescribed_by
LEFT JOIN inp_staff_details s3 ON s3.staff_id = p.performed_by
LEFT JOIN inp_procedures pd ON pd.procedure_id = p.procedure_id
JOIN organization o ON o.org_id = p.org_id
WHERE
    p.status1 = '1'
    AND pr.admission_status = 'Admitted'
    {$orgFilterProc}
";


// 4) Build final SQL
if (isset($_GET['treatment']) && in_array($_GET['treatment'], ['medicines','investigations','procedures'])) {
    $t = $_GET['treatment'];
    if ($t === 'medicines') {
        $finalSql = $medSql;
    } elseif ($t === 'investigations') {
        $finalSql = $invSql;
    } else {
        $finalSql = $procSql;
    }
} else {
    // all treatments combined
    $finalSql = "
      SELECT * FROM (
        {$medSql}
        UNION ALL
        {$invSql}
        UNION ALL
        {$procSql}
      ) AS combined
    ";
}
$finalSql .= " ORDER BY created_at DESC";

$result = mysqli_query($conn, $finalSql);
if (!$result) {
    echo "<div class=\"alert alert-danger\">Error fetching Clinical Supervision data.</div>";
    exit;
}
?>

<table class="table" id="tableExport1">
  <thead class="text-center">
    <tr>
      <th> S.No </th>
      <th>Action</th>
      <?php if ($SessionUserId === "1"): ?>
        <th>Organization Name</th>
      <?php endif; ?>
      <th>Patient ID</th> 
      <th>Application ID</th>
      <th>Treatment Type</th>
      <th>Details</th>
      <th>Prescribed By</th>
      <th>Performed By</th>
      <th>Performed On</th>
      <th>Status</th>
      <th>Remarks</th>
    </tr>
  </thead>
  <tbody class="text-center">
    <?php
      $i = 1;
      while ($row = mysqli_fetch_assoc($result)) {
          $modeLower = strtolower($row['treatment_type']);
          $id        = $row['item_id'];

          echo "<tr>";
          echo "<td>{$i}</td>";

          echo "<td>
            <a href=\"javascript:editClinical('{$modeLower}', {$id})\" 
              class=\"has-icon me-3\" 
              title=\"Edit\" 
              style=\"cursor: pointer;\"> <i class='fas fa-edit'></i></a>

            <a href=\"javascript:deleteClinical('{$modeLower}', {$id})\" 
              class=\"has-icon text-danger\" 
              title=\"Delete\" 
              style=\"cursor: pointer;\"><i class='fas fa-trash'></i></a>
          </td>";


          if ($SessionUserId === "1") {
          echo "<td>" . htmlspecialchars($row['organization_name'], ENT_QUOTES) . "</td>";
          }
          echo "<td>" . htmlspecialchars($row['patient_id'], ENT_QUOTES) . "</td>";
          echo "<td>" . htmlspecialchars($row['application_id'], ENT_QUOTES) . "</td>";
          echo "<td>" . htmlspecialchars($row['treatment_type'], ENT_QUOTES) . "</td>";
          echo "<td>" . htmlspecialchars($row['item_name'], ENT_QUOTES) . "</td>";
          echo "<td>" . htmlspecialchars($row['prescribed_by'], ENT_QUOTES) . "</td>";
          echo "<td>" . htmlspecialchars($row['performed_by'] ?? '', ENT_QUOTES) . "</td>";
          echo "<td>" . htmlspecialchars($row['performed_on'], ENT_QUOTES) . "</td>";
          echo "<td>" . htmlspecialchars($row['status'], ENT_QUOTES) . "</td>";
          echo "<td>" . htmlspecialchars($row['remarks'], ENT_QUOTES) . "</td>";
          echo "</tr>";

          $i++;
      }
    ?>
  </tbody>
</table>