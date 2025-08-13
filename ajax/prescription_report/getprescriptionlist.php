<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$startDate = $_POST['startdate'] ?? '';
$endDate = $_POST['enddate'] ?? '';
$orgid = $_POST['org_id'] ;


if (empty($startDate) && empty($endDate)) {
    $today = date('Y-m-d');
    $dateCondition = "prescriptiondate = '$today'";
} elseif (!empty($startDate) && empty($endDate)) {
    $dateCondition = "prescriptiondate >= '$startDate'";
} elseif (!empty($startDate) && !empty($endDate)) {
    $dateCondition = "prescriptiondate BETWEEN '$startDate' AND '$endDate'";
} else {
    $dateCondition = "1";
}
?>

<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th> S.No </th>
            <th> Actions </th>
            <?php if ($SessionUserId == "1") { ?>
                <th> Organization </th>
            <?php } ?>
            <th> Patient Name </th>
            <th> Appointment ID </th>
            <th> Patient UID </th>
            <th> Age </th>
            <th> Gender </th>
            <th> Prescription Date </th>
            <th> Mobile Number </th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
        if ($SessionUserId == "1" && $SessionRoleId == "1") {
            if($orgid){
                $getPrescriptions = mysqli_query($conn, "SELECT * FROM prescripition WHERE status='1' AND org_id='$orgid' AND $dateCondition ORDER BY prescription_id DESC");
            }else{
                $getPrescriptions = mysqli_query($conn, "SELECT * FROM prescripition WHERE status='1' AND $dateCondition ORDER BY prescription_id DESC");
            }
        } else {
            if($orgid){
                $getPrescriptions = mysqli_query($conn, "SELECT * FROM prescripition WHERE status='1' AND org_id='$orgid' AND $dateCondition ORDER BY prescription_id DESC");
            }else{
                $getPrescriptions = mysqli_query($conn, "SELECT * FROM prescripition WHERE status='1' AND $dateCondition ORDER BY prescription_id DESC");
            }
        }
            $i = 1;
            while($prescription = mysqli_fetch_object($getPrescriptions)){
                $patientID = $prescription->patient_uid;
                $app = mysqli_query($conn, "SELECT * FROM prescripition p 
                        INNER JOIN appointment_online a 
                        ON p.appoint_register_id = a.appoint_register_id 
                        WHERE p.patient_uid = '$patientID' 
                        AND p.org_id = '{$prescription->org_id}' 
                        AND a.org_id = '{$prescription->org_id}'
                        ") or die(mysqli_error($conn));
                $appdata = mysqli_fetch_object($app);
                $mobile = isset($appdata->mobile_number) ? $appdata->mobile_number : '';
        ?>
        <tr>            
            <td> <?= $i++; ?> </td>
            <td class="text-center">
                <ul class="navbar-nav">
                    <li class="dropdown">
                        <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                            <i class="fas fa-paste" style="font-size:24px;"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-left">
                            <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="printPrescription('<?=$prescription->prescription_id?>','<?=$prescription->org_id?>', '<?=$prescription->appoint_register_id?>')">
                                <i class="fa fa-print"></i> Print
                            </a>
                        </div>
                    </li>
                </ul>
            </td>
            <?php if ($SessionUserId == "1") { ?>
                <td><?= htmlspecialchars(getUserNameByOrgId($conn, $prescription->org_id)); ?></td>
            <?php } ?>

            <td><?= htmlspecialchars($prescription->patient_name) ?></td>
            <td><?= htmlspecialchars($prescription->appoint_register_id) ?></td>
            <td><?= htmlspecialchars($prescription->patient_uid) ?></td>
            <td><?= htmlspecialchars($prescription->age) ?></td>
            <td><?= htmlspecialchars($prescription->gender) ?></td>
            <td><?= htmlspecialchars($prescription->prescriptiondate) ?></td>
            <td><?= htmlspecialchars($mobile) ?></td>

            
        </tr>
        <?php 
            } 
        ?>
    </tbody>                            
</table>
