<?php
require_once("../config/config.php");

$menu_id = $_POST['menu_id'];

$qry_main = mysqli_query($conn, "SELECT * FROM meta WHERE status='1' and menu_id='$menu_id'") or die(mysqli_error($conn));
while($res = mysqli_fetch_object($qry_main)){
    $a[] = $res;
}
echo json_encode($a);


