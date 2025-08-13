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
            <th> Type </th>
            <?php
                if($SessionUserId =="1"){
            ?>
            <th> Organization Name</th>
            <?php
                }
            ?>
            
            <th> Name</th>
            <th>Doctors Available Date </th> 
            <!-- <th>Time Slots</th> -->
            <th> Action </th>
        </tr>
    </thead>
    <tbody style="text-align:center">                              
        <?php
            if($SessionUserId == "1" && $SessionRoleId=="1"){
                $getdoctor = mysqli_query($conn, "SELECT DISTINCT * FROM doctors_time_slot WHERE status='1'  ORDER BY doctors_time_id  DESC") or die(mysqli_error($conn));
            } else{
                $getdoctor = mysqli_query($conn, "SELECT DISTINCT * FROM doctors_time_slot WHERE status='1' AND org_id='$SessionOrgId' ORDER BY doctors_time_id  DESC") or die(mysqli_error($conn));
            }
            $i = 1;
            while($resdoctor = mysqli_fetch_object($getdoctor)){
                if($resdoctor->doctortime_type == 'Daily') {
                    $type = 'Per-Day';
                } else if($resdoctor->doctortime_type == 'Range') {
                    $type = 'Range';
                }

                $doc_id=$resdoctor->doctorName_registrationNumber;
                $qry = mysqli_query($conn, "SELECT DISTINCT * FROM doctors  WHERE status='1' AND doc_id='$doc_id'") or die(mysqli_error($conn));
                    $res = mysqli_fetch_object($qry);
                    $res2= $res->doctor_name;

                    $res3=$res->doc_registration_number;

                $qrymulti = mysqli_query($conn,"SELECT DISTINCT * FROM multi_doctortimeslots WHERE status='1' AND org_id='$SessionOrgId' AND multi_id ='$resdoctor->multi_id' ") or die(mysqli_error($conn));
                $resmulti = mysqli_fetch_object($qrymulti);
        ?>
        <tr>
            <td> <?=$i++;?> </td>
            <td> <?= $type ?> </td>
            <?php
                if($SessionUserId=="1"){
            ?>
            <td> <?=getUserNameByOrgId($conn, $resdoctor->org_id)?></td>
            <?php
                }
            ?>
            <td> <?=$res->doctor_name?>-<?=$res->doc_registration_number?></td>
            <td> <?=$resdoctor->available_date?> </td>

            <td style="width: 100px;">
                <?php $type = $resdoctor->doctortime_type; ?>
                
                <a class="has-icon text-dark me-3" data-bs-toggle="modal" data-bs-target="#staticBackdrop" style="cursor:pointer;" 
                    onclick="viewdoctor(`<?=$resdoctor->doctors_time_id?>`,
                                        `<?=$res->doctor_name?>-<?=$res->doc_registration_number?>`, 
                                        `<?=$resdoctor->available_date ?>`,
                                        `<?=$resdoctor->starting_Time?>`,
                                        `<?=$resdoctor->ending_Time?>`)">
                    <i class="fas fa-eye fa-lg"></i>
                </a>

                <?php if ($type != "Range") { ?>
                    <a class="has-icon me-3" href="#" style="cursor:pointer;" 
                        onclick='editdoctor(`<?=$resdoctor->doctors_time_id?>`,
                                            `<?=$resdoctor->doctorName_registrationNumber?>`, 
                                            `<?=$resdoctor->available_date ?>`,
                                            `<?=$resdoctor->starting_Time?>`,
                                            `<?=$resdoctor->ending_Time?>`,
                                            `<?=$resdoctor->org_id?>`)'>
                        <i class="fa fa-edit fa-lg"></i>
                    </a>
                    <a class="has-icon text-danger" href="#" style="cursor:pointer;" 
                        onclick="deletedoctor('<?=$resdoctor->doctors_time_id?>',
                                            '<?=$resmulti->multi_id?>',
                                            '<?=$resdoctor->doctorName_registrationNumber?>')">
                        <i class="fa fa-trash fa-lg"></i>
                    </a>
                <?php 
                } else {
                ?>
                <a class="has-icon text-danger" href="#" style="cursor:pointer;" 
                    onclick="deletedoctor('<?=$resdoctor->doctors_time_id?>',
                                        '<?=$resmulti->multi_id?>',
                                        '<?=$resdoctor->doctorName_registrationNumber?>')">
                    <i class="fa fa-trash fa-lg"></i>
                </a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </tbody>                            
</table>


