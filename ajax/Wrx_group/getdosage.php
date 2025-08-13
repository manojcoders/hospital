<?php
require_once "../../config/config.php";

// $id=$_SESSION['dept_id'];

// $dept=$_POST['department'];

$result=[];
$rx_id=$_POST['rx_id'];

$getrx=mysqli_query($conn, "SELECT rx_id, rx_groups FROM in_time_period WHERE status='1'") or die(mysqli_error($conn));
while($resgroup=mysqli_fetch_object($getrx)){

    $result[]=$resgroup;  



}
echo json_encode($result);
?>


