<?php
require_once("../../config/functions.php");

$getAdminMenus = mysqli_query($conn, "SELECT * FROM security WHERE status='1' ORDER BY security_id DESC") or die(mysqli_error($conn));
$i = 1;
while($resAdminMenus = mysqli_fetch_object($getAdminMenus)){
?>
    <tr>
        <td> <?=$i++;?> </td>
        <td> <?=$resAdminMenus->admin_name?> </td>
        <td> <?=$resAdminMenus->org_id?> </td>
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <!-- <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a> -->
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" onclick='editP(`<?=$resAdminMenus->security_id?>`, `<?=$resAdminMenus->admin_name ?>`,`<?=$resAdminMenus->email ?>`, `<?=$resAdminMenus->org_id ?>`>
                         <i class="fa fa-edit"></i> Update</a>

                         <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteP('<?=$resAdminMenus->security_id?>', '<?=$resAdminMenus->admin_name ?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>

<?php } ?>







