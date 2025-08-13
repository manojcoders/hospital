<?php
require_once "../../config/config.php";

// $id=$_SESSION['dept_id'];

// $dept=$_POST['department'];

$result=[];
$Timeslot_id = $_SESSION['doc_id'];
$getdepart=mysqli_query($conn, "SELECT  doc_registration_number,doctor_name FROM doctors WHERE status='1' AND org_id='$SessionOrgId' ORDER BY doc_id DESC") or die(mysqli_error($conn));
while($resMenus=mysqli_fetch_object($getdepart)){

    $result[]=$resMenus;  
}

echo json_encode($result);

?>