<?php
session_start();
require_once('../../config/functions.php');

error_log("Received date: " . ($_POST["add_date"] ?? 'NULL'));
error_log("Session OrgId: " . ($_SESSION['org_id'] ?? 'NULL'));

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionRoleId = $_SESSION['role_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id'] ?? '';

$date = $_POST["add_date"] ?? '';
error_log("Using date in query: " . $date);

$adminQry  = " AND p.org_id='$SessionOrgId'";
$adminQry1 = " AND b.org_id = '$SessionOrgId'";
if ($SessionUserId == "1") {
    $adminQry = "";
    $adminQry1 = "";
}

$debugQuery = "
SELECT 
    p.patient_id AS p_patient_id,
    p.full_name,
    ra.ward_type,
    p.appointment_id,
    p.patient_registration_id,
    p.org_id,
    p.admission_date,
    f.floor_name,
    w.ward_name,
    rt.room_type_name,
    rn.room_no_name,
    bt.bed_type_name,
    bn.bed_no_name
FROM inp_patient_registration p
LEFT JOIN (
    SELECT *
    FROM inp_room_allocation ra1
    WHERE ra1.status1 = '1'
    AND ra1.created_at = (
        SELECT MAX(created_at)
        FROM inp_room_allocation
        WHERE application_id = ra1.application_id AND status1 = '1'
    )
) ra ON p.appointment_id = ra.application_id
LEFT JOIN inp_beds b 
    ON ra.bed_id = b.bed_id AND b.status = '1' $adminQry1
LEFT JOIN inp_floor f 
    ON b.floor_id = f.floor_id AND f.status = '1' $adminQry1
LEFT JOIN inp_wards w 
    ON b.ward_id = w.ward_id AND w.status = '1' $adminQry1
LEFT JOIN inp_room_types rt 
    ON b.room_type_id = rt.room_type_id AND rt.status = '1' $adminQry1
LEFT JOIN inp_room_no rn 
    ON b.room_no_id = rn.room_no_id AND rn.status = '1' $adminQry1
LEFT JOIN inp_bed_type bt 
    ON b.bed_type_id = bt.bed_type_id AND bt.status = '1' $adminQry1
LEFT JOIN inp_bed_no bn 
    ON b.bed_no_id = bn.bed_no_id AND bn.status = '1' $adminQry1
WHERE p.status1 = '1' AND p.admission_status = 'Admitted'
";


if (!empty($date)) {
    $debugQuery .= " AND DATE(p.admission_date) = '$date'";
}

$debugQuery .= $adminQry;

error_log("Executing query: " . $debugQuery);

$FinalData = [];
$qryOnline = mysqli_query($conn, $debugQuery) or die(mysqli_error($conn));

while ($resOnline = mysqli_fetch_object($qryOnline)) {
    $FinalData[] = $resOnline;
}

error_log("Found " . count($FinalData) . " records");

if (count($FinalData) === 0) {
    echo '<tr><td colspan="6" class="text-center">No Admission found</td></tr>';
    exit;
}

foreach ($FinalData as $i => $resappointment) {
    $sno = $i + 1;
    $patient_id = $resappointment->p_patient_id ?? 'N/A';
    $appointment_name = $resappointment->full_name ?? 'N/A';
    $appointRegisterId = $resappointment->appointment_id ?? 'N/A';
    $appointid = $resappointment->patient_registration_id ?? 'N/A';
    $orgid = $resappointment->org_id ?? 'N/A';

    echo '<tr class="clickable-row" 
            data-appoint-register-id="' . $appointRegisterId . '" 
            data-org-id="' . $orgid . '" 
            data-appoint-id="' . $appointid . '">
        <td>' . $sno . '</td>
        <td>' . htmlspecialchars($patient_id) . '</td>
        <td>' . htmlspecialchars($appointRegisterId) . '</td>
        <td>' . htmlspecialchars($appointment_name) . '</td>
        <td>' . htmlspecialchars($resappointment->ward_type ?? 'N/A') . '</td>
        <td>' . htmlspecialchars(
            ($resappointment->floor_name ?? 'N/A') . 
            ' / ' . ($resappointment->ward_name ?? 'N/A') . 
            ' / ' . ($resappointment->room_type_name ?? 'N/A') . 
            ' / ' . ($resappointment->room_no_name ?? 'N/A') . 
            ' / ' . ($resappointment->bed_type_name ?? 'N/A') . 
            ' / ' . ($resappointment->bed_no_name ?? 'N/A')
        ) . '</td>
    </tr>';
}
?>
