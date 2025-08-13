<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = $_GET['orgId'] ?? $SessionOrgId;
$patId = $_GET['patId'] ?? '';
$appointId = $_GET['appId'] ?? '';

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

<style>
    body {
        margin: 0 auto;
        padding: 0;
        background: rgb(204, 204, 204);
    }

    page {
        background: white;
        display: block;
        margin: 0 auto;
        width: 21cm;
        /* height: 29.7cm; */
        height: auto;
        padding: 1cm;
        page-break-after: auto;
    }

    @media print {
        body, page {
            margin: 0;
            box-shadow: none;
        }
    }

    .address {
        font-size: 14px;
        position: relative;
        top: -15px;
        left: 185px;
        width: 300px;
    }

    #logo {
        position: relative;
        left: 50px;
    }

.salary-slip {
    display: flex;
    flex-direction: column;
    height:0%;
    justify-content: space-between;
}


    .empDetail {
        width: 100%;
        text-align: left;
        border: 0.1rem solid black;
        border-collapse: collapse;
        table-layout: fixed;
        flex-grow: 1;
        margin-bottom: 10px;
    }

    .companyName {
        text-align: center;
        font-size: 25px;
        font-weight: bold;
    }

    .table-border-right {
        border-right: 0.1rem solid black;
    }

    .myBackground {
        padding-top: 10px;
        text-align: left;
        border: 0.1rem solid black;
    }

    th, td {
        padding-left: 0.3rem;
        font-size: 15px;
    }

    tr {
        height: 24px;
    }

    h5, h6 {
        margin: 4px 0;
        font-size: 1rem;
    }

     body { font-family: Arial, sans-serif; background-color: #fff; margin: 0; padding: 0; }
        .container-fluid { padding: 10px; box-sizing: border-box; margin-top: 54px;}
        .invoice-table { border-collapse: collapse; width: 100%; table-layout: fixed; margin-bottom: 20px; }
        .invoice-table, .invoice-table th, .invoice-table td { border: 2px solid #000; }
        .invoice-table th, .invoice-table td { padding: 10px; text-align: left; vertical-align: top; }
        .summary-container { display: flex; justify-content: space-between; margin-top: 10px;min-height:150px !important; }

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
        .declaration { border: 2px solid #000; padding: 10px; margin-top: 400px; font-size: 15px;}
        h1 { text-align: center; margin: 10px;}
        #amount-in-words { font-weight: bold; margin-top: 10px; }

        .invoice-body {
    flex-grow: 1;
} 

</style>

<div id="htmlContent">
    <?php
    $qry = mysqli_query($conn, "SELECT * FROM organization WHERE org_id='$SessionOrgId'");
    $org = mysqli_fetch_assoc($qry);

    $getcategory = mysqli_query($conn, "SELECT * FROM inp_category WHERE status1='1' AND category_id='$respatientData->patient_category' AND org_id='$org_id'") or die(mysqli_error($conn));
    $rescategory = mysqli_fetch_object($getcategory);

    $registrationQuery = mysqli_query($conn, "
        SELECT * 
        FROM inp_patient_registration 
        WHERE status1 = '1' AND appointment_id = '$appointId'
    ");
    $registrationData = mysqli_fetch_assoc($registrationQuery);

    $patient_id = $registrationData['patient_id'] ?? '';

    $dischargeQuery = mysqli_query($conn, "
        SELECT * 
        FROM inp_discharge 
        WHERE patient_id = '$patient_id'
    ");

    $dischargeData = mysqli_fetch_assoc($dischargeQuery);

    $roomQuery = mysqli_query($conn, "
        SELECT * 
        FROM inp_room_allocation 
        WHERE application_id = '$appointId'
    ");
    $roomData = mysqli_fetch_assoc($roomQuery);

    $doctor_id = $registrationData['doctor_in_charge'] ?? '';
    $doctorQuery = mysqli_query($conn, "
        SELECT * 
        FROM doctors 
        WHERE doc_id = '$doctor_id'
    ");
    $doctorData = mysqli_fetch_assoc($doctorQuery);

    $ward_id = $roomData['ward_name'] ?? '';
    $wardQuery = mysqli_query($conn, "
        SELECT * 
        FROM inp_wards 
        WHERE ward_id = '$ward_id'
    ");
    $wardData = mysqli_fetch_assoc($wardQuery);

    $patient_id = $registrationData['patient_id'] ?? '';

    $procedureQuery = mysqli_query($conn, "
        SELECT 
            ipp.*, 
            ip.procedure_name 
        FROM 
            inp_patient_procedures AS ipp
        JOIN 
            inp_procedures AS ip 
            ON ipp.procedure_id = ip.procedure_id
        WHERE 
            ipp.patient_id = '$patient_id'
    ");

    $procedureData = mysqli_fetch_assoc($procedureQuery);
    $procedureRemarks = $procedureData['remarks'] ?? 'N/A';

    $patient_id = $registrationData['patient_id'] ?? '';
    $investigationQuery = mysqli_query($conn, "
        SELECT 
            ii.*, 
            t.test_name 
        FROM 
            inp_investigations AS ii
        JOIN 
            tests AS t 
            ON ii.test_name = t.test_id
        WHERE 
            ii.patient_id = '$patient_id'
    ");

    $investigationData = mysqli_fetch_assoc($investigationQuery);

    $patient_id = $registrationData['patient_id'] ?? '';

    $medicineList = [];

    $medicineQuery = mysqli_query($conn, "
        SELECT 
            medicine_details
        FROM 
            inp_final_prescription
        WHERE 
            patient_id = '$patient_id'
    ");

    while ($row = mysqli_fetch_assoc($medicineQuery)) {
        $decoded = json_decode($row['medicine_details'], true); 
        if (is_array($decoded)) {
            foreach ($decoded as $medicine) {
                $medicineList[] = $medicine;
            }
        }
    }

    $admissionDate = $registrationData['admission_date'] ?? '';
    $dischargeDate = $dischargeData['discharge_date'] ?? '';

    $lengthOfStay = 'N/A';

    if ($admissionDate && $dischargeDate) {
        $admission = new DateTime($admissionDate);
        $discharge = new DateTime($dischargeDate);
        $interval = $admission->diff($discharge);
        $lengthOfStay = $interval->days . ' Days';
    }

    $getroomallocation = mysqli_query($conn, "SELECT * FROM inp_room_allocation WHERE status1='1' AND patient_id='$patId' AND org_id='$orgId'ORDER BY room_allocation_id DESC LIMIT 1") or die(mysqli_error($conn));
    $resroomallocation = mysqli_fetch_object($getroomallocation);

    $getbed = mysqli_query($conn, "SELECT * FROM inp_beds WHERE status='1' AND bed_id='$resroomallocation->bed_id' AND org_id='$orgId'") or die(mysqli_error($conn));
    $resbed = mysqli_fetch_object($getbed);

    $getfloorNumber = mysqli_query($conn, "SELECT * FROM inp_floor WHERE status='1' AND floor_id ='$resroomallocation->floor_number' AND org_id='$orgId'") or die(mysqli_error($conn));
    $resfloorNumber = mysqli_fetch_object($getfloorNumber);

    $getroomNumber = mysqli_query($conn, "SELECT * FROM inp_room_no WHERE status='1' AND room_no_id='$resroomallocation->room_number' AND org_id='$orgId'") or die(mysqli_error($conn));
    $resroomNumber = mysqli_fetch_object($getroomNumber);

    $getbednumber = mysqli_query($conn, "SELECT * FROM inp_bed_no WHERE status='1' AND bed_no_id ='$resroomallocation->bed_number' AND org_id='$orgId'") or die(mysqli_error($conn));
    $resbednumber = mysqli_fetch_object($getbednumber);

    $getward = mysqli_query($conn, "SELECT * FROM inp_wards WHERE status='1' AND ward_id='$resbed->ward_id' AND org_id='$orgId'") or die(mysqli_error($conn));
    $resward = mysqli_fetch_object($getward);

    $sql = "SELECT * FROM inp_billing 
        WHERE patient_id = '$patId' 
        AND application_id = '$appointId' 
        AND status1 = '1'And org_id='$orgId' ";

$items_result = mysqli_query($conn,$sql);

$rows = "";
if ($items_result && mysqli_num_rows($items_result) > 0) {
    $sno = 1;
    while ($row = mysqli_fetch_object($items_result)) {
        $rows .= "<tr>";
        $rows .= "<td style='text-align:center; font-size:14px;'>{$sno}</td>";
        $rows .= "<td style='text-align:center; font-size:14px;'>{$row->bill_category}</td>";
        $rows .= "<td style='text-align:center; font-size:14px;'>" . number_format($row->total_amount, 2) . "</td>";
        $rows .= "<td style='text-align:center; font-size:14px;'>" . number_format($row->tax_amount, 2) . "</td>";
        $rows .= "<td style='text-align:center; font-size:14px;'>" . number_format($row->net_amount, 2) . "</td>";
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

    <page size="A4">
        <div class="salary-slip">
            <table class="empDetail">
                <thead>
                    <tr>
                        <td><img id="logo" height='90px' src="../../organisation_images/<?= $org['logo']; ?>" alt="logo" /></td>
                        <td colspan='7' class='companyName'>
                            <h3><?= $org['organization_name'] ?></h3>
                            <p class="address"><?= $org['address'] ?></p>
                        </td>
                    </tr>
                    <tr style="border-top: 2px solid black">
                        <td colspan='2'><h5>Name</h5></td>
                        <td colspan='2' class="table-border-right"><?= $registrationData['full_name'] ?></td>

                        <td colspan='2'><h5>Admission Date</h5></td>
                        <td colspan='2'><?= $registrationData['admission_date'] ?></td>
                    </tr>
                    <tr>
                        <td colspan='2'><h5>Gender/Age</h5></td>
                        <td colspan='2' class="table-border-right"><?= $registrationData['gender'] ?> / <?= $registrationData['age'] ?></td>

                        <td colspan="2"><h5>Discharge Date</h5></td>
                        <td colspan='2'><?=$dischargeData['discharge_date'] ?></td>                    
                    </tr>
                    <tr>
                        <td colspan="2"><h5>Appointment ID</h5></td>
                        <td colspan="2" class="table-border-right"><?= $registrationData['appointment_id'] ?></td>

                        <td colspan='2'><h5>Length of Stay</h5></td>
                        <td colspan='2'><?= $lengthOfStay ?></td>
                    </tr>
                    <tr>
                        <td colspan="2"><h5>Patient ID</h5></td>
                        <td colspan="2" class="table-border-right"><?= $registrationData['patient_id'] ?></td>
                        
                        <td colspan='2'><h5>Doctor</h5></td>
                        <td colspan='2'><?= $doctorData['doctor_name'] ?></td>
                    </tr>
                    <tr>
                        <td colspan='2'><h5>Room Location</h5></td>
                        <td colspan='2' class="table-border-right"><?= 'F-'.strtoupper($resfloorNumber->floor_name).'/'.strtoupper($resward->ward_name).'/ R-'.strtoupper($resroomNumber->room_no_name).'/ B-'.strtoupper($resbednumber->bed_no_name) ?></td>
                    </tr>  
                </thead>


            </table>

            <div class="container-fluid">
                <h1>Patient Invoice</h1>
                <table class="table invoice-table">
                    <thead>
                        <tr>
                            <th style="width: 7%;font-size:14px;text-align: center;">S.No</th>
                            <th style="width: 40%;font-size:14px;text-align: center;">Description (Category)</th>
                            <th style="width: 15%;font-size:14px;text-align: center;">Total Amount</th>
                            <th style="width: 15%;font-size:14px;text-align: center;">GST</th>
                            <th style="width: 15%;font-size:14px;text-align: center;">Net Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php echo $rows; ?>
                    </tbody>
                </table>
        
                <div class="summary-container">
                    <div class="empty-block">
                        <div style="font-size:14px; line-height:1.4;">
                            <strong style="font-size:16px;">Amount in Words:</strong><br>
                            <span style="font-size:16px;">
                                <?php echo strtoupper(convertNumber(round($final_amount))); ?>
                            </span>
                        </div>
                    </div>
                    <table class="table summary-table">
                        <tr>
                            <td style="font-weight:600;">Subtotal</td>
                            <td><?php echo number_format($subtotal, 2); ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;">Discount</td>
                            <td><?php echo number_format($discount, 2); ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;">Final Amount</td>
                            <td><?php echo number_format($final_amount, 2); ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;">Amount Paid</td>
                            <td><?php echo number_format($paid_amount, 2); ?></td>
                        </tr>
                        <tr>
                            <td style="font-weight:600;">Balance</td>
                            <td><?php echo number_format($balance_amount, 2); ?></td>
                        </tr>
                    </table>
                </div>

            </div>

            <div class="declaration">
                <strong>Declaration :</strong> I hereby declare that the above information is true and correct to the best of my knowledge.
            </div>

        </div>

    </page>
</div>

<script>
    window.onload = function () {
        window.print();
    };
</script>
