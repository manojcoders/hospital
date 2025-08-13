<?php
require_once("config/config.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$id = $_GET['ItemId'];
$orgid = $_GET['OrgID'];
$patientid = $_GET['PatientID'];

// Get prescription data
$getPrescription = mysqli_query($conn, "SELECT * FROM inp_final_prescription WHERE status1='1' AND id='$id' AND org_id='$orgid'") or die(mysqli_error($conn));
$prescriptionData = mysqli_fetch_object($getPrescription);

// Get patient data from registration table
$patientID = $prescriptionData->patient_id;
$getPatient = mysqli_query($conn, "SELECT * FROM inp_patient_registration WHERE status1='1' AND patient_id='$patientid' AND org_id='$orgid'") or die(mysqli_error($conn));
$patientData = mysqli_fetch_object($getPatient);

// Get organization data
$getOrg = mysqli_query($conn, "SELECT * FROM organization WHERE org_id='$orgid'") or die(mysqli_error($conn));
$orgData = mysqli_fetch_object($getOrg);

// Get page size settings
$getSizes = mysqli_query($conn, "SELECT * FROM bill_sizes WHERE status='1' AND pagetype='2' AND org_id='$orgid'");
$resData = mysqli_fetch_object($getSizes);

$top = "100px";
$bottom = "0px";

if (!empty($resData->top)) {
    $top = $resData->top;
}

if (!empty($resData->bottom)) {
    $bottom = $resData->bottom;
}

$getSingleSize = mysqli_query($conn, "SELECT w_size, h_size FROM pagessize WHERE status='1' AND size_id='$resData->sizes'");
$resSingleData = mysqli_fetch_object($getSingleSize);

$width = '21cm';

if (!empty($resSingleData->w_size)) {
    $width = $resSingleData->w_size;
}

// Get medicine data from prescription_list table
// Get medicine data from prescription_list table with joins to get dosage text and intake name
$medicineJson = $prescriptionData->medicine_details;
$medicines = json_decode($medicineJson); // decode as objects

$hasMedicine = is_array($medicines) && count($medicines) > 0;
?>

<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>HealthHub360</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel='shortcut icon' type='image/x-icon' href="assets/img/health.png" />
    <style>
        body {
            background: white; 
        }
        page {
            background: white;
            display: block;
            margin: 0 auto;
            margin-bottom: 0.5cm;
            position: relative; 
            font-family: "Gill Sans Extrabold", sans-serif;
            font-size: 12px; 
        }
        page[size="A4"] {  
            width: <?= $width ?>;
            margin-top: <?= $top ?>;
            margin-bottom: <?= $bottom ?>;
        }

        .clearfix:after {
            content: "";
            display: table;
            clear: both;
        }

        a {
            color: #5D6975;
            text-decoration: underline;
        }

        header {
            padding: 10px 0;
            margin-bottom: 30px;
        }

        #logo {
            text-align: center;
            margin-bottom: 10px;
        }

        #logo img {
            width: 90px;
        }

        h1 {
            border-top: 1px solid  #5D6975;
            border-bottom: 1px solid  #5D6975;
            color: #5D6975;
            font-size: 2.4em;
            line-height: 1.4em;
            font-weight: normal;
            text-align: center;
            margin: 0 0 20px 0;
            background: url(dimension.png);
        }

        #project {
            float: left;
        }

        #project span {
            color: #5D6975;
            text-align: right;
            width: 52px;
            margin-right: 10px;
            display: inline-block;
            font-size: 0.8em;
        }

        #company {
            float: right;
            text-align: right;
            font-size: 14px;
        }

        #project div,
        #company div {
            white-space: nowrap;        
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            margin-bottom: 20px;
        }

        table th,
        table td {
            text-align: center;
        }

        table th {
            padding: 5px 20px;
            color: #5D6975;
            border-bottom: 1px solid #C1CED9;
            white-space: nowrap;        
            font-weight: normal;
        }

        table .service,
        table .desc {
            text-align: left;
        }

        table td {
            padding: 20px;
            text-align: right;
        }

        table td.service,
        table td.desc {
            vertical-align: top;
        }

        table td.unit,
        table td.qty,
        table td.total {
            font-size: 1.2em;
        }

        table td.grand {
            border-top: 1px solid #5D6975;;
        }

        #notices .notice {
            color: #5D6975;
            font-size: 1.2em;
        }

        footer {
            color: #5D6975;
            width: 100%;
            height: 30px;
            position: absolute;
            bottom: 0;
            border-top: 1px solid #C1CED9;
            padding: 8px 0;
            text-align: center;
        }
        
        .info-box {
            border: 1px solid #000; 
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        
        .col-half {
            width: 50%;
            padding: 5px 10px;
            position: relative;
        }
        
        .col-half:not(:last-child)::after {
            content: "";
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 2px;
            background-color: black;
        }
        
        .info-row {
            display: flex;
            align-items: center;
        }
        
        .info-label {
            color: #3462ca;
            min-width: 130px;
            font-size: 18px;
        }
        
        .info-value {
            flex: 1;
        }
        
        .align-right {
            text-align: right;
        }
        
        .section-title {
            font-weight: bold;
            font-size: 17px;
        }
        
        .h6 {
            line-height: 0 !important;
            margin-bottom: 0px !important;
        }
        
        @media print {
            .no-print {
                display: none !important;
            }
        }

        .print-button-wrapper {
            position: sticky;
            top: 10px;
            z-index: 1000;
            background: white;
        }
        
        .vitals-table th, .vitals-table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }
        
        .vitals-table th {
            font-weight: bold;
            font-size: 16px;
            background-color: #ddd;
        }
        
        .border-box {
            border: 1px solid black;
            padding: 10px;
            margin-bottom: 10px;
            margin-left: 0px;
        }
    </style>
</head>
<body>
    <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
        <div class="d-flex justify-content-end mt-4 no-print print-button-wrapper">
            <div class="me-5">
                <button type="button" onclick="window.print()" class="btn btn-primary">Print</button>
            </div>
        </div>

        <page size="A4" id="A4">
            <header class="clearfix">
                <div id="logo">
                    <!-- Organization logo can be placed here -->
                </div>
                <div id="company" class="clearfix">
                    <div class="col-10"></div>
                    <div class="col-2">
                    </div>
                </div>
                <div id="project">
                </div>
            </header>
            
            <main>
                <div class="d-flex flex-row align-items-center flex-wrap" style="column-gap: 20px;font-size:16px;">
                    <!-- Name (double width) -->
                    <div class="d-flex mt-2 align-items-center " style="flex-basis: 35%;">
                        <div class="form-group w-100">
                            <label for="patient_name" class="mb-0 ms-3">
                                <strong class="info-label" style="font-size:18px;">Name:</strong>
                                   <span style="font-weight: bold;"><?php echo $patientData->full_name; ?></span>
                            </label>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="d-flex mt-2 align-items-center " style="flex-basis: 24%;">
                        <div class="form-group w-100">
                            <label for="todaydate1" class="mb-0">
                                <strong class="info-label" style="font-size:18px;">Date:</strong>
                                <span style="font-weight: bold;"><?= date("Y-m-d", strtotime($patientData->created_at)); ?></span>
                            </label>
                        </div>
                    </div>

                    <!-- Gender/Age -->
                    <div class="d-flex mt-2 align-items-center " style="flex-basis: 35%;">
                        <div class="form-group w-100">
                            <label for="place" class="mb-0 ms-3">
                                <strong class="info-label" style="font-size:18px;">Gender/Age:</strong>
                                <span style="font-weight: bold;"><?= strtoupper($patientData->gender) . " / " . $patientData->age ?> Y</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card shadow-none" style="border: none !important;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group col-lg-12">
                                        <div class="info-box">
                                            <div class="col-half">
                                                <div class="info-row">
                                                    <div class="info-label"><strong>Mobile</strong></div>
                                                    <div class="info-label" style="min-width:10px;"><strong>:</strong></div>
                                                    <h6 style="margin-top:5px; margin-bottom:0px !important;"><?= $patientData->mobile_number; ?></h6>
                                                    <div class="info-value" id="mobile"></div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-label"><strong>Organisation</strong></div>
                                                    <div class="info-label" style="min-width:10px;"><strong>:</strong></div>
                                                    <h6 style="margin-top:5px; margin-bottom:0px !important;"><?= strtoupper($orgData->organization_name); ?></h6>
                                                    <div class="info-value" id="organization"></div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-label"><strong>Patient ID</strong></div>
                                                    <div class="info-label" style="min-width:10px;"><strong>:</strong></div>
                                                    <h6 style="margin-top:5px; margin-bottom:0px !important;"><?= strtoupper($patientData->patient_id); ?></h6>
                                                    <div class="info-value" id="umr_no"></div>
                                                </div>
                                            </div>
                                            <div class="col-half">
                                                <div class="info-row">
                                                    <div class="info-label"><strong>Appointment ID</strong></div>
                                                    <div class="info-label" style="min-width:10px;"><strong>:</strong></div>
                                                    <h6 style="margin-top:5px; margin-bottom:0px !important;"><?= strtoupper($patientData->appointment_id); ?></h6>
                                                    <div class="info-value" id="bill_no"></div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-label"><strong>Registration Date</strong></div>
                                                    <div class="info-label" style="min-width:10px;"><strong>:</strong></div>
                                                    <h6 style="margin-top:5px; margin-bottom:0px !important;"><?= strtoupper(date('d-m-Y', strtotime($patientData->admission_date))); ?>
                                                  </h6>
                                                    <div class="info-value" id="visit_dt"></div>
                                                </div>
                                                <div class="info-row">
                                                    <div class="info-label"><strong>Review Date</strong></div>
                                                    <div class="info-label" style="min-width:10px;"><strong>:</strong></div>
                                                    <h6 style="margin-top:5px; margin-bottom:0px !important;"><?= strtoupper($prescriptionData->reviewafter); ?></h6>
                                                    <div class="info-value" id="bill_dt"></div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php if (!empty($patientData->address)) : ?>
                                            <div class="">
                                                <p style="margin-bottom:0px;"><span class="section-title">Address:</span></p>
                                                <div class="border-box">
                                                    <div>
                                                        <p style="font-size:15px;"><?= strtoupper($patientData->address); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($patientData->blood_group)) : ?>
                                            <div class="">
                                                <p style="margin-bottom:0px;"><span class="section-title">Blood Group:</span></p>
                                                <div class="border-box">
                                                    <div>
                                                        <p style="font-size:15px;"><?= strtoupper($patientData->blood_group); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($hasMedicine) : ?>
                                            <div class="section-title">Medicines:</div>
                                            <div class="form-group col-lg-12" style="text-weight: 800;font-size:14px;">
                                                <table class="vitals-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Medicine Name</th>
                                                            <th>Dosage</th>
                                                            <th>Unit</th>
                                                            <th>Intake Period</th>
                                                            <th>Duration</th>
                                                            <th>Route</th>
                                                            <th>Status</th>
                                                            <th>Instructions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if ($hasMedicine) {
                                                            foreach ($medicines as $medicine) {
                                                                echo '<tr>';
                                                                echo '<td>' . htmlspecialchars($medicine->medicine_name) . '</td>';
                                                                echo '<td>' . htmlspecialchars($medicine->dosageText) . '</td>';
                                                                echo '<td>' . htmlspecialchars($medicine->unit_text) . '</td>';
                                                                echo '<td>' . htmlspecialchars($medicine->whenText) . '</td>';
                                                                echo '<td>' . htmlspecialchars($medicine->duration_value . ' ' . $medicine->duration) . '</td>';
                                                                echo '<td>' . htmlspecialchars($medicine->routes) . '</td>';
                                                                echo '<td>' . ($medicine->med_status == '1' ? 'Active' : 'Inactive') . '</td>';
                                                                echo '<td>' . htmlspecialchars($medicine->notes) . '</td>';
                                                                echo '</tr>';
                                                            }
                                                        } else {
                                                            echo '<tr><td colspan="8" class="text-center">No medicines available.</td></tr>';
                                                        } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </page>
    </form>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
    <script>
        // Print functionality
        function printPrescription() {
            window.print();
        }
    </script>
</body>
</html>