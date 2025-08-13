<?php
require_once("../../config/functions.php");

$getAdminMenus = mysqli_query($conn, "SELECT * FROM laboratory_add_test WHERE status='1' ORDER BY lab_id DESC") or die(mysqli_error($conn));
$i = 1;
while($resAdminMenus = mysqli_fetch_object($getAdminMenus)){
?>
    <tr>
        <td> <?=$i++;?> </td>
        <td> <?=$resAdminMenus->Test_Number?> </td>
        <td> <?=$resAdminMenus->Test_Category?> </td>
        <td> <?=$resAdminMenus->Test_Description?> </td>
        <td> <?=$resAdminMenus->Report_heading?> </td>
        <td> <?=$resAdminMenus->charges?> </td>
        <td> <?=$resAdminMenus->Report_delivery?> </td>
        <td> <?=$resAdminMenus->testStatus?> </td>

        
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" onclick='editP(`<?=$resAdminMenus->lab_id?>`, `<?=$resAdminMenus->Test_Number ?>`, `<?=$resAdminMenus->Test_Category ?>`,`<?=$resAdminMenus->Test_Description ?>`, `<?=$resAdminMenus->Report_heading ?>`, `<?=$resAdminMenus->charges ?>`, `<?=$resAdminMenus->Report_delivery?>`, `<?=$resAdminMenus->testStatus?>`,)'>
                         <i class="fa fa-edit"></i> Update</a>

                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteP('<?=$resAdminMenus->lab_id?>', '<?=$resAdminMenus->Test_Number ?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>
<?php } ?>







