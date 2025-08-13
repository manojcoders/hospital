<?php
require_once("../../config/functions.php");

$getAdminMenus = mysqli_query($conn, "SELECT * FROM doctor_physician WHERE status='1' ORDER BY physician_id DESC") or die(mysqli_error($conn));
$i = 1;
while($resAdminMenus = mysqli_fetch_object($getAdminMenus)){
?>
    <tr>
        <td> <?=$i++;?> </td>
        <td> <?=$resAdminMenus->doctor_name?> </td>
        <td> <?=$resAdminMenus->SuggestedDoctorName?> </td>
        <td> <?=$resAdminMenus->Doctor_id?> </td>
        <!-- <td> <?=$resAdminMenus->government_id?> </td> -->
        <td> <?=$resAdminMenus->mobile?> </td>
        <td> <?=$resAdminMenus->email?> </td>
        <td> <?=$resAdminMenus->BranchName?> </td>
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" onclick='editP(`<?=$resAdminMenus->physician_id?>`, `<?=$resAdminMenus->doctor_name ?>`,`<?=$resAdminMenus->SuggestedDoctorName ?>`, `<?=$resAdminMenus->Doctor_id ?>`,`<?=$resAdminMenus->mobile ?>`, `<?=$resAdminMenus->email?>`, `<?=$resAdminMenus->BranchName?>`)'>
                         <i class="fa fa-edit"></i> Update</a>

                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteP('<?=$resAdminMenus->physician_id?>', '<?=$resAdminMenus->doctor_name ?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>
<?php } ?>







