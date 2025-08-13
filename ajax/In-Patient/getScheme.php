<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

// $orgId = $_POST['organizations'];
// if ($orgId == "") {
//     $orgId = $SessionOrgId;
// }

if(empty($SessionOrgId)) {
    $orgId = "";
} else {
    $orgId = $SessionOrgId;
    $qry = "AND s.org_id = '$orgId'";

}
?>
<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th> S.No </th>
            <?php
            if($SessionUserId=="1"){
            ?>
            <th> Organization </th>
            <?php
            }
            ?>
            <th> Action </th>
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
    <tbody  class="text-center">
<?php

// $addorgid= " AND org_id='$SessionOrgId'";

// if($SessionUserId == "1"){
// $addorgid="";
// }
    // $getAdminDepartment = mysqli_query($conn, "SELECT * FROM inp_schemes WHERE status1='1' $addorgid ORDER BY id DESC") or die(mysqli_error($conn));
    $getAdminDepartment = mysqli_query($conn, "
    SELECT s.*, st.*, sm.*
    FROM inp_schemes s
    JOIN inp_scheme_type st ON s.scheme_type = st.scheme_type_id
    JOIN inp_scheme_management sm ON s.scheme_name = sm.scheme_management_id
    JOIN inp_patient_registration p ON s.patient_id = p.patient_id AND s.application_id = p.appointment_id
    WHERE s.status1 = '1'
      AND p.admission_status = 'Admitted'
      $qry
    ORDER BY s.id DESC
") or die(mysqli_error($conn));


$i = 1;
while($resAdminDepartment = mysqli_fetch_object($getAdminDepartment)){
?>
    <tr>
        <td> <?=$i++;?> </td>
        <?php
        if($SessionUserId=="1"){
        ?>
        <td> <?=getUserNameByOrgId($conn, $resAdminDepartment->org_id)?> </td>
        <?php
        }
        ?>
        <td class="text-center">
            <a class="has-icon me-3" style="cursor:pointer;"
            onclick='editSchemes(`<?=$resAdminDepartment->id?>`, `<?=$resAdminDepartment->application_id?>`, `<?=$resAdminDepartment->patient_id?>`, `<?=$resAdminDepartment->scheme_management_id?>`, `<?=$resAdminDepartment->scheme_type ?>`, `<?=$resAdminDepartment->policy_number ?>`, `<?=$resAdminDepartment->valid_from ?>`, `<?=$resAdminDepartment->valid_to ?>`, `<?=$resAdminDepartment->scheme_status ?>`, `<?=$resAdminDepartment->approved_status ?>`, `<?=$resAdminDepartment->remarks ?>`, `<?=$resAdminDepartment->org_id ?>`)'>
                <i class="fa fa-edit fa-lg"></i> 
            </a>
            <a class="has-icon text-danger" style="cursor:pointer;"
            onclick="deleteSchemes('<?=$resAdminDepartment->id?>', '<?=$resAdminDepartment->scheme_name ?>')">
                <i class="fa fa-trash fa-lg"></i> 
            </a>
        </td>
        <td> <?=$resAdminDepartment->application_id?> </td>
        <td> <?=$resAdminDepartment->patient_id?> </td>
        <td> <?=$resAdminDepartment->scheme_name?> </td>
        <td> <?=$resAdminDepartment->scheme_type_name?> </td>
        <td> <?=$resAdminDepartment->policy_number?> </td>
        <td> <?=$resAdminDepartment->valid_from?> </td>
        <td> <?=$resAdminDepartment->valid_to?> </td>
        <td> <?=$resAdminDepartment->scheme_status?> </td>
        <td> <?=$resAdminDepartment->approved_status?> </td>
        <td> <?=date("d-m-Y h:i A", strtotime($resAdminDepartment->created_at))?> </td>
        
    </tr>
<?php } ?>
    </tbody>                            
</table>





