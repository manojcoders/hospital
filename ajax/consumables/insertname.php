<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionOrgId  = $_SESSION['org_id'];

// Getting POST values
$item_name_id     = $_POST['item_name_id'] ?? '';
$item_type_id     = escape($_POST['item_type_id_name'] ?? ''); // matches HTML field
$item_name        = escape($_POST['item_name'] ?? '');
$org_id           = $_POST['org_id'] ?? '';

// Check required fields
if ($item_type_id == '' || $org_id == '') {
    echo 0; // missing fields
    exit;
}

// Org-level filter
$addorgid = "AND org_id = '$SessionOrgId'";
if ($SessionUserId == "1") {
    $addorgid = "AND org_id = '$org_id'";
}

// Check for duplicates
$checkQuery = "
    SELECT item_name_id 
    FROM consumables_item_names 
    WHERE item_type_id = '$item_type_id' 
      AND item_name = '$item_name' 
      AND status = '1' 
      $addorgid
";

if ($item_name_id != '') {
    $checkQuery .= " AND item_name_id != '$item_name_id'";
}

$checkResult = mysqli_query($conn, $checkQuery);

// SQL debug
if (!$checkResult) {
    echo "SQL Error: " . mysqli_error($conn);
    echo "<br>Query: " . $checkQuery;
    exit;
}

// Duplicate found
if (mysqli_num_rows($checkResult) > 0) {
    echo 3;
    exit;
}

$currentTime = date("Y-m-d H:i:s");

if ($item_name_id == '') {
    // INSERT
    $created_by = $SessionUserId;
    $status     = '1';

    $insertQuery = "
        INSERT INTO consumables_item_names 
        (item_type_id, item_name, status, created_on, created_by, org_id)
        VALUES 
        ('$item_type_id', '$item_name', '$status', '$currentTime', '$created_by', '$org_id')
    ";

    $insertResult = mysqli_query($conn, $insertQuery);

    echo $insertResult ? 1 : "Insert Error: " . mysqli_error($conn);

} else {
    // UPDATE
    $modified_by = $SessionUserId;

    $updateQuery = "
        UPDATE consumables_item_names
        SET item_type_id = '$item_type_id', 
            item_name    = '$item_name',
            org_id       = '$org_id', 
            modified_by  = '$modified_by'
        WHERE item_name_id = '$item_name_id'
    ";

    $updateResult = mysqli_query($conn, $updateQuery);

    echo $updateResult ? 2 : "Update Error: " . mysqli_error($conn);
}
?>
