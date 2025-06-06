<?php
// ajax/Inp_Clinical_Supervision/getClinicalSupervisionData.php

require_once("../../config/functions.php");
// (functions.php must call session_start() and set up $conn)

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id']   ?? '';
$SessionOrgId  = $_SESSION['org_id']    ?? '';

// If not super‐admin, restrict each sub‐query to this org_id
$orgFilterMed  = ($SessionRoleId !== '1') ? "AND m.org_id = '{$SessionOrgId}'" : "";
$orgFilterInv  = ($SessionRoleId !== '1') ? "AND i.org_id = '{$SessionOrgId}'" : "";
$orgFilterProc = ($SessionRoleId !== '1') ? "AND p.org_id = '{$SessionOrgId}'" : "";

// ──────────────────────────────────────────────────────────────────────────────
// 1) MEDICATIONS sub‐query
$medSql = "
SELECT
    'Medicines'                   AS treatment_type,
    m.id                          AS item_id,
    pl.medicine_name              AS item_name,
    pr.patient_id                 AS patient_id,
    pr.full_name                  AS patient_name,
    m.prescribed_by               AS prescribed_by_id,
    d1.doctor_name                AS prescribed_by,
    m.performed_by                AS performed_by_id,
    s1.fullname                   AS performed_by,
    m.performed_on                AS performed_on,
    m.medication_status           AS status,
    ''                            AS performed_from,
    ''                            AS performed_to,
    ''                            AS remarks,
    m.org_id,
    o.organization_name
FROM inp_medication m
JOIN inp_prescription_list pl
  ON pl.prescription_id = m.prescription_list_id
JOIN inp_patient_registration pr
  ON pr.appointment_id = pl.application_id
JOIN doctors d1
  ON d1.doc_id = m.prescribed_by
LEFT JOIN inp_staff_details s1
  ON s1.staff_id = m.performed_by
JOIN organization o
  ON o.org_id = m.org_id
WHERE
    m.status1 = '1'
    {$orgFilterMed}
";

// ──────────────────────────────────────────────────────────────────────────────
// 2) INVESTIGATIONS sub‐query
$invSql = "
SELECT
    'Investigations'              AS treatment_type,
    i.investigation_id            AS item_id,
    i.test_name                   AS item_name,
    i.patient_id                  AS patient_id,
    pr.full_name                  AS patient_name,
    i.prescribed_by               AS prescribed_by_id,
    d2.doctor_name                AS prescribed_by,
    i.performed_by                AS performed_by_id,
    s2.fullname                   AS performed_by,
    i.created_at                  AS performed_on,
    i.investigation_status        AS status,
    ''                            AS performed_from,
    ''                            AS performed_to,
    i.remarks                     AS remarks,
    i.org_id,
    o.organization_name
FROM inp_investigations i
JOIN inp_patient_registration pr
  ON pr.patient_id = i.patient_id
JOIN doctors d2
  ON d2.doc_id = i.prescribed_by
LEFT JOIN inp_staff_details s2
  ON s2.staff_id = i.performed_by
JOIN organization o
  ON o.org_id = i.org_id
WHERE
    i.status1 = '1'
    {$orgFilterInv}
";

// ──────────────────────────────────────────────────────────────────────────────
// 3) PROCEDURES sub‐query
$procSql = "
SELECT
    'Procedures'                  AS treatment_type,
    p.patient_procedure_id        AS item_id,
    pd.procedure_name             AS item_name,
    p.patient_id                  AS patient_id,
    pr.full_name                  AS patient_name,
    p.prescribed_by                AS prescribed_by_id,
    d3.doctor_name                AS prescribed_by,
    p.performed_by                AS performed_by_id,
    s3.fullname                   AS performed_by,
    CONCAT(p.performed_from, ' To ', p.performed_to) AS performed_on,
    ''                            AS status,
    p.performed_from              AS performed_from,
    p.performed_to                AS performed_to,
    p.remarks                     AS remarks,
    p.org_id,
    o.organization_name
FROM inp_patient_procedures p
JOIN inp_patient_registration pr
  ON pr.patient_id = p.patient_id
JOIN doctors d3
  ON d3.doc_id = p.prescribed_by
LEFT JOIN inp_staff_details s3
  ON s3.staff_id = p.performed_by
LEFT JOIN inp_procedures pd
  ON pd.procedure_id = p.procedure_id
JOIN organization o
  ON o.org_id = p.org_id
WHERE
    p.status1 = '1'
    {$orgFilterProc}
";

// ──────────────────────────────────────────────────────────────────────────────
// UNION all three sub‐queries and order by treatment_type & item_id DESC
$finalSql = "
SELECT *
FROM (
    {$medSql}
    UNION ALL
    {$invSql}
    UNION ALL
    {$procSql}
) AS combined
ORDER BY combined.treatment_type, combined.item_id DESC
";

$result = mysqli_query($conn, $finalSql);
if (!$result) {
    echo "<div class=\"alert alert-danger\">Error fetching Clinical Supervision data.</div>";
    exit;
}

// ──────────────────────────────────────────────────────────────────────────────
// Output a single <table id="tableExport1">…</table> for DataTables
// (Column order and styling borrowed from your reference snippet.)
// ──────────────────────────────────────────────────────────────────────────────
?>
<table class="table" id="tableExport1">
  <thead class="text-center">
    <tr>
      <th> S.No </th>
      <?php if ($SessionUserId === "1"): ?>
        <th>Organization Name</th>
      <?php endif; ?>
      <th>Action</th>
      <th>Registration Number</th>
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
        // For “edit/delete,” always pass lowercase mode (e.g. "medicines", "investigations", "procedures")
        $modeLower = strtolower($row['treatment_type']); // e.g. 'medicines'
        $id        = $row['item_id'];
        echo "<tr>";
        echo "<td>{$i}</td>";

        // 1) Organization Name (only if super-admin)
        if ($SessionUserId === "1") {
            echo "<td>"
               . htmlspecialchars($row['organization_name'], ENT_QUOTES)
               . "</td>";
        }

        // 10) Action (edit/delete icons)
        echo "<td>
                <a href=\"javascript:editClinical('{$modeLower}', {$id})\" 
                   class=\"fa fa-edit text-primary\"
                   title=\"Edit\"></a>
                &nbsp;&nbsp;
                <a href=\"javascript:deleteClinical('{$modeLower}', {$id})\" 
                   class=\"fa fa-trash text-danger\"
                   title=\"Delete\"></a>
              </td>";

        // 2) Registration Number (patient_id)
        echo "<td>" . htmlspecialchars($row['patient_id'], ENT_QUOTES) . "</td>";

        // 3) Treatment Type (Medicines/Investigations/Procedures)
        echo "<td>" . htmlspecialchars($row['treatment_type'], ENT_QUOTES) . "</td>";

        // 4) Details (item_name)
        echo "<td>" . htmlspecialchars($row['item_name'], ENT_QUOTES) . "</td>";

        // 5) Prescribed By
        echo "<td>" . htmlspecialchars($row['prescribed_by'], ENT_QUOTES) . "</td>";

        // 6) Performed By
        echo "<td>" . htmlspecialchars($row['performed_by'] ?? '', ENT_QUOTES) . "</td>";

        // 7) Performed On
        echo "<td>" . htmlspecialchars($row['performed_on'], ENT_QUOTES) . "</td>";

        // 8) Status
        echo "<td>" . htmlspecialchars($row['status'], ENT_QUOTES) . "</td>";

        // 9) Remarks
        echo "<td>" . htmlspecialchars($row['remarks'], ENT_QUOTES) . "</td>";

        echo "</tr>";
        $i++;
    }
    ?>
  </tbody>
</table>
