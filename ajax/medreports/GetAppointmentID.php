<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId  = $_SESSION['org_id'];

$id     = $_POST['appointment_id'];
$id2    = $_POST['patient_id'];
$org_id = $_POST['org_id'];

// Fetch patient registration
$getappoint = mysqli_query($conn, "SELECT * FROM inp_patient_registration WHERE status1='1' AND appointment_id='$id' AND org_id='$org_id'");
$resData = mysqli_fetch_object($getappoint);

// Fetch doctor details
$getDoctorName = mysqli_query($conn, "SELECT doctor_name FROM doctors WHERE doc_id='$resData->doctor_in_charge' AND org_id='$resData->org_id'");
$resDoctorName = mysqli_fetch_object($getDoctorName);

// Fetch discharge info
$getDischaregeData = mysqli_query($conn, "SELECT * FROM inp_discharge WHERE patient_id='$resData->patient_id' AND org_id='$resData->org_id'");
$resDischarge = mysqli_fetch_object($getDischaregeData);

// Fetch ward info
$getWardData = mysqli_query($conn, "
    SELECT w.ward_name 
    FROM inp_room_allocation r
    JOIN inp_wards w ON r.ward_name = w.ward_id
    WHERE r.patient_id = '$resData->patient_id' 
      AND r.org_id = '$resData->org_id'
") or die(mysqli_error($conn));

$resWard = mysqli_fetch_object($getWardData);

// Fetch procedure info
$getmedData = mysqli_query($conn, "SELECT * FROM inp_patient_procedures WHERE patient_id='$resData->patient_id' AND org_id='$resData->org_id'");
$respatient = mysqli_fetch_object($getmedData);

$getproced = mysqli_query($conn, "SELECT * FROM inp_procedures WHERE procedure_id='$respatient->procedure_id' AND org_id='$respatient->org_id'");
$resproced = mysqli_fetch_object($getproced);

// Fetch investigation info
$gettestData = mysqli_query($conn, "SELECT * FROM inp_investigations WHERE patient_id='$resData->patient_id' AND org_id='$resData->org_id'");
$restest     = mysqli_fetch_object($gettestData);

// Fetch medicines
$getmedcineData = mysqli_query($conn, "SELECT medicine_details FROM inp_final_prescription WHERE patient_id = '{$resData->patient_id}' AND org_id = '{$resData->org_id}'");
$resMedcine = mysqli_fetch_object($getmedcineData);
$medicineList = [];

if (!empty($resMedcine->medicine_details)) {
    $decoded = json_decode($resMedcine->medicine_details, true);
    if (is_array($decoded)) {
        foreach ($decoded as $med) {
            if (!empty($med['medicine_name'])) {
                $formatted = "{$med['type_text']} --({$med['medicine_name']})-- {$med['unit_text']}-- {$med['timeText']}--({$med['whenText']})--{$med['duration_value']} {$med['duration']}";
                $medicineList[] = $formatted;
            }
        }
    }
}

// Organization logo and name
$uploadDir = __DIR__ . '/../../organisation_images/';
$getLogoQuery = "SELECT logo, address, organization_name FROM organization WHERE org_id = '$org_id' AND status = '1'";
$result = mysqli_query($conn, $getLogoQuery);
$org = mysqli_fetch_assoc($result);

$logoFileName = $org['logo'] ?? '';
$orgAddress = $org['address'] ?? '';
$orgName    = $org['organization_name'] ?? '';
$logoPath = $uploadDir . $logoFileName;
?>

<!-- Styles -->
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        color: #333;
    }
    .header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 0 70px;
    }
    .org-logo {
        width: 100px;
        height: auto;
    }
    .doctor-info {
        text-align: right;
        max-width: 50%;
    }
    .doctor-info h3 {
        margin: 0;
        font-size: 20px;
        color: #003366;
    }
    .doctor-info span {
        font-size: 14px;
        color: #666;
    }
    .title-box {
        text-align: center;
        font-weight: bold;
        font-size: 20px;
        margin: 30px auto 20px;
        text-transform: uppercase;
        background: #f4f7fc;
        border: 1px dashed #cdd6e1;
        padding: 12px;
        /* width: 80%; */
        border-radius: 6px;
    }
    .table-wrapper {
        display: flex;
        justify-content: center;
    }
    .table {
        
        border-collapse: collapse;
        margin-top: 20px;
        background: #fefefe;
        box-shadow: 0 0 8px rgba(0,0,0,0.05);
    }
    .table td {
        padding: 5px 5px;
        height: 40px !important;
        border-bottom: 1px solid #e3e3e3;
        font-size: 14px;
    }
    .table td strong {
        color: #222;
    }
    .section-tittle {
        font-weight: bold;
        margin: 10px 20px 5px;
        font-size: 16px;
    }
    .section-tittle + p, ul.medicine-list {
        margin: 0 20px 10px;
    }
    .pages {
        max-width: 700vw;
        margin-left: 200px;
        margin-right: 200px;
    }

</style>

<!-- Header -->
 <div class="pages">
<div class="header-row">
    <div>
        <?php if (!empty($logoFileName) && file_exists($logoPath)): ?>
            <img src="organisation_images/<?= $logoFileName ?>" alt="Organization Logo" class="org-logo">
        <?php else: ?>
            <img src="assets/img/h360.png" alt="Organization Logo" class="org-logo">
        <?php endif; ?>
    </div>
    <div class="doctor-info">
        <h3>Dr. <?= $resDoctorName->doctor_name ?? 'N/A' ?></h3>
        <span><?= $orgAddress ?></span>
    </div>
</div>

<!-- Title -->
<div class="title-box">Discharge Summary</div>

<!-- Patient Info Table -->
<div class="table-wrapper">
    <table class="table">
        <tr>
            <td><strong>Name:</strong> <?= $resData->full_name ?></td>
            <td><strong>Age:</strong> <?= $resData->age ?></td>
        </tr>
        <tr>
            <td><strong>Patient ID:</strong> <?= $resData->patient_id ?></td>
            <td><strong>Appointment ID:</strong> <?= $resData->appointment_id ?></td>
        </tr>
        <tr>
            <td><strong>Gender:</strong> <?= $resData->gender ?></td>
            <td><strong>Mobile:</strong> <?= $resData->mobile_number ?></td>
        </tr>
        <tr>
            <td><strong>Doctor Name:</strong> <?= $resDoctorName->doctor_name ?? 'N/A' ?></td>
            <td><strong>Blood Group:</strong> <?= $resData->blood_group ?></td>
        </tr>
        <tr>
            <td><strong>Discharge Date:</strong> <?= $resDischarge->discharge_date ?? 'N/A' ?></td>
            <td><strong>Ward Name:</strong> <?= $resWard->ward_name ?? 'N/A' ?></td>
        </tr>
        <tr>
            <td colspan="2"><strong>Organization:</strong> <?= $orgName ?></td>
        </tr>
    </table>
</div>

<!-- Other Sections -->
<div class="section-tittle">Consultant:</div>
<p><?= $resDoctorName->doctor_name ?? 'N/A' ?></p>

<div class="section-tittle">Procedure:</div>
<p><?= $respatient->remarks ?? 'N/A' ?></p>

<div class="section-tittle">Procedure Done:</div>
<p><?= $resproced->procedure_name ?? 'N/A' ?></p>

<div class="section-tittle">Course in Hospital:</div>
<p><?= $resDischarge->treatment_summary ?? 'N/A' ?></p>

<div class="section-tittle">Investigation Reports:</div>
<p><?= $restest->test_name ?? 'N/A' ?></p>

<div class="section-tittle">Follow Up Instructions:</div>
<p><?= $restest->remarks ?? 'N/A' ?></p>

<div class="section-tittle">Medicine:</div>
<?php if (!empty($medicineList)): ?>
    <ul class="medicine-list">
        <?php foreach ($medicineList as $medicine): ?>
            <li><?= htmlspecialchars($medicine) ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No medicines found.</p>
<?php endif; ?>
</div>
