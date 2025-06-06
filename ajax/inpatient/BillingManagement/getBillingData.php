<?php
require_once("../../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>

<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th>S.No</th>
            <?php if ($SessionUserId == "1") { ?>
                <th>Organization</th>
            <?php } ?>
            <th>Action</th>
            <th>Bill No</th>
            <th>Patient ID</th>
            <th>Application ID</th>
            <th>Bill Category</th>
            <th>Total Amount</th>
            <th>Discount</th>
            <!-- <th>Additional Charges</th> -->
            <th>Net Amount</th>
            <th>Paid</th>
            <th>Pending</th>
            <th>Payment Mode</th>
            <th>Status</th>
            <th>Billing Date</th>
            <th>Billing Note</th>
        </tr>
    </thead>
    <tbody class="text-center">

<?php
$query = "SELECT * FROM inp_billing ";
if ($SessionUserId != "1") {
    $query .= "WHERE org_id = '$SessionOrgId'";
}
$query .= " ORDER BY billing_id DESC";

$getBilling = mysqli_query($conn, $query) or die(mysqli_error($conn));
$i = 1;

while ($res = mysqli_fetch_object($getBilling)) {
?>
    <tr>
        <td><?= $i++; ?></td>
        <?php if ($SessionUserId == "1") { ?>
            <td><?= getUserNameByOrgId($conn, $res->org_id); ?></td>
        <?php } ?>
        <td>
            <a href="#" class="has-icon me-3" onclick="editBilling(`<?= $res->billing_id ?>`,
                                                                    `<?= $res->patient_id ?>`,
                                                                     `<?= $res->application_id ?>`, 
                                                                     `<?= $res->bill_category ?>`, 
                                                                     `<?= $res->total_amount ?>`, 
                                                                     `<?= $res->discount_amount ?>`,
                                                                     `<?= $res->paid_amount ?>`, 
                                                                     `<?= $res->additional_charges ?>`, 
                                                                     `<?= $res->pending_amount ?>`, 
                                                                     `<?= $res->tax_amount ?>`, 
                                                                     `<?= $res->net_amount ?>`, 
                                                                     `<?= $res->payment_mode ?>`, 
                                                                     `<?= htmlspecialchars($res->billing_note, ENT_QUOTES) ?>`, 
                                                                     `<?= $res->bill_number ?>` )"><i class="fa fa-edit fa-lg"></i></a>
            <a href="#" class="text-danger has-icon" style="cursor:pointer;" onclick="deleteBilling('<?= $res->billing_id ?>')"><i class="fa fa-trash fa-lg"></i></a>
        </td>
        <td><?= $res->bill_number ?></td>
        <td><?= $res->patient_id ?></td>
        <td><?= $res->application_id ?></td>
        <td><?= $res->bill_category ?></td>
        <td><?= $res->total_amount ?></td>
        <td><?= $res->discount_amount ?></td>
        <!-- <td><?= $res->additional_charges ?></td> -->
        <td><?= $res->net_amount ?></td>
        <td><?= $res->paid_amount ?></td>
        <td><?= $res->balance_amount ?></td>
        <td><?= $res->payment_mode ?></td>
        <td><?= $res->payment_status ?></td>
        <td><?= $res->billing_date ?></td>
        <td><?= $res->billing_note ?></td>
    </tr>
<?php } ?>

    </tbody>
</table>
