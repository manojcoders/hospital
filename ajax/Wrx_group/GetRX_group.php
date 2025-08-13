<?php
require_once "../../config/config.php";

// $id=$_SESSION['dept_id'];

// $dept=$_POST['department'];

$result=[];
$rx_id=$_POST['rx_group_id'];

$getrx=mysqli_query($conn, "SELECT rx_group_id,rx_group_name FROM rx_names WHERE status='1'") or die(mysqli_error($conn));
while($resgroup=mysqli_fetch_object($getrx)){

    $result[]=$resgroup;  



}
echo json_encode($result);
?>