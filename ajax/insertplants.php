<?php
require_once "../config/config.php";


$name= ($_POST['name']);

echo "Data inserted successfully.";

$qry = mysqli_query($conn,"INSERT INTO plants (plant_name,create_date_time,created_by,last_modify_by) VALUES ('$plant','2023-03-15 13:04:55','1','1')") or die(mysql_error($conn));

?>
