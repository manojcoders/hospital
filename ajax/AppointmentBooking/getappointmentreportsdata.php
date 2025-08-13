<?php
require_once("../../config/functions.php");
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
$startDate = $_POST['startdate'] ?? '';
$endDate = $_POST['enddate'] ?? '';
$orgid = $_POST['org_id'] ;


if (empty($startDate) && empty($endDate)) {
    $today = date('Y-m-d');
    $dateCondition = "appoint_date = '$today'";
} elseif (!empty($startDate) && empty($endDate)) {
    $dateCondition = "appoint_date >= '$startDate'";
} elseif (!empty($startDate) && !empty($endDate)) {
    $dateCondition = "appoint_date BETWEEN '$startDate' AND '$endDate'";
} else {
    $dateCondition = "1";
}
?>


<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th> S.No </th>
            <?php
                if($SessionUserId=="1"){
            ?>
            <th> Organization </th>
            <?php
                }
            ?>
            <th> Bill PDF & Print</th>
            <th> Appointment Id </th>
            <th> Registration Id </th>
            <th> Name </th>
            <th> Gender </th>
            <th> age </th>
            <th> Mobile </th>
            <th> Date </th>
            <th> Doctor Name </th>
            <th> Start & End Time </th>
        </tr>
    </thead>
    <tbody class="text-center">

<?php
if ($SessionUserId == "1" && $SessionRoleId == "1") {
    if($orgid){
        $getAppointmentData = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND org_id='$orgid' AND $dateCondition ORDER BY appoint_id DESC");
    }else{
        $getAppointmentData = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND $dateCondition ORDER BY appoint_id DESC");
    }
} else {
    if($orgid){
        $getAppointmentData = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND org_id='$orgid' AND $dateCondition ORDER BY appoint_id DESC");
    }else{
        $getAppointmentData = mysqli_query($conn, "SELECT * FROM appointment_online WHERE appoint_status='1' AND $dateCondition ORDER BY appoint_id DESC");
    }
}

$i = 1;
while($resAppointmentData = mysqli_fetch_object($getAppointmentData)){
?>
    <tr>
        <td> <?=$i++;?> </td>
       
        <td class="text-center"> 
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                    <i class="fas fa-paste" style="font-size: 24px;"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-center" style=" width:40px;">
                        <a href="billview.php?ItemId=<?=$resAppointmentData->appoint_id ?>" target="_blank" class="dropdown-item has-icon"><i class="far fa-file-pdf"></i> Bill PDF</a>
                        <a href="billPrint.php?ItemId=<?=$resAppointmentData->appoint_id ?>" target="_blank" class="dropdown-item has-icon"><i class="far fa-file-powerpoint"></i> Bill Print</a>
                    </div>
                </li>
            </ul>
       </td>    
       <?php
            if($SessionUserId=="1"){
        ?>
        <td> <?=getUserNameByOrgId($conn, $resAppointmentData->org_id)?> </td>
        <?php
            }
        ?>   
        <td> <?=$resAppointmentData->appoint_register_id?> </td>
        <td> <?=$resAppointmentData->appoint_unicode?> </td>
        <td> <?=$resAppointmentData->patient_name?> </td>
        <td> <?=$resAppointmentData->gender?> </td>
        <td> <?=$resAppointmentData->age?> </td>
        <td> <?=$resAppointmentData->mobile_number?> </td>
        <td> <?= $resAppointmentData->appoint_date?> </td>
        <?php
            // $getDoctor = mysqli_query($conn, "SELECT doctorName_registrationNumber FROM doctors_time_slot WHERE doctors_time_id='$resAppointmentData->doctor_name'");
            // $resDoctor=mysqli_fetch_object($getDoctor);
    
            $getDoctorName = mysqli_query($conn, "SELECT doctor_name FROM doctors WHERE doc_id='$resAppointmentData->doctor_name'");
            $resDoctorName=mysqli_fetch_object($getDoctorName);
        ?>
        <td> <?= $resDoctorName->doctor_name?> </td>
   
       <td> <?=$resAppointmentData->start_time  ?> / <?=$resAppointmentData->end_time?></td>
    </tr>

<?php } ?>

</tbody>                            
</table>