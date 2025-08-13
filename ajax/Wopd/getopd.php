<?php
require_once("../../config/functions.php");

$getAdminMenus = mysqli_query($conn, "SELECT * FROM opd WHERE status='1' ORDER BY opd_id DESC") or die(mysqli_error($conn));
$i = 1;
while($resAdminMenus = mysqli_fetch_object($getAdminMenus)){
?>
    <tr>
        <td> <?=$i++;?> </td>
        <td> <?=$resAdminMenus->PatientName?> </td>
        <td> <?=$resAdminMenus->opd_no?> </td>
        <td> <?=$resAdminMenus->age?> </td>
        <td> <?=$resAdminMenus->mobile?> </td>
        <td> <?=$resAdminMenus->email?> </td>
        <td> <?=$resAdminMenus->amount?> </td>
        <td> <?=$resAdminMenus->date_time?> </td>

        
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" onclick='editP(`<?=$resAdminMenus->opd_id?>`, `<?=$resAdminMenus->PatientName ?>`, `<?=$resAdminMenus->opd_no ?>`,`<?=$resAdminMenus->age ?>`, `<?=$resAdminMenus->mobile ?>`, `<?=$resAdminMenus->email ?>`, `<?=$resAdminMenus->amount?>`, `<?=$resAdminMenus->date_time?>`,)'>
                         <i class="fa fa-edit"></i> Update</a>

                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteP('<?=$resAdminMenus->opd_id?>', '<?=$resAdminMenus->PatientName ?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>
<?php } ?>







