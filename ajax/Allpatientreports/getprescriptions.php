<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$orgId = isset($_POST['org_id']) && !empty($_POST['org_id']) ? $_POST['org_id'] : $SessionOrgId;

if (isset($_POST['ids']) && !empty($_POST['ids'])) {
    $ids = array_map('intval', explode(',', $_POST['ids'])); 
    $idsStr = implode(',', $ids); 

    $query = "SELECT * FROM prescripition WHERE prescription_id IN ($idsStr) AND org_id = '$orgId' ORDER BY prescription_id DESC";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($prescription = mysqli_fetch_assoc($result)) {

            $appointId = $prescription['appoint_register_id'];
            $patientUid = $prescription['patient_uid'];

            $appointmentQuery = mysqli_query($conn, 
                "SELECT * FROM appointment_online 
                 WHERE appoint_register_id = '$appointId' 
                   AND appoint_unicode = '$patientUid' 
                   AND org_id = '$orgId' 
                 LIMIT 1");

            $appointment = mysqli_fetch_assoc($appointmentQuery);

            $orginfo = mysqli_query($conn, 
                "SELECT organization_name FROM organization 
                WHERE org_id  = '$orgId'");

            $orgname = mysqli_fetch_assoc($orginfo);

        ?>
        <style>
        .head{
            font-weight: 800 !important;
        }
        .info {
            font-weight: 600 !important;
        }
        </style>
        <div class="card" >
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-4 col-sm-12">
                        <div class="info"><span class="head">Name : </span><?= !empty($prescription['patient_name']) ? strtoupper($prescription['patient_name']) : 'N/A' ?></div>                        
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="info"><span class="head">Gender / Age : </span><?= !empty($prescription['gender']) ? strtoupper($prescription['gender']) : 'N/A' ?> / <?= !empty($prescription['age']) ? strtoupper($prescription['age']) : 'N/A' ?> Y</div>                        
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="info"><span class="head">Date : </span><?= !empty($prescription['prescriptiondate']) ? strtoupper($prescription['prescriptiondate']) : 'N/A' ?></div>                        
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-4 col-sm-12">
                        <div class="info"><span class="head">Mobile : </span><?= !empty($appointment['mobile_number']) ? strtoupper($appointment['mobile_number']) : 'N/A' ?></div>                        
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="info"><span class="head">Appointment Id : </span><?= !empty($appointment['appoint_register_id']) ? strtoupper($appointment['appoint_register_id']) : 'N/A' ?></div>                        
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="info"><span class="head">Organization : </span><?= !empty($orgname['organization_name']) ? strtoupper($orgname['organization_name']) : 'N/A' ?></div>                        
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-4 col-sm-12">
                        <div class="info"><span class="head">UMR No. : </span><?= !empty($appointment['appoint_unicode']) ? strtoupper($appointment['appoint_unicode']) : 'N/A' ?></div>                        
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="info"><span class="head">Bill No. : </span><?= !empty($appointment['bill_id']) ? strtoupper($appointment['bill_id']) : 'N/A' ?></div>                        
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="info"><span class="head">Visit Date : </span><?= !empty($appointment['appoint_date']) ? strtoupper($appointment['appoint_date']) : 'N/A' ?></div>                        
                    </div>
                </div>


            </div>
        </div>
        
        

        <?php
        }
    } else {
        echo "<p>No prescription records found.</p>";
    }

    mysqli_close($conn);
} else {
    echo "<p>Invalid request or missing prescription IDs.</p>";
}
?>
