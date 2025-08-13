<?php

require_once("../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];

function getAppointmentsByYear($conn, $year) {
  $appointments = array(); 
  $getAppoint1 = mysqli_query($conn, "SELECT appoint_date FROM appointment_online WHERE  YEAR(appoint_date) = '$year' AND appoint_status='1'");
  while ($resAppoint1 = mysqli_fetch_object($getAppoint1)) {
      $shortMonth = date("M", strtotime($resAppoint1->appoint_date));
      $appointments[] = $shortMonth; 
  }

  $getAppoint2 = mysqli_query($conn, "SELECT appoint_date FROM appointment_existing WHERE  YEAR(appoint_date) = '$year' AND org_id='$SessionOrgId' AND appoint_status='1'");
  while ($resAppoint2 = mysqli_fetch_object($getAppoint2)) {
      $shortMonth = date("M", strtotime($resAppoint2->appoint_date));
      $appointments[] = $shortMonth;
  }

  $allShortMonths = array('Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');

  $monthYearCountArray = array_count_values($appointments);

  foreach ($allShortMonths as $shortMonth) {
      if (!isset($monthYearCountArray[$shortMonth])) {
          $monthYearCountArray[$shortMonth] = 0;
      }
  }

  $sortedMonthYearCountArray = array();
  foreach ($allShortMonths as $shortMonth) {
      $sortedMonthYearCountArray[$shortMonth] = $monthYearCountArray[$shortMonth];
  }

  $shortMonths = array_keys($sortedMonthYearCountArray);
  $countData = array_values($sortedMonthYearCountArray);

  return array('shortMonths' => $shortMonths, 'countData' => $countData);
}

$year = isset($_POST['year']) ? intval($_POST['year']) : date('Y'); // Default to the current year
$dataForYear = getAppointmentsByYear($conn, $year);

$jsonShortMonths = json_encode($dataForYear['shortMonths']);
$jsonCountData = json_encode($dataForYear['countData']);

// echo $jsonShortMonths;
// echo $jsonCountData;

$countyear = array(
    'month' => $jsonShortMonths,
    'year' => $jsonCountData
);
echo json_encode($countyear);

?>