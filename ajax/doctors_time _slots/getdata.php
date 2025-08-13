<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>
  <table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th> S.No </th>
            <?php
                if($SessionUserId =="1"){
            ?>
            <th> Organization Name</th>
            <?php
                }
            ?>
            <th> Doctor Name</th>
            <th>Doctors Available Date </th> 
            <th>starting_Time</th>
            <th> Action </th>
            
        </tr>
    </thead>
    <tbody style="text-align:center">
                           
                                                
<?php
if($SessionUserId == "1" && $SessionRoleId=="1"){
    $getdoctor = mysqli_query($conn, "SELECT DISTINCT * FROM doctors_time_slot WHERE status='1' ORDER BY doctors_time_id  DESC") or die(mysqli_error($conn));
} else{
    $getdoctor = mysqli_query($conn, "SELECT DISTINCT * FROM doctors_time_slot WHERE status='1' AND org_id='$SessionOrgId' ORDER BY doctors_time_id  DESC") or die(mysqli_error($conn));
}
$i = 1;
while($resdoctor = mysqli_fetch_object($getdoctor)){

    $doc_id=$resdoctor->doctorName_registrationNumber;
    $qry = mysqli_query($conn, "SELECT DISTINCT * FROM doctors  WHERE status='1' AND doc_id='$doc_id' AND org_id='$SessionOrgId'") or die(mysqli_error($conn));
        $res = mysqli_fetch_object($qry);
        $res2= $res->doctor_name;
        $res3=$res->doc_registration_number;

        $qrymulti = mysqli_query($conn,"SELECT DISTINCT * FROM multi_doctortimeslots WHERE status='1' AND org_id='$SessionOrgId' AND multi_id ='$resdoctor->multi_id' ") or die(mysqli_error($conn));
        $resmulti = mysqli_fetch_object($qrymulti);


?>
    <tr>
        <td> <?=$i++;?> </td>
        <?php
            if($SessionUserId=="1"){
        ?>
        <td> <?=getUserNameByOrgId($conn, $resdoctor->org_id)?></td>
        <?php
            }
        ?>
        <td> <?=$res->doctor_name?>-<?=$res->doc_registration_number?></td>
        <td> <?=$resdoctor->available_date?> </td>

        <td> <a class="dropdown-item has-icon" data-bs-toggle="modal" data-bs-target="#staticBackdrop" style="cursor:pointer" onclick="viewdoctor(`<?=$resdoctor->doctors_time_id?>`,`<?=$res->doctor_name?>-<?=$res->doc_registration_number?>`, `<?=$resdoctor->available_date ?>`,`<?=$resdoctor->starting_Time?>`,`<?=$resdoctor->ending_Time?>`)"> <i class="fas fa-eye"></i> Times View</a> </td>
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" onclick='editdoctor(`<?=$resdoctor->doctors_time_id?>`,`<?=$resdoctor->doctorName_registrationNumber?>`, `<?=$resdoctor->available_date ?>`,`<?=$resdoctor->starting_Time?>`,`<?=$resdoctor->ending_Time?>`,`<?=$resdoctor->org_id?>`)'> <i class="fa fa-edit"></i> Update</a>
                        <a class="dropdown-item has-icon" style="cursor:pointer" onclick="deletedoctor('<?=$resdoctor->doctors_time_id?>','<?=$resmulti->multi_id?>','<?=$resdoctor->doctorName_registrationNumber?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul> 
        </td>
    </tr>
<?php } ?>
</tbody>                            
</table>


