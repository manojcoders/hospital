<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>
  <table class="table" id="tableExport2" style="width:100%;">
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
            <th> Name</th>
            <th> From Date</th>
            <th> To date</th>
            <!-- <th> Time Slots</th> -->
            <th> Action </th>
        </tr>
    </thead>
    <tbody style="text-align:center">

<?php
if($SessionUserId == "1"){
    $getmultidoctor = mysqli_query($conn, "SELECT DISTINCT multi_doctortimeslots.* 
    FROM multi_doctortimeslots
    INNER JOIN doctors_time_slot ON multi_doctortimeslots.multi_id = doctors_time_slot.multi_id
    WHERE multi_doctortimeslots.status = '1' 
    ORDER BY doctors_time_slot.doctors_time_id DESC") or die(mysqli_error($conn));
} else{
    $getmultidoctor = mysqli_query($conn, "SELECT DISTINCT multi_doctortimeslots.* 
    FROM multi_doctortimeslots
    INNER JOIN doctors_time_slot ON multi_doctortimeslots.multi_id = doctors_time_slot.multi_id
    WHERE multi_doctortimeslots.status = '1' 
    AND multi_doctortimeslots.org_id = '$SessionOrgId'
    AND doctors_time_slot.org_id = '$SessionOrgId'
    ORDER BY doctors_time_slot.doctors_time_id DESC") or die(mysqli_error($conn));


}
$i = 1;
while($resmultidoctor = mysqli_fetch_object($getmultidoctor)){

    $doc_id=$resmultidoctor->doctorName_registrationNumber;
    $multi_id1 = $resmultidoctor->multi_id;

// echo $multi_id1;
    // echo $resmultidoctor->doctors_time_id ;

    $qry = mysqli_query($conn, "SELECT DISTINCT * FROM doctors  WHERE status='1' AND doc_id='$doc_id'") or die(mysqli_error($conn));
        $res = mysqli_fetch_object($qry);
        $res2= $res->doctor_name;
        $res3=$res->doc_registration_number;

        $qrymulti_time = mysqli_query($conn, "SELECT DISTINCT * FROM multi_doctortimeslots2  WHERE status='1' AND multi_id='$multi_id1'") or die(mysqli_error($conn)); 
        $resmulti = mysqli_fetch_object($qrymulti_time);

?>
    <tr>
        <td> <?=$i++;?> </td>
        <?php
            if($SessionUserId =="1"){
        ?>
        <td> <?=getUserNameByOrgId($conn, $resmultidoctor->org_id)?></td>
        <?php
            }
        ?>
        <td> <?=$res->doctor_name?>-<?=$res->doc_registration_number?></td>
        <td> <?=$resmultidoctor->from_date?> </td>
        <td> <?=$resmultidoctor->to_date?> </td>
        <td style="width: 100px;"> 
            <a class="has-icon text-dark me-3" data-bs-toggle="modal" data-bs-target="#staticBackdrop1" style="cursor:pointer" 
                onclick="viewmultidoctor(`<?=$resmultidoctor->multi_id?>`,
                                        `<?=$res->doctor_name?>-<?=$res->doc_registration_number?>`, 
                                        `<?=$resmultidoctor->from_date ?>`, 
                                        `<?=$resmultidoctor->to_date ?>`,
                                        `<?=$resmulti->start_time?>`,
                                        `<?=$resmulti->end_time?>`)"> 
                <i class="fas fa-eye fa-lg"></i> 
            </a>

            <a href="#" class="has-icon me-3" style="cursor:pointer;"
                onclick='editdoctorrange(`<?=$resmultidoctor->doctors_time_id ?>`,
                                            `<?=$resmultidoctor->available_date ?>`,
                                            `<?=$resmulti->multi_id ?>`,
                                            `<?=$resmultidoctor->doctorName_registrationNumber?>`,
                                            `<?=$resmultidoctor->from_date ?>`,
                                            `<?=$resmultidoctor->to_date ?>`,
                                            `<?=$resmultidoctor->selectedDays?>`,
                                            `<?=$resmulti->start_time?>`,
                                            `<?=$resmulti->end_time?>`,
                                            `<?=$resmultidoctor->org_id?>`)'>
                <i class="fa fa-edit fa-lg"></i> 
            </a>

            <a class="has-icon text-danger" style="cursor:pointer" 
                onclick="deleterange('<?=$resmultidoctor->multi_id?>',
                                        '<?=$resmultidoctor->doctorName_registrationNumber?>')">
                <i class="fa fa-trash fa-lg"></i> 
            </a>
        </td>
    </tr>
<?php } ?>
</tbody>                            
</table>