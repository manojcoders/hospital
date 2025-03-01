<?php
require_once("../config/functions.php");

$SessionUserId = $_POST['security_id'];
$SessionRoleId = $_POST['role_id'];
$SessionOrgId = $_POST['org_id'];


$result = [];

function generateNextID($conn, $SessionOrgId, $currentDate)
{

        $getDateForPatientId = mysqli_query($conn, "SELECT COUNT(1) FROM doctors  WHERE doc_id  AND org_id='$SessionOrgId'") or die(mysqli_error($conn));

        $resDateForPatientId = mysqli_fetch_array($getDateForPatientId);
        $count = $resDateForPatientId[0];
    
        $result = $count + 1;

        $today = date('d-m-Y');
        $dateComponents = explode('-', $today);
        $date = $dateComponents[0];
        $month = $dateComponents[1];
        $year = $dateComponents[2];
        $patient = 'D';
        $id = $patient . $year . $month . $date . str_pad($result, 4, '0', STR_PAD_LEFT);

        return $id;

}
$id = generateNextID($conn, $SessionOrgId, $currentDate);

$data[] = array(
    "doctor_id" => $id
);
$result = array(
    'status' => "success",
    'message' => "Retrieving data for Doctors Ids.",
    'data' => $data
);

echo json_encode($result);

?>


