<?php
require_once("../../config/functions.php");

$getAdminPatients = mysqli_query($conn, "SELECT * FROM patients WHERE status='1' ORDER BY patient_id DESC") or die(mysqli_error($conn));
$i = 1;
while($resAdminPatients = mysqli_fetch_object($getAdminPatients)){
?>
    <tr>
        <td> <?=$i++;?> </td>
        <td> <?=$resAdminPatients->patientName?> </td>
        <td> <?=$resAdminPatients->Gender ?> </td>
        <td> <?=$resAdminPatients->age?> </td>
        <td> <?=$resAdminPatients->mobile?> </td>
        <td class="text-center">
            <ul class="navbar-nav">
                <li class="dropdown">
                    <!-- <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-left">
                        <a href="#" class="dropdown-item has-icon" onclick='editPatients(`<?=$resAdminPatients->patient_id?>`, `<?=$resAdminPatients->patientName ?>`, `<?=$resAdminPatients->Gender ?>`, `<?=$resAdminPatients->age?>`, `<?=$resAdminPatients->mobile ?>`, `<?=$resAdminPatients->email ?>`, `<?=$resAdminPatients->height ?>`, `<?=$resAdminPatients->weight ?>`, `<?=$resAdminPatients->existingID ?>`, `<?=$resAdminPatients->bloodGroup ?>`, `<?=$resAdminPatients->referredBy ?>`, `<?=$resAdminPatients->channel ?>`, `<?=$resAdminPatients->address ?>`)'> <i class="fa fa-edit"></i> Update</a>
                        <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deletePatient('<?=$resAdminPatients->patient_id?>', '<?=$resAdminPatients->patientName ?>')"> <i class="fa fa-trash"></i> Delete</a>
                    </div> -->
                </li>
            </ul>
        </td>
    </tr>
<?php } ?>







