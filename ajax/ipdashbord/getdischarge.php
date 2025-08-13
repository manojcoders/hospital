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

$adminQry = " AND d.org_id='$SessionOrgId'";
$adminQry1 = " AND org_id='$SessionOrgId'";
if ($SessionUserId == "1") {
  $adminQry = "";
  $adminQry1 = "";
}

$debugQuery = "SELECT p.*,d.* ,r.ward_name 
    FROM inp_discharge d LEFT JOIN inp_patient_registration p ON d.application_id=p.appointment_id
    LEFT JOIN inp_room_allocation r ON d.application_id = r.application_id
    WHERE p.status1 = '1' 
      AND DATE(d.discharge_date) = '$date' 
      $adminQry";
error_log("Executing query: " . $debugQuery);

$FinalData = [];
$qryOnline = mysqli_query($conn, $debugQuery) or die(mysqli_error($conn));

while ($resOnline = mysqli_fetch_object($qryOnline)) {
  $FinalData[] = $resOnline;
}

error_log("Found " . count($FinalData) . " records");

if (count($FinalData) === 0) {
  echo '<tr><td colspan="6" class="text-center">No Discharge found</td></tr>';
  exit;
}

foreach ($FinalData as $i => $resappointment) {
  $sno = $i + 1;
  $patient_id = $resappointment->patient_id;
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

$admission_ts = strtotime($resappointment->admission_date);
                $pdd_ts = strtotime($resappointment->discharge_date);
                $los = 0;
                if ($admission_ts && $pdd_ts && $pdd_ts > $admission_ts) {
                    $los = floor(($pdd_ts - $admission_ts) / (60 * 60 * 24));
                }
                

 echo '<tr>
  <td>' . $sno . '</td>
   <td>' . htmlspecialchars($appointRegisterId) . '</td>
     <td>' . htmlspecialchars($appointment_name) . '</td>
  <td>' . htmlspecialchars($cat) . '</td>
    <td>' . htmlspecialchars('F-'.$floor.'/'.$ward_name.'/R-'.$room.'/B-'.$bed) . '</td>
  <td>' . htmlspecialchars($los) . '</td>
</tr>';

}
?>
