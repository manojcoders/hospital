<?php
require_once("../../config/functions.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>
 <table class="table" id="tableExport1" >
        <thead class="text-center">
            <tr>
            <th> S.No </th>
            <?php
                if($SessionUserId=="1"){
            ?>
                <th>Organization Name</th>
            <?php
                }
            ?>
                <th>Registration Number</th>
                <th>Doctors Name </th>
                <th>Doctor Type </th>


                <th> Gender </th>
                <th>Phone Number </th>
                <th>Doctor Email</th>
                <th>Departments</th>
                <th>Doctor Specialization </th>
                <th>Services</th>
                <th>Doctor Fee </th>
                <th> Action </th>
            </tr>
        </thead>
            <tbody  class="text-center" >
                                                    
                <?php
                if($SessionUserId == "1" && $SessionRoleId=="1"){
                    $getdoctor = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' ORDER BY doc_id DESC") or die(mysqli_error($conn));
                } else{
                    $getdoctor = mysqli_query($conn, "SELECT * FROM doctors WHERE status='1' AND org_id='$SessionOrgId' ORDER BY doc_id DESC") or die(mysqli_error($conn));
                }
                $i = 1;
                while($resdoctor = mysqli_fetch_object($getdoctor)){

                    $doctor_services = $resdoctor->doctor_services;

                    $ids = explode(',', $doctor_services); 
                    $sanitized_ids = array_map(function($id) use ($conn) {
                        return mysqli_real_escape_string($conn, trim($id));
                    }, $ids);
                    $ids_str = implode(',', $sanitized_ids);
                    $sql = "SELECT service_name FROM services WHERE service_id IN ($ids_str)";
                    $getsariviesdata = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                    $getsarviesvie = array();
                    while ($res1 = mysqli_fetch_object($getsariviesdata)) {
                        $service_name = $res1->service_name;
                        $getsarviesvie[] = $service_name;
                    }
                     $all_service_names = implode(', ', $getsarviesvie);
                    
                     $doctor_specialization = $resdoctor->doctor_specialization;
                     
                    
                     $idss = explode(',', $doctor_specialization);
                     $sanitized_idss = array_map(function($id) use ($conn) {
                         return mysqli_real_escape_string($conn, trim($id));
                     }, $idss);
                     $ids_strsp = implode(',', $sanitized_idss); $sql2 = "SELECT specialtisname FROM specialtis WHERE specialtis_id IN ($ids_strsp)";
                     $getsariviesdata1 = mysqli_query($conn, $sql2) or die(mysqli_error($conn));
                    
                     $getsarviesvie1 = array();
                     while ($res2 = mysqli_fetch_object($getsariviesdata1)) {
                         $specialization_name = $res2->specialtisname;
                         $getsarviesvie1[] = $specialization_name;
                     } 
                     
                     $all_specialtisname = implode(', ', $getsarviesvie1);
                ?>
                <tr>
                    <td> <?=$i++;?> </td>
                    <?php
                        if($SessionUserId=="1"){
                    ?>
                    <td> <?=getUserNameByOrgId($conn, $resdoctor->org_id)?> </td>
                    <?php
                        }
                    ?>
                    <td> <?=$resdoctor->doc_registration_number?> </td>
                    <td> <?=$resdoctor->doctor_name?> </td>
                    <td> <?=$resdoctor->doctor_type?> </td>

                    <td><?=$resdoctor->gender?></td>
                    <td> <?=$resdoctor->phone_number?></td>
                    <td> <?=$resdoctor->email?></td>
                    <td> <?=getDepartmentById($conn,$resdoctor->departments)?> </td>
                    <td> <?php echo $all_specialtisname?> </td>
                    <td> <?php echo $all_service_names;?> </td>
                   
                    <td> <?=$resdoctor->doctor_fee?> </td>
                    <td class="text-center">
                        <a class="has-icon me-3" style="cursor:pointer;"
                        onclick='editdoctor(`<?=$resdoctor->doc_id?>`,`<?=$resdoctor->doc_registration_number?>`, `<?=$resdoctor->doctor_name ?>`, `<?=$resdoctor->doctor_type ?>`, `<?=$resdoctor->gender ?>`, `<?=$resdoctor->phone_number ?>`, `<?=$resdoctor->email?>`,`<?=$resdoctor->departments?>`, `<?=$resdoctor->doctor_specialization ?>`, `<?=$resdoctor->doctor_services?>`,`<?=$resdoctor->doctor_fee?>`,`<?=$resdoctor->doctor_charge ?>`,`<?=$resdoctor->doctor_visit_charge ?>`,`<?=$resdoctor->time_slot_duration ?>`,`<?=$resdoctor->details?>`,`<?=$resdoctor->org_id?>`)'>
                            <i class="fa fa-edit fa-lg"></i> 
                        </a>
                        <a class="has-icon text-danger" style="cursor:pointer;"
                        onclick="deletedoctor('<?=$resdoctor->doc_id?>', '<?=$resdoctor->doctor_name ?>')">
                            <i class="fa fa-trash fa-lg"></i>
                        </a>
                    </td>
                </tr>
            <?php
            }
        
            ?>
     </tbody>                            
 </table>
