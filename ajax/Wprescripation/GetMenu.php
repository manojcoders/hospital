
<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

// Prepare the query only once
if ($SessionUserId == "1") {
    $query = "
        SELECT p.*, ao.*
        FROM prescripition p
        LEFT JOIN appointment_online ao 
            ON p.patient_vitals = ao.appoint_register_id
            AND p.org_id = ao.org_id
        WHERE p.status = '1'
        ORDER BY p.prescription_id DESC, ao.appoint_id DESC
    ";
} else {
    $query = "
        SELECT p.*, ao.*
        FROM prescripition p
        LEFT JOIN appointment_online ao 
            ON p.patient_vitals = ao.appoint_register_id
        WHERE p.status = '1' 
        AND p.org_id = '$SessionOrgId' AND ao.org_id = '$SessionOrgId'
        ORDER BY p.prescription_id DESC, ao.appoint_id DESC
    ";
}

$getAdminMenus = mysqli_query($conn, $query) or die(mysqli_error($conn));
?>

<table class="table" id="tableExportP" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th> S.No </th>
            <?php if ($SessionUserId == "1") { ?>
                <th> Organization </th>
            <?php } ?>
            <th> Name </th>
            <th> Age </th>
            <th> Gender </th>
            <th> Date & Time </th>
            <th> Prescription </th>
            <th> Action </th>
        </tr>
    </thead>
    <tbody style="text-align:center;">
        <?php
        $i = 1;
        while ($resAdminMenus = mysqli_fetch_object($getAdminMenus)) {
        ?>
        <tr>
            <td><?= $i++; ?></td>

            <?php if ($SessionUserId == "1") { ?>
                <td><?= htmlspecialchars(getUserNameByOrgId($conn, $resAdminMenus->org_id)); ?></td>
            <?php } ?>

            <td><?= htmlspecialchars(getAppointmentById($conn, $resAdminMenus->patient_uid, $resAdminMenus->org_id)); ?></td>
            <td><?= htmlspecialchars($resAdminMenus->age); ?></td>
            <td><?= htmlspecialchars($resAdminMenus->gender); ?></td>
            <td><?= htmlspecialchars($resAdminMenus->create_date_time); ?></td>

            <td style="cursor: pointer; width: 10px">
            <a class="dropdown-item btn btn-primary" href="patientPrescription.php?ItemId=<?= urlencode($resAdminMenus->prescription_id) ?>&OrgID=<?= urlencode($resAdminMenus->org_id) ?>" target="_blank">View</a>
            </td>

            <td class="text-center">
                <ul class="navbar-nav">
                    <li class="dropdown">
                        <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                            <i class="fa fa-ellipsis-v"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-left">
                            <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteP('<?= htmlspecialchars($resAdminMenus->prescription_id); ?>', '<?= htmlspecialchars($resAdminMenus->patientName); ?>')">
                                <i class="fa fa-trash"></i> Delete
                            </a>
                        </div>
                    </li>
                </ul>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
