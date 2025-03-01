<?php
    require_once("../../config/functions.php");

    $SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];
?>

<style>
    .notes{
        white-space:nowrap;
        }
</style>
<table class="table" id="tableExportmedicine" style="width:100%;">
    <thead class="text-center ">
        <tr>
            <th> S.No </th>
            <?php
                if($SessionUserId=="1"){
            ?>
            <th> Organization Name </th>
            <?php
                }
            ?>
            <th> Type </th>
            <th> Brand Name </th>
            <th> composition Name </th> 
            <th> Unit </th>
            <th style="width:50px"> Note </th>
            <th> Action </th>
        </tr>
    </thead>
    <tbody class="content-loader"  style="text-align:center">
      
    <?php
    if($SessionUserId == "1" && $SessionRoleId=="1"){
        $getAdminmedicine = mysqli_query($conn, "SELECT * FROM medicines WHERE status='1' ORDER BY medicine_id DESC") or die(mysqli_error($conn));
    } else{
        $getAdminmedicine = mysqli_query($conn, "SELECT * FROM medicines WHERE status='1' AND org_id='$SessionOrgId' ORDER BY medicine_id DESC") or die(mysqli_error($conn));
    }
    $i = 1;
    while($resAdminmedicine = mysqli_fetch_object($getAdminmedicine)){
    ?>
        <tr>
            <td> <?=$i++;?> </td>
            <?php
                if($SessionUserId=="1"){
            ?>
            <td> <?=getUserNameByOrgId($conn, $resAdminmedicine->org_id)?> </td>
            <?php
                }
            ?>
            <td> <?=gettypeById($conn,$resAdminmedicine->medicine_type)?> </td>
            <td> <?=$resAdminmedicine->medicine_name?> </td>
            <td> <?=$resAdminmedicine->scientific_name?> </td>
            <td> <?=$resAdminmedicine->dosage?> </td>
            <td style="width:350px"> <?=$resAdminmedicine->notes?> </td>
            <td class="text-center">
                <ul class="navbar-nav">
                    <li class="dropdown">
                        <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                            <i class="fa fa-ellipsis-v"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-left">
                            <a href="#" class="dropdown-item has-icon" onclick='editmedicine(`<?=$resAdminmedicine->medicine_id?>`, `<?=$resAdminmedicine->medicine_type ?>`, `<?=$resAdminmedicine->medicine_name ?>`, `<?=$resAdminmedicine->scientific_name ?>`, `<?=$resAdminmedicine->dosage?>`, `<?=$resAdminmedicine->notes?>`, `<?=$resAdminmedicine->org_id?>`)'>
                            <i class="fa fa-edit"></i> Update</a>     
                            <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deletemedicine('<?=$resAdminmedicine->medicine_id?>','<?=$resAdminmedicine->medicine_name ?>')"> <i class="fa fa-trash"></i> Delete</a>
                        </div>
                    </li>
                </ul>
            </td>
        </tr>
        
    <?php } ?>

    </tbody>                            
</table>







