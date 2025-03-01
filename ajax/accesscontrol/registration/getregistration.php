<?php

require_once("../../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];


?>
<table class="table" id="tableregis1" style="width:100%;">
<thead class="text-center">
    <tr>
        <th>S No</th>
        <th>User Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Role</th>
        <?php 
if($SessionUserId == "1"){
        ?>
        <th>Organization</th>
        <?php
}
        ?>
        <th class="action">Action</th>
    </tr>
</thead>
<tbody class="text-center">

<?php
if($SessionUserId == "1"){
    $getregis = mysqli_query($conn, "SELECT * FROM security WHERE status='1' ORDER BY security_id DESC") or die(mysqli_error($conn));
} else{
    $getregis = mysqli_query($conn, "SELECT * FROM security WHERE status='1' AND org_id='$SessionOrgId' ORDER BY security_id DESC") or die(mysqli_error($conn));
}
$i = 1;

while($resRegis = mysqli_fetch_object($getregis)){
    $getorg= mysqli_query($conn, "SELECT * FROM organization WHERE status='1' AND org_id='$resRegis->org_id'");
    $resorg=mysqli_fetch_object($getorg);

    $getrole=mysqli_query($conn,"SELECT * FROM roles WHERE status='1' AND role_id='$resRegis->role_id'");
    $resrole=mysqli_fetch_object($getrole);
?>

    <tr>
        <td> <?=$i++;?> </td>
        <td> <?=$resRegis->admin_name?> </td>
        <td> <?=$resRegis->email?> </td>
        <td> <?=$resRegis->contact?> </td>
        <td> <?=$resrole->role_name?> </td>
        <?php 
if($SessionUserId == "1"){
        ?>
        <td> <?=$resorg->organization_name?></td>
        <?php
}
        ?>
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" style="cursor:pointer;" onclick='editregis(`<?=$resRegis->security_id?>`,`<?=$resRegis->admin_name?>`,`<?=$resRegis->email?>`,`<?=$resRegis->contact?>`,`<?=$resRegis->security_password?>`,`<?=$resRegis->role_id?>`,`<?=$resRegis->org_id?>`)'> 
                        <i class="fa fa-edit"></i> Update</a>
                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteregis('<?=$resRegis->security_id?>', '<?=$resRegis->admin_name?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>
    <?php } ?>
    <?php


//     ?>

   <?php
// }
// ?>

</tbody>
</table>














