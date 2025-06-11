<?php
require_once "../../config/functions.php";
header('Content-Type: application/json');

session_start();
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$bed_id = $_POST['bed_id'] ?? '';

$response = null;

if ($bed_id !== '') {
    $sql = mysqli_query($conn, 
        "SELECT * FROM inp_beds  
         WHERE bed_id = '$bed_id' 
           AND org_id = '$SessionOrgId' 
           AND status = '1' 
         ORDER BY bed_id"
    ) or die(mysqli_error($conn));

    if ($row = mysqli_fetch_assoc($sql)) {
        $ward_id = $row['ward_id'];
        $bed_type_id = $row['bed_type'];

        // Get ward_name
        $wardSql = mysqli_query($conn, 
            "SELECT ward_name FROM inp_wards 
             WHERE ward_id = '$ward_id' 
               AND org_id = '$SessionOrgId' 
               AND status = '1'"
        ) or die(mysqli_error($conn));

        if ($wardRow = mysqli_fetch_assoc($wardSql)) {
            $row['ward_name'] = $wardRow['ward_name'];
        }

        // Get bed_type_name
        $bedTypeSql = mysqli_query($conn, 
            "SELECT bed_type_name FROM inp_bed_type 
             WHERE bed_type_id = '$bed_type_id' 
               AND org_id = '$SessionOrgId' 
               AND status = '1'"
        ) or die(mysqli_error($conn));

        if ($bedTypeRow = mysqli_fetch_assoc($bedTypeSql)) {
            $row['bed_type_name'] = $bedTypeRow['bed_type_name'];
        }

        $response = $row;
    }
}

echo json_encode($response);
?>
