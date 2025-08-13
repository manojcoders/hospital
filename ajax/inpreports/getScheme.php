<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

$PatientID = $_GET['PatientID'] ?? '';
$applicationID = $_GET['applicationID'] ?? '';
$startDate = $_GET['startDate'] ?? '';
$endDate = $_GET['endDate'] ?? '';

$orgId = ($SessionUserId == "1" && $SessionRoleId == "1" && isset($_GET['orgId']) && $_GET['orgId'] != '')
            ? $_GET['orgId']
            : $SessionOrgId;

$filter = "inp_schemes.status1 = '1' AND inp_schemes.org_id = '$orgId'";

// Conditional Filters
if (!empty($PatientID)) {
    $filter .= " AND inp_schemes.patient_id = '$PatientID'";
}
if (!empty($applicationID)) {
    $filter .= " AND inp_schemes.application_id = '$applicationID'";
}
if (!empty($startDate) && empty($endDate)) {
    $today = date('Y-m-d');
    $filter .= " AND DATE(inp_schemes.created_at) BETWEEN '$startDate' AND '$today'";
} elseif (!empty($startDate) && !empty($endDate)) {
    $filter .= " AND DATE(inp_schemes.created_at) BETWEEN '$startDate' AND '$endDate'";
}

$getAdminDepartment = mysqli_query($conn, "
    SELECT inp_schemes.*, inp_scheme_type.scheme_type_name, inp_scheme_management.scheme_management_id
    FROM inp_schemes
    JOIN inp_scheme_type 
        ON inp_schemes.scheme_type = inp_scheme_type.scheme_type_id AND inp_scheme_type.status = '1'
    JOIN inp_scheme_management 
        ON inp_schemes.scheme_name = inp_scheme_management.scheme_management_id
    WHERE $filter
    ORDER BY inp_schemes.id DESC
") or die(mysqli_error($conn));

?>
<div class="card-body" id="showSchemeData">
    <div class="col-12 col-md-12 table-responsive">
        <table class="table" id="tableExport1" style="width:100%;">
            <thead class="text-center">
                <tr>
                    <th> S.No </th>
                    <?php if ($SessionUserId == "1") { ?>
                        <th> Organization </th>
                    <?php } ?>
                    <th> Application Id </th>
                    <th> Patient Id </th>
                    <th> Scheme Name </th>
                    <th> Scheme Type </th>
                    <th> Policy Number </th>
                    <th> Valid From </th>
                    <th> Valid To </th>
                    <th> Scheme Status </th>
                    <th> Approved Status </th>
                    <th> Created At </th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php
                $i = 1;
                while ($resAdminDepartment = mysqli_fetch_object($getAdminDepartment)) {
                ?>
                    <tr>
                        <td> <?= $i++; ?> </td>
                        <?php if ($SessionUserId == "1") { ?>
                            <td> <?= getUserNameByOrgId($conn, $resAdminDepartment->org_id) ?> </td>
                        <?php } ?>
                        <td> <?= $resAdminDepartment->application_id ?> </td>
                        <td> <?= $resAdminDepartment->patient_id ?> </td>
                        <td> <?= $resAdminDepartment->scheme_name ?> </td>
                        <td> <?= $resAdminDepartment->scheme_type_name ?> </td>
                        <td> <?= $resAdminDepartment->policy_number ?> </td>
                        <td> <?= $resAdminDepartment->valid_from ?> </td>
                        <td> <?= $resAdminDepartment->valid_to ?> </td>
                        <td> <?= $resAdminDepartment->scheme_status ?> </td>
                        <td> <?= $resAdminDepartment->approved_status ?> </td>
                        <td> <?= date("d-m-Y h:i A", strtotime($resAdminDepartment->created_at)) ?> </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>
</div>
