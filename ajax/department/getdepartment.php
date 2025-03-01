<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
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
            <th> Department Name </th>
            <th> Description </th>
            <th>Patient Type</th>
            <th> Action </th>
        </tr>
    </thead>
    <tbody  class="text-center">
<?php

$addorgid= " AND org_id='$SessionOrgId'";

if($SessionUserId == "1"){
$addorgid="";
}

    $getAdminDepartment = mysqli_query($conn, "SELECT * FROM department WHERE status='1' $addorgid ORDER BY dept_id DESC") or die(mysqli_error($conn));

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

        <td> <?=$resAdminDepartment->departmentName?> </td>
        <td> <?=$resAdminDepartment->description?> </td>
        <td> <?=$resAdminDepartment->type?> </td>
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" onclick='editDepartment(`<?=$resAdminDepartment->dept_id?>`, `<?=$resAdminDepartment->departmentName ?>`, `<?=$resAdminDepartment->description ?>`, `<?=$resAdminDepartment->type ?>`,`<?=$resAdminDepartment->org_id ?>`)'> <i class="fa fa-edit"></i> Update</a>
                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteDepartment('<?=$resAdminDepartment->dept_id?> ', '<?=$resAdminDepartment->departmentName ?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>
<?php } ?>
    </tbody>                            
</table>





