<?php
require_once("../../config/functions.php");

$getAdminMenus = mysqli_query($conn, "SELECT * FROM menus WHERE status='1' ORDER BY menu_id DESC") or die(mysqli_error($conn));
$i = 1;
while($resAdminMenus = mysqli_fetch_object($getAdminMenus)){
?>
    <tr>
        <td> <?=$i++;?> </td>
        <td> <?=$resAdminMenus->menu_name?> </td>
        <td> <?=($resAdminMenus->menu_type == 'p')?"Parent":"Sub"?> </td>
        <td> <?=$resAdminMenus->menu_order?> </td>
        <td> <?=$resAdminMenus->menu_web_url?> </td>
        <td> <?=getMenuNameById($conn, $resAdminMenus->parent_id)?> </td>
        <td> <?=$resAdminMenus->web_class_name?> </td>
        <td> <?=$resAdminMenus->web_icon?> </td>
        <td> <?=getUserNameById($conn, $resAdminMenus->created_by)?> </td>
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" onclick='editMenus(`<?=$resAdminMenus->menu_id?>`, `<?=$resAdminMenus->menu_name ?>`, `<?=$resAdminMenus->menu_type ?>`, `<?=$resAdminMenus->menu_order ?>`, `<?=$resAdminMenus->menu_web_url ?>`, `<?=$resAdminMenus->parent_id ?>`, `<?=$resAdminMenus->web_class_name ?>`, `<?=$resAdminMenus->web_icon ?>`)'> <i class="fa fa-edit"></i> Update</a>
                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteMenus('<?=$resAdminMenus->menu_id?>', '<?=$resAdminMenus->menu_name ?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>
<?php } ?>







