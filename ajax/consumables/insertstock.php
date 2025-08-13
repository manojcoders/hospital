<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once("../../config/functions.php");
session_start();

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id'] ?? '';

$id                = $_POST['id'] ?? '';
$item_type_id      = escape($_POST['item_type_value'] ?? '');
$item_name_id      = escape($_POST['item_type_name'] ?? '');
$inducted_quantity = escape($_POST['inducted_quatity'] ?? '');
$org_id            = $_POST['org_id'] ?? '';

if ($item_type_id === '' || $item_name_id === '' || $inducted_quantity === '' || $org_id === '') {
    echo 0; // Missing required fields
    exit;
}

$orgFilter = "AND org_id = '$SessionOrgId'";
if ($SessionUserId == "1") {
    $orgFilter = "AND org_id = '$org_id'";
}

$currentTime = date("Y-m-d H:i:s");

$checkQuery = "
    SELECT id, inducted_quatity, available_quantity
    FROM consumables_stock 
    WHERE item_type_id = '$item_type_id'
      AND item_name_id = '$item_name_id'
      AND status = '1'
      $orgFilter
";

if ($id !== '') {
    $checkQuery .= " AND id != '$id'";
}

$checkResult = mysqli_query($conn, $checkQuery);

if (!$checkResult) {
    echo "SQL Error: " . mysqli_error($conn);
    exit;
}

$created_by = $SessionUserId;
$modified_by = $SessionUserId;

if ($id === '') {
    if (mysqli_num_rows($checkResult) > 0) {
        // Record exists → update quantities
        $row = mysqli_fetch_assoc($checkResult);
        $id = $row['id'];

        $newInducted  = $row['inducted_quatity'] + $inducted_quantity;
        $newAvailable = $row['available_quantity'] + $inducted_quantity;

        $updateStock = "
            UPDATE consumables_stock
            SET inducted_quatity = '$newInducted',
                available_quantity = '$newAvailable',
                modified_by = '$modified_by',
                modified_on = '$currentTime'
            WHERE id = '$id'
        ";
        $updateResult = mysqli_query($conn, $updateStock);
        if (!$updateResult) {
            echo "Update Error: " . mysqli_error($conn);
            exit;
        }

        // Insert stock_items log
        $insertItemLog = "
            INSERT INTO consumables_stock_items
            (consumables_stock_id, item_type_id, item_name_id, inducted_quantity, status, created_on, created_by, org_id)
            VALUES
            ('$id', '$item_type_id', '$item_name_id', '$inducted_quantity', '1', '$currentTime', '$created_by', '$org_id')
        ";
        mysqli_query($conn, $insertItemLog);

        echo 1;
    } else {
        // Insert into consumables_stock
        $insertStock = "
            INSERT INTO consumables_stock
            (item_type_id, item_name_id, inducted_quatity, available_quantity, status, created_on, created_by, org_id)
            VALUES
            ('$item_type_id', '$item_name_id', '$inducted_quantity', '$inducted_quantity', '1', '$currentTime', '$created_by', '$org_id')
        ";
        $insertResult = mysqli_query($conn, $insertStock);
        if ($insertResult) {
            $newStockId = mysqli_insert_id($conn);

            // Insert into consumables_stock_items
            $insertItemLog = "
                INSERT INTO consumables_stock_items
                (consumables_stock_id, item_type_id, item_name_id, inducted_quantity, status, created_on, created_by, org_id)
                VALUES
                ('$newStockId', '$item_type_id', '$item_name_id', '$inducted_quantity', '1', '$currentTime', '$created_by', '$org_id')
            ";
            mysqli_query($conn, $insertItemLog);

            echo 1;
        } else {
            echo "Insert Error: " . mysqli_error($conn);
        }
    }

} else {
    // Update existing record by ID
    $updateStock = "
        UPDATE consumables_stock
        SET item_type_id     = '$item_type_id',
            item_name_id     = '$item_name_id',
            inducted_quatity = '$inducted_quantity',
            available_quantity = '$inducted_quantity',
            org_id           = '$org_id',
            modified_by      = '$modified_by',
            modified_on      = '$currentTime'
        WHERE id = '$id'
    ";
    $updateResult = mysqli_query($conn, $updateStock);
    if (!$updateResult) {
        echo "Update Error: " . mysqli_error($conn);
        exit;
    }

    // Insert or Update item log (assumption: log per update is okay)
    $insertItemLog = "
        INSERT INTO consumables_stock_items
        (consumables_stock_id, item_type_id, item_name_id, inducted_quantity, status, created_on, modified_on, created_by, modified_by, org_id)
        VALUES
        ('$id', '$item_type_id', '$item_name_id', '$inducted_quantity', '1', '$currentTime', '$currentTime', '$created_by', '$modified_by', '$org_id')
    ";
    mysqli_query($conn, $insertItemLog);

    echo 2;
}
?>
