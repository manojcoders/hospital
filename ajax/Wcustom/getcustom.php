<?php
require_once("../../config/functions.php");

$getAdminMenus = mysqli_query($conn, "SELECT * FROM customreport WHERE status='1' ORDER BY custom_id DESC") or die(mysqli_error($conn));
$i = 1;
while($resAdminMenus = mysqli_fetch_object($getAdminMenus)){
?>
    <tr>
        <td> <?=$i++;?> </td>
        <td> <?=$resAdminMenus->Patient_id?> </td>
        <td> <?=$resAdminMenus->Gender?> </td>
        <td> <?=$resAdminMenus->Age?> </td>
        <td> <?=$resAdminMenus->Email?> </td>
        <td> <?=$resAdminMenus->Mobile?> </td>
        <td> <?=$resAdminMenus->VisitDate?> </td>
        <!-- <td> <?=$resAdminMenus->date_time?> </td> -->

        
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" onclick='editP(`<?=$resAdminMenus->custom_id?>`, `<?=$resAdminMenus->Patient_id ?>`, `<?=$resAdminMenus->Gender ?>`,`<?=$resAdminMenus->Age ?>`, `<?=$resAdminMenus->Email ?>`, `<?=$resAdminMenus->Mobile ?>`, `<?=$resAdminMenus->VisitDate?>`,)'>
                         <i class="fa fa-edit"></i> Update</a>

                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteP('<?=$resAdminMenus->custom_id?>', '<?=$resAdminMenus->Patient_id ?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>
<?php } ?>







