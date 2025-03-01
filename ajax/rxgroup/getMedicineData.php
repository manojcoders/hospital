<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>

<table class="table" id="tableExportmedicine" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th> S.No </th>
            <?php
                if($SessionUserId=="1"){
            ?>
            <th> Organization Name </th>
            <?php
                }
            ?>
            <th> RX-Group Name </th>
            <th> Action </th>
        </tr>
    </thead>
    <tbody  style="text-align:center">

<?php
if($SessionUserId == "1" && $SessionRoleId=="1"){
    $getAdminRx_groups = mysqli_query($conn, "SELECT * FROM rx_groups_names WHERE status='1' ORDER BY rx_group_id DESC") or die(mysqli_error($conn));
} else{
    $getAdminRx_groups = mysqli_query($conn, "SELECT * FROM rx_groups_names WHERE status='1' AND org_id='$SessionOrgId' ORDER BY rx_group_id DESC") or die(mysqli_error($conn));
}
$i = 1;
while($getAdminRx_group = mysqli_fetch_object($getAdminRx_groups)){
?>
    <tr>
        <td> <?=$i++;?> </td>
        <?php
            if($SessionUserId=="1"){
        ?>
        <td> <?=getUserNameByOrgId($conn, $getAdminRx_group->org_id)?> </td>
        <?php
            }
        ?>
        <td> <?=$getAdminRx_group->rx_group_name?> </td>
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" onclick="editMedicine(`<?=$getAdminRx_group->rx_group_id?>`,`<?=$getAdminRx_group->rx_group_name?>`,`<?=$getAdminRx_group->org_id?>`)"><i class="fa fa-edit"></i> Update</a>
                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteMedicine(`<?=$getAdminRx_group->rx_group_id?>`,`<?=$getAdminRx_group->rx_group_name?>`)"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>
<?php 
}
 ?>
    </tbody>                            
</table>





