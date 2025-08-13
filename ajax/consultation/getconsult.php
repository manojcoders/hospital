<?php
require_once("../../config/config.php");
?>


<table class="table" id="tableExport1" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                    <th> S.No </th>
                                    <th> Patient Name </th>
                                    <th> Date </th>
                                    <th> Contact </th>
                                    <th> Doctor </th>
                                    <th> Avalabilty Time </th>
                                    <th> Consultation_fee </th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody id="showMenusData" style="text-align:center">
                        

<?php
$getAdminconsult = mysqli_query($conn, "SELECT * FROM consultation WHERE status='1' ORDER BY consul_id DESC") or die(mysqli_error($conn));
$i = 1;
while($resAdminconsult = mysqli_fetch_object($getAdminconsult)){
?>
    <tr>
        <td> <?=$i++;?> </td>
        <td> <?=$resAdminconsult->patient_name?> </td>
        <td> <?=$resAdminconsult->date?> </td>
        <td> <?=$resAdminconsult->contact?> </td>
        <td> <?=$resAdminconsult->doctor_name?> </td>
        <td> <?=$resAdminconsult->avalabilty_time?> </td>   
        <td> <?=$resAdminconsult->consul_fee?> </td>

        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" onclick='editMenus(`<?=$resAdminconsult->consul_id?>`,`<?=$resAdminconsult->patient_name ?>`, `<?=$resAdminconsult->date ?>`, `<?=$resAdminconsult->contact ?>`, `<?=$resAdminconsult->consul_fee ?>`, `<?=$resAdminconsult->doctor_name ?>`, `<?=$resAdminconsult->avalabilty_time ?>`)'> <i class="fa fa-edit"></i> Update</a>
                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deleteMenus('<?=$resAdminconsult->consul_id?>', '<?=$resAdminconsult->patient_name ?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div>
                </li>
            </ul>
        </td>
    </tr>


<?php } ?>

</tbody>                            
</table>




