<?php
require_once("../../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>

<table class="table" id="tableroles1" style="width:100%;">
<thead class="text-center">
    <tr>
        <th>S No</th>
        <th>Role Name</th>
        <th class="action">Action</th>
    </tr>
</thead>
<tbody class="text-center">

<?php
if($SessionUserId == "1" && $SessionRoleId=="1"){
    $getroles = mysqli_query($conn, "SELECT * FROM roles WHERE status='1' ORDER BY role_id DESC") or die(mysqli_error($conn));
} else{
    $getroles = mysqli_query($conn, "SELECT * FROM roles WHERE status='1' AND org_id='$SessionOrgId'  ORDER BY role_id DESC") or die(mysqli_error($conn));
}
$i = 1;

while($resroles = mysqli_fetch_object($getroles)){
    $resGetRoleMenus = mysqli_query($conn, "SELECT * FROM role_menus WHERE role_id= $resroles->role_id") or die(mysqli_error($conn));
    $rolemenuArray = array();
    while($resrolemenus = mysqli_fetch_object($resGetRoleMenus)){
        $rolemenuArray[] = $resrolemenus->menu_id;
    }
?>
    <tr>
        <td> <?=$i++;?> </td>
        <td> <?=$resroles->role_name?></td>
        
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" style="cursor:pointer;" onclick='editroles(`<?=$resroles->role_id?>`,`<?=$resroles->role_name?>`,`<?=json_encode($rolemenuArray)?>`)'> 
                        <i class="fa fa-edit"></i> Update</a>
                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteroles('<?=$resroles->role_id?>', '<?=$resroles->role_name?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>
<?php } ?>
</tbody>
</table>












