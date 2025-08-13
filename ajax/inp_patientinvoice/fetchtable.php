<?php
require_once("../../config/functions.php");

// Connect to DB (assuming $conn is defined in config/functions.php)
// If not, define here:

            $id = $_POST['appoint_register_id'];
            $id2 = $_POST['appoint_unicode'];
            $org_id = $_POST['org_id'];


$sql = "SELECT * FROM inp_billing 
        WHERE patient_id = '$id2' 
        AND application_id = '$id' 
        AND status1 = '1'And org_id='$org_id' ";

$items_result = mysqli_query($conn,$sql);

// Initialize totals


// Prepare rows
$rows = "";
if ($items_result && mysqli_num_rows($items_result) > 0) {
    $sno = 1;
    while ($row = mysqli_fetch_object($items_result)) {
        $rows .= "<tr>";
        $rows .= "<td>{$sno}</td>";
        $rows .= "<td>{$row->bill_category}</td>";
        $rows .= "<td>" . number_format($row->total_amount, 2) . "</td>";
        $rows .= "<td>" . number_format($row->tax_amount, 2) . "</td>";
        $rows .= "<td>" . number_format($row->net_amount, 2) . "</td>";
        $rows .= "</tr>";

        // Calculate totals
        $total_amount = (float) $row->total_amount;
        $tax_amount = (float) $row->tax_amount;
        $net_amount = (float) $row->net_amount;
        $discount_amount = (float) $row->discount_amount;
        $paid = (float) $row->paid_amount;
        $balance = (float) $row->balance_amount;

        // ✅ Accumulate totals
        $subtotal += $total_amount;
        $discount += $discount_amount;
        $final_amount += $net_amount;
        $paid_amount += $paid;
        $balance_amount += $balance;

        $sno++;
    }
}
 else {
    $rows = "<tr><td colspan='5'>No items found</td></tr>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Invoice</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #fff; margin: 0; padding: 0; }
        .container { width: 80%; max-width: 670px; margin: 20px auto; padding: 10px; box-sizing: border-box; }
        .invoice-table { border-collapse: collapse; width: 100%; table-layout: fixed; margin-bottom: 20px; }
        .invoice-table, .invoice-table th, .invoice-table td { border: 2px solid #000; }
        .invoice-table th, .invoice-table td { padding: 10px; text-align: left; vertical-align: top; }
        .summary-container { display: flex; justify-content: space-between; margin-top: 10px; }
        .empty-block { 
    flex: 1; 
    border: 2px solid #000; 
    min-height: 200px; 
    margin-right: 10px; 
    padding: 10px; 
    display: flex; 
    justify-content: center; 
    align-items: center; 
    text-align: center;
}

        .summary-table { border-collapse: collapse; width: 200px; }
        .summary-table td { border: 2px solid #000; padding: 8px; text-align: left; }
        .declaration { border: 2px solid #000; padding: 10px; margin-top: 20px; }
        h2, h4 { text-align: center; margin: 10px 0; }
        #amount-in-words { font-weight: bold; margin-top: 10px; }
    </style>
</head>
<body>
    
    <div class="container">
        <h2>Patient Invoice</h2>
        
       
        <table class="table invoice-table">
            <thead>
                <tr>
                    <th style="width: 7%;font-size:12px">S.No</th>
                    <th style="width: 40%;font-size:12px">Description (Category)</th>
                    <th style="width: 15%;font-size:12px">Total Amount</th>
                    <th style="width: 15%;font-size:12px">GST</th>
                    <th style="width: 15%;font-size:12px">Net Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php echo $rows; ?>
            </tbody>
        </table>
        

        <div class="summary-container">
    <div class="empty-block">
        <div style="font-size:14px; line-height:1.4;">
            <strong>Amount in Words:</strong><br>
            <?php echo strtoupper(convertNumber(round($final_amount))) ; ?>

        </div>
    </div>
    <table class="table summary-table">
        <tr><td>Subtotal</td><td><?php echo number_format($subtotal, 2); ?></td></tr>
        <tr><td>Discount</td><td><?php echo number_format($discount, 2); ?></td></tr>
        <tr><td>Final Amount</td><td><?php echo number_format($final_amount, 2); ?></td></tr>
        <tr><td>Amount Paid</td><td><?php echo number_format($paid_amount, 2); ?></td></tr>
        <tr><td>Balance</td><td><?php echo number_format($balance_amount, 2); ?></td></tr>
    </table>
</div>


        
        

        <div class="declaration">
            <strong>Declaration:</strong> I hereby declare that the above information is true and correct to the best of my knowledge.
        </div>
    </div>

</body>
</html>



