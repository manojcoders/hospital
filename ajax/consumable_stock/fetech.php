<?php
require_once("../../config/functions.php");

$item_type_id = $_POST['item_type_id'] ?? '';
$item_name_id = $_POST['item_name_id'] ?? '';
$org_id       = $_POST['org_id'] ?? '';

$query = "SELECT available_quantity FROM consumables_stock 
          WHERE item_type_id = '$item_type_id' 
          AND item_name_id = '$item_name_id' 
          AND org_id = '$org_id' 
          AND status = '1' 
          LIMIT 1";

$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

echo $row['available_quantity'] ?? 0;
