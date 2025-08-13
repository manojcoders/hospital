<?php
require_once("../../config/functions.php");

$getAdminMenus = mysqli_query($conn, "SELECT * FROM prescripition WHERE status='1' ORDER BY prescription_id DESC") or die(mysqli_error($conn));
$i = 1;
while($resAdminMenus = mysqli_fetch_object($getAdminMenus)){
?>
    <tr>
        <td> <?=$i++;?> </td>
        <td> <?=$resAdminMenus->medicine_name?> </td>
        <td> <?=$resAdminMenus->MedicineCost?> </td>
        <td> <?=$resAdminMenus->dose?> </td>
        <td> <?=$resAdminMenus->timing?> </td>
        <td> <?=$resAdminMenus->duration?> </td>
        <td> <?=$resAdminMenus->frequency?> </td>
        <td> <?=$resAdminMenus->note?> </td>
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" onclick='editP(`<?=$resAdminMenus->prescription_id?>`, `<?=$resAdminMenus->medicine_name ?>`, `<?=$resAdminMenus->MedicineCost ?>`, `<?=$resAdminMenus->dose ?>`, `<?=$resAdminMenus->timing ?>`, `<?=$resAdminMenus->duration ?>`, `<?=$resAdminMenus->frequency?>`, `<?=$resAdminMenus->note?>`)'>
                         <i class="fa fa-edit"></i> Update</a>
                         
                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteP('<?=$resAdminMenus->prescription_id?>', '<?=$resAdminMenus->medicine_name ?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>
<?php } ?>







