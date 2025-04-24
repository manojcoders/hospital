<?php
require_once("../../config/functions.php");
?>

<table class="table" id="tableExport1" style="width:100%;">
    <thead class="text-center">
        <tr>
            <th> S.No </th>
            <th> Patient Name </th>
            <th> Appointment ID </th>
            <th> Patient UID </th>
            <th> Age </th>
            <th> Gender </th>
            <th> Prescription Date </th>
            <th> Mobile Number </th>
            <th> Actions </th>
        </tr>
    </thead>
    <tbody class="text-center">
        <?php
            $i = 1;
            $getPrescriptions = mysqli_query($conn, "SELECT * FROM prescripition WHERE status='1' ORDER BY 	prescription_id DESC") or die(mysqli_error($conn));
            while($prescription = mysqli_fetch_object($getPrescriptions)){
                $patientID = $prescription->patient_uid;
                $app = mysqli_query($conn, "SELECT * FROM prescripition p INNER JOIN appointment_online a   ON p.appoint_register_id = a.appoint_register_id  WHERE p.patient_uid = '$patientID'") or die(mysqli_error($conn));
                $appdata = mysqli_fetch_object($app);
                $mobile = $appdata->mobile_number;
        ?>
        <tr>            
            <td> <?= $i++ ;?> </td>
            <td><?= htmlspecialchars($prescription->patient_name) ?></td>
            <td><?= htmlspecialchars($prescription->appoint_register_id) ?></td>
            <td><?= htmlspecialchars($prescription->patient_uid) ?></td>
            <td><?= htmlspecialchars($prescription->age) ?></td>
            <td><?= htmlspecialchars($prescription->gender) ?></td>
            <td><?= htmlspecialchars($prescription->prescriptiondate) ?></td>
            <td><?= htmlspecialchars($mobile) ?></td>
            <td class="text-center">
                <ul class="navbar-nav">
                    <li class="dropdown">
                        <a href="#" data-bs-toggle="dropdown" class="nav-link" style="color:black">
                            <i class="fa fa-ellipsis-v"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-left">
                            <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="printPrescription('<?=$prescription->prescription_id?>','<?=$prescription->org_id?>', '<?=$prescription->appoint_register_id?>')">
                                <i class="fa fa-print"></i> Print
                            </a>
                            <a class="dropdown-item has-icon" style="cursor:pointer;" onclick="deletePrescription('<?=$prescription->prescription_id?>', '<?=$prescription->patient_name?>')">
                                <i class="fa fa-trash"></i> Delete
                            </a>
                        </div>
                    </li>
                </ul>
            </td>
        </tr>
        <?php 
            } 
        ?>
    </tbody>                            
</table>
