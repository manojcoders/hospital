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
            <th>Net Amount</th>
            <th>Paid</th>
            <th>Pending</th>
            <th>Payment Mode</th>
            <!-- <th>Status</th> -->
            <th>Billing Date</th>
            <th>Billing Note</th>
        </tr>
    </thead>
    <tbody class="text-center">

<?php
$query = "
    SELECT b.* 
    FROM inp_billing b
    INNER JOIN inp_patient_registration p 
        ON b.patient_id = p.patient_id 
        AND b.application_id = p.appointment_id
    WHERE b.status1 = '1'
      AND p.admission_status = 'Admitted'
";

if ($SessionUserId != "1") {
    $query .= " AND b.org_id = '$SessionOrgId' ";
}

$query .= " ORDER BY b.billing_id DESC";

$getBilling = mysqli_query($conn, $query) or die(mysqli_error($conn));
$i = 1;

while ($res = mysqli_fetch_object($getBilling)) {
?>

    <tr>
        <td><?= $i++; ?></td>
        <?php if ($SessionUserId == "1") { ?>
            <td><?= getUserNameByOrgId($conn, $res->org_id); ?></td>
        <?php } ?>
        <td class="text-center">
            <a href="javascript:void(0);" class="has-icon me-3" title="Edit Billing" 
               onclick="editBilling('<?= $res->billing_id ?>', '<?= $res->patient_id ?>', '<?= $res->application_id ?>', '<?= $res->bill_category ?>', '<?= $res->total_amount ?>', '<?= $res->discount_amount ?>', '<?= $res->paid_amount ?>', '<?= $res->additional_charges ?>', '<?= $res->balance_amount ?>', '<?= $res->tax_amount ?>', '<?= $res->net_amount ?>', '<?= $res->payment_mode ?>', '<?= addslashes($res->billing_note) ?>', '<?= $res->bill_number ?>')">
                <i class="fa fa-edit fa-lg"></i>
            </a>
            <a href="javascript:void(0);" class="text-danger has-icon" title="Delete Billing" 
               onclick="deleteBilling('<?= $res->billing_id ?>')">
                <i class="fa fa-trash fa-lg"></i>
            </a>
        </td>
        <td><?= $res->bill_number ?></td>
        <td><?= $res->patient_id ?></td>
        <td><?= $res->application_id ?></td>
        <td><?= $res->bill_category ?></td>
        <td>₹<?= number_format($res->total_amount, 2) ?></td>
        <td>₹<?= number_format($res->discount_amount, 2) ?></td>
        <td>₹<?= number_format($res->net_amount, 2) ?></td>
        <td>₹<?= number_format($res->paid_amount, 2) ?></td>
        <td>₹<?= number_format($res->balance_amount, 2) ?></td>
        <td><?= ucfirst($res->payment_mode) ?></td>
        <!-- <td>
            <span class="badge badge-<?= $res->payment_status == 'Paid' ? 'success' : 'warning' ?>">
                <?= $res->payment_status ?>
            </span>
        </td> -->
        <td><?= date('d-m-Y H:i', strtotime($res->billing_date)) ?></td>
        <td><?= $res->billing_note ?></td>
    </tr>
<?php } ?>

    </tbody>
</table>