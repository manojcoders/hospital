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

$adminQry = " AND p.org_id='$SessionOrgId'";
$adminQry1 = " AND org_id='$SessionOrgId'";
if ($SessionUserId == "1") {
  $adminQry = "";
   $adminQry1 = "";
}

$date = $_POST["add_date"] ?? '';
$debugQuery = "
SELECT 
    p.patient_id AS p_patient_id,
    p.full_name,
    p.patient_category,
    p.appointment_id,
    p.patient_registration_id,
    p.org_id,
    p.admission_date,
    r.ward_name,
    r.bed_id
FROM inp_patient_registration p
LEFT JOIN (
    SELECT r1.*
    FROM inp_room_allocation r1
    INNER JOIN (
        SELECT application_id, MAX(created_at) AS max_created
        FROM inp_room_allocation
        GROUP BY application_id
    ) r2 ON r1.application_id = r2.application_id AND r1.created_at = r2.max_created
) r ON p.appointment_id = r.application_id
WHERE p.status1 = '1'
";

if (!empty($date)) {
    $debugQuery .= " AND DATE(p.admission_date) = '$date'";
}

$debugQuery .= $adminQry;

// Proceed with executing $debugQuery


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

  $appointment_name = $resappointment->full_name;
  $appointRegisterId = $resappointment->appointment_id;
  $appointid = $resappointment->patient_registration_id;
  $orgid = $resappointment->org_id;
$category= mysqli_query($conn,"SELECT category_name FROM inp_category WHERE status1='1' ANd category_id='$resappointment->patient_category' $adminQry1");
if (!$category) {
    error_log("Ward Query Failed: " . mysqli_error($conn)); 
    $cat = 'N/A';
} else {
    $rescat = mysqli_fetch_object($category);
    $cat = $rescat->category_name ?? 'N/A';
}

 $getward = mysqli_query($conn, "SELECT ward_name FROM inp_wards WHERE status='1' AND ward_id='$resappointment->ward_name' $adminQry1");
 $getroom = mysqli_query($conn, "SELECT * FROM inp_beds WHERE status='1' AND bed_id='$resappointment->bed_id' $adminQry1");

$floor = $bed = $room = 'N/A';

if ($getroom && mysqli_num_rows($getroom) > 0) {
    $resroom = mysqli_fetch_object($getroom); 
    $floor = $resroom->floor_number ?? 'N/A';
    $bed   = $resroom->bed_number ?? 'N/A';
    $room  = $resroom->room_number ?? 'N/A';
}

if (!$getward) {
    error_log("Ward Query Failed: " . mysqli_error($conn)); 
    $ward_name = 'N/A';
} else {
    $resward = mysqli_fetch_object($getward);
    $ward_name = $resward->ward_name ?? 'N/A';
}


  echo '<tr class="clickable-row" 
            data-appoint-register-id="' . $appointRegisterId . '" 
            data-org-id="' . $orgid . '" 
            data-appoint-id="' . $appointid . '">
          <td>' . $sno . '</td>
          <td>' . htmlspecialchars($patient_id) . '</td>
           <td>' . htmlspecialchars($appointRegisterId) . '</td>
           <td>' . htmlspecialchars($appointment_name) . '</td>
          <td>' . htmlspecialchars($cat) . '</td>
          <td>' . htmlspecialchars('F-'.$floor.'/'.$ward_name.'/R-'.$room.'/B-'.$bed) . '</td>
      </tr>';
}
?>
