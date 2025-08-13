<?php
require_once("../../config/functions.php");
?>
<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th> S.No </th>
            <th> Organization Name </th>
            <th> Contact </th>
            <th> Email </th>
            <!-- <th > Description </th> -->
            <th> GST Number </th>
            <th> TAN Number </th>
            <th> Longitude </th>
            <th> Latitude </th>
            <!-- <th> Address </th> -->
            <th> Action </th>
        </tr>
    </thead>
    <tbody class="text-center">
<?php
$getAdminOrganization = mysqli_query($conn, "SELECT * FROM organization WHERE status='1' ORDER BY org_id DESC") or die(mysqli_error($conn));
$i = 1;
while($resAdminOrganization = mysqli_fetch_object($getAdminOrganization)){
?>
    <tr>
        <td> <?=$i++;?> </td>
        <td> <?=$resAdminOrganization->organization_name?> </td>
        <td> <?=$resAdminOrganization->contact?> </td>
        <td> <?=$resAdminOrganization->email?> </td>
        <!-- <td> <?=$resAdminOrganization->description?> </td> -->
        <td> <?=$resAdminOrganization->gstNumber?> </td>
        <td> <?=$resAdminOrganization->tanNumber?> </td>
        <td> <?=$resAdminOrganization->longitude?> </td>
        <td> <?=$resAdminOrganization->latitude?> </td>
        <!-- <td> <?=$resAdminOrganization->address?> </td> -->
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" onclick='editOrganization(`<?=$resAdminOrganization->org_id?>`, `<?=$resAdminOrganization->organization_name ?>`,`<?=$resAdminOrganization->contact?>`,`<?=$resAdminOrganization->email?>`, `<?=$resAdminOrganization->description ?>`, `<?=$resAdminOrganization->gstNumber ?>`, `<?=$resAdminOrganization->tanNumber ?>`, `<?=$resAdminOrganization->longitude ?>`, `<?=$resAdminOrganization->latitude ?>`, `<?=$resAdminOrganization->address ?>`)'> <i class="fa fa-edit"></i> Update</a>
                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteOrganization('<?=$resAdminOrganization->org_id?>', '<?=$resAdminOrganization->organization_name ?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>
<?php } ?>

    </tbody>                            
</table>



