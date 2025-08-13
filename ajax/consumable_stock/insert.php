<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once("../../config/functions.php");
session_start();

$SessionUserId = $_SESSION['security_id'] ?? '';
$SessionOrgId  = $_SESSION['org_id'] ?? '';

// POST inputs
$id                 = $_POST['id'] ?? ''; // item_used_id (only for update)
$item_type_id       = $_POST['item_type_value'] ?? '';
$item_name_id       = $_POST['item_type_name'] ?? '';
$ward_id            = $_POST['ward'] ?? '';
$quantity           = $_POST['quantity'] ?? 0;
$used_on            = $_POST['date'] ?? date("Y-m-d");
$org_id             = $SessionOrgId; // force from session
$created_on         = date("Y-m-d H:i:s");
$modified_on        = date("Y-m-d H:i:s");

// Validate quantity
if (!is_numeric($quantity) || $quantity <= 0) {
    echo "Invalid quantity";
    exit;
}



// Step 1: Fetch current stock
$stockQuery = "
    SELECT id, available_quantity,used_quantity 
    FROM consumables_stock 
    WHERE item_type_id = '$item_type_id' 
      AND item_name_id = '$item_name_id' 
      AND org_id = '$org_id' 
      AND status = '1'
    LIMIT 1";

$stockResult = mysqli_query($conn, $stockQuery);

if (mysqli_num_rows($stockResult) > 0) {
    $stock = mysqli_fetch_assoc($stockResult);
    $stock_id = $stock['id'];
    $available_quantity = $stock['available_quantity'];
    $used_quantity = $stock['used_quantity'];
    if ((float)$quantity > (float)$available_quantity){
        echo "77|Quantity Exceeded. You only have {$available_quantity} available.";
        exit;
    }

    // === UPDATE MODE ===
    if (!empty($id)) {
        $getOldQuery = "SELECT quantity_used FROM inp_consumables_used WHERE item_used_id = '$id' AND status1 = '1'";
        $oldResult = mysqli_query($conn, $getOldQuery);
        $oldRow = mysqli_fetch_assoc($oldResult);
        $old_quantity = $oldRow['quantity_used'] ?? 0;

        $diff = $quantity - $old_quantity;

        if ($diff > 0 && $diff > $available_quantity) {
            echo "Not enough stock to increase quantity.";
            exit;
        }

        $updateQuery = "
            UPDATE inp_consumables_used SET 
                used_on = '$used_on',
                ward_id = '$ward_id',
                item_type_id = '$item_type_id',
                item_name_id = '$item_name_id',
                quantity_used = '$quantity',
                modified_on = '$modified_on',
                modified_by = '$SessionUserId'
            WHERE item_used_id = '$id'
        ";

        if (mysqli_query($conn, $updateQuery)) {
          $fed_quantity = (float)$used_quantity - (float)$old_quantity + (float)$quantity;


            $updateStock = "
                UPDATE consumables_stock 
                SET available_quantity = available_quantity - ($diff),
                    used_quantity = '$fed_quantity',
                    modified_on = '$modified_on',
                    modified_by = '$SessionUserId'
                WHERE id = '$stock_id'
            ";
            if (mysqli_query($conn, $updateStock)) {
                echo 2; // Updated successfully
            } else {
                echo "Stock update failed.";
            }
        } else {
            echo "Update failed.";
        }

    } else {
        // === INSERT MODE ===
        if ($quantity > $available_quantity) {
            echo "Not enough stock to issue.";
            exit;
        }


        $insertQuery = "
            INSERT INTO inp_consumables_used (
                used_on,
                ward_id,
                item_type_id,
                item_name_id,
                quantity_used,
                status1,
                created_on,
                modified_on,
                created_by,
                modified_by,
                org_id
            ) VALUES (
                '$used_on',
                '$ward_id',
                '$item_type_id',
                '$item_name_id',
                '$quantity',
                '1',
                '$created_on',
                '$modified_on',
                '$SessionUserId',
                '$SessionUserId',
                '$org_id'
            )
        ";

        if (mysqli_query($conn, $insertQuery)) {
            $fed_quantity = (float)$used_quantity + (float)$quantity;


            $updateStockQuery = "
                UPDATE consumables_stock 
                SET available_quantity = available_quantity - $quantity,
                    used_quantity = '$fed_quantity',
                    modified_by = '$SessionUserId',
                    modified_on = '$modified_on'
                WHERE id = '$stock_id'
            ";

            if (mysqli_query($conn, $updateStockQuery)) {
                echo 1; // Inserted successfully
            } else {
                echo "Stock deduction failed.";
            }
        } else {
            echo "Insert failed.";
        }
    }

} else {
    echo "Stock not found.";
}
