<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

function getInpatientsByYear($conn, $year, $orgId) {
    $admissions = array();
    $query = "SELECT admission_date FROM inp_patient_registration 
              WHERE YEAR(admission_date) = '$year' 
              AND org_id = '$orgId' 
              AND status1 = '1' 
              ";

    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_object($result)) {
        $shortMonth = date("M", strtotime($row->admission_date));
        $admissions[] = $shortMonth;
    }

    $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    $countArray = array_count_values($admissions);

    foreach ($months as $m) {
        if (!isset($countArray[$m])) {
            $countArray[$m] = 0;
        }
    }

    $sortedCounts = [];
    foreach ($months as $m) {
        $sortedCounts[$m] = $countArray[$m];
    }

    return [
        'shortMonths' => array_keys($sortedCounts),
        'countData' => array_values($sortedCounts)
    ];
}

$year = isset($_POST['year']) ? intval($_POST['year']) : date('Y');
$data = getInpatientsByYear($conn, $year, $SessionOrgId);
echo json_encode([
    'month' => $data['shortMonths'],
    'year' => $data['countData']
]);


?>