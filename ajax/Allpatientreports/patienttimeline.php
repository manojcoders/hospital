<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];


$patientUid = isset($_GET['patient_uid']) ? $_GET['patient_uid'] : '';
$orgId = isset($_GET['org_id']) && !empty($_GET['org_id']) ? $_GET['org_id'] : $SessionOrgId;
$fetchAppointUnicode = mysqli_query($conn, "SELECT appoint_unicode FROM appointment_online WHERE appoint_id = '$patientUid' AND appoint_status = '1' AND org_id = '$orgId'");

$appointUnicode = '';
if ($row = mysqli_fetch_assoc($fetchAppointUnicode)) {
    $appointUnicode = $row['appoint_unicode'];
}

$fetchPatientDetails = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_unicode = '$appointUnicode' AND appoint_status = '1' AND org_id = '$orgId' ORDER BY appoint_id DESC");

$records = [];

while ($row = mysqli_fetch_array($fetchPatientDetails)) {
    $records[] = $row;
}

?>
<?php
$icons = [
    'fas fa-comment-alt',
    'fas fa-stethoscope',
    'fas fa-notes-medical',
    'fas fa-user-md',
    'fas fa-briefcase-medical',
    'fas fa-calendar-check'
];
?>


                <div class="section-body">
                    <?php $patientName = isset($records[0]['patient_name']) ? $records[0]['patient_name'] : ''; ?>
                    <h2 class="section-title"><?= $patientName ?></h2>
                    <div class="row">
                        <div class="col-12">
                            <div class="activities">
                            <?php if (count($records) > 0): ?>
                                <?php foreach ($records as $index => $record): ?>
                                    <?php
                                        $appointRegId = $record['appoint_register_id'];
                                        $prescriptionQuery = mysqli_query($conn, "SELECT * FROM prescripition WHERE appoint_register_id = '$appointRegId' ORDER BY prescription_id DESC");

                                        $prescriptions = [];
                                        while ($row = mysqli_fetch_assoc($prescriptionQuery)) {
                                            $prescriptions[] = $row;
                                        }

                                        $displayHeading = '';
                                        $displayText = '';

                                        if (!empty($prescriptions)) {
                                            $firstPrescription = $prescriptions[0];

                                            if (!empty($firstPrescription['finalDiagnosis'])) {
                                                $displayHeading = 'Final Diagnosis';
                                                $displayText = $firstPrescription['finalDiagnosis'];
                                            } elseif (!empty($firstPrescription['chiefComplaint'])) {
                                                $displayHeading = 'Chief Complaint';
                                                $displayText = $firstPrescription['chiefComplaint'];
                                            } elseif (!empty($firstPrescription['pastHistory'])) {
                                                $displayHeading = 'Past History';
                                                $displayText = $firstPrescription['pastHistory'];
                                            } else {
                                                $displayHeading = 'Details';
                                                $displayText = 'No data available';
                                            }
                                        } else {
                                            $displayHeading = 'Prescription';
                                            $displayText = 'No prescription given';
                                        }

                                        // Prepare prescription IDs
                                        $prescriptionIds = '';
                                        if (count($prescriptions) === 1) {
                                            $prescriptionIds = $prescriptions[0]['prescription_id'];
                                        } elseif (count($prescriptions) > 1) {
                                            $prescriptionIds = implode(',', array_column($prescriptions, 'prescription_id'));
                                        }
                                    ?>
                                    <div class="activity">
                                        <div class="activity-icon bg-primary text-white">
                                            <i class="<?= $icons[$index % count($icons)] ?>"></i>
                                        </div>
                                        <div class="activity-detail">
                                            <div class="mb-2">
                                                <span class="text-job">
                                                    <?= time_elapsed_string($record['create_date_time']) ?> (<?= date("d M Y", strtotime($record['create_date_time'])) ?>)
                                                </span>

                                                <?php if (!empty($prescriptionIds)): ?>
                                                    <div class="ps-4 float-right">
                                                        <span class="bullet" style="color: #6777ef"></span>
                                                        <a href="javascript:void(0);"
                                                        class="text-job view-prescription"
                                                        data-ids="<?= htmlspecialchars($prescriptionIds) ?>"
                                                        style="color: #6777ef">View</a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <p>
                                                <?= $displayHeading ?> :
                                                <?= $displayText ?>
                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="activity">
                                    <div class="activity-icon bg-warning text-white">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div class="activity-detail">
                                        <p>No appointments found.</p>
                                    </div>
                                </div>
                            <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

<?php
    function time_elapsed_string($datetime, $full = false) {
        $now = new DateTime;
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);

        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;

        $string = [
            'y' => 'year','m' => 'month','w' => 'week','d' => 'day',
            'h' => 'hour','i' => 'minute','s' => 'second',
        ];
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k.' '.$v.($diff->$k > 1 ? 's' : '');
            } else {
                unset($string[$k]);
            }
        }

        if (!$full) $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string).' ago' : 'just now';
    }
?>


<script>
     $('.view-prescription').on('click', function () {
            let ids = $(this).data('ids');
            viewprescription(ids);
    });
</script>