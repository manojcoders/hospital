<?php
    require_once("../../config/functions.php");
    $SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];

    function generateNextID($conn, $SessionOrgId, $SessionUserId, $currentDate){
        $sql = "SELECT COUNT(*) FROM (
            SELECT appoint_id FROM appointment_online WHERE appoint_date='$currentDate' AND org_id='$SessionOrgId'
            UNION ALL
            SELECT appoint_id FROM appointment_existing WHERE appoint_date='$currentDate' AND org_id='$SessionOrgId'
        ) AS combined_table";

    

        $combinedQuery = mysqli_query($conn, $sql) or die(mysqli_error($conn));
        $resDateForPatientId = mysqli_fetch_array($combinedQuery);
        $count = $resDateForPatientId[0];

        $result = $count + 1;

        $today = date('d-m-Y');
        $dateComponents = explode('-', $today);
        $date = $dateComponents[0];
        $month = $dateComponents[1];
        $year = $dateComponents[2];
        $patient = 'A';
        $id = $patient . $year . $month . $date . str_pad($result, 4, '0', STR_PAD_LEFT);

        return $id;

    }

    $id = generateNextID($conn, $SessionOrgId, $SessionUserId, $currentDate);
    if ($SessionUserId == "1") {
        $id = "";
    }

echo json_encode($id);
?>