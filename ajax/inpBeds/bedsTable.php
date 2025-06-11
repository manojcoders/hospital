<?php
require_once "../../config/functions.php";

$SessionUserId = $_SESSION["security_id"];
$SessionRoleId = $_SESSION["role_id"];
$SessionOrgId = $_SESSION["org_id"];
?>



<div class="card-body" id="showSchemeData">
    <div class="col-12 col-md-12 table-responsive">
        <table class="table" id="tableExport1" style="width:100%;">
            <thead class="text-center">
                <tr id="schemeRow">
                    <th> S.No </th>
                    <?php if ($SessionUserId == "1") { ?>
                    <th> Organization </th>
                    <?php } ?>
                    <th> Floor </th>
                    <th> Ward </th>
                    <th> Room Number </th> 
                    <th> Bed Number </th>
                    <th> Bed Type </th>
                    <th> Price </th>
                    <!-- <th> Date </th>
                    <th> Doctor </th> -->
                    <th> Action </th>
                </tr>
            </thead>
            <tbody>
                <?php
                // $addorgid = " AND org_id='$SessionOrgId'";

                // if ($SessionUserId == "1") {
                //     $addorgid = "";
                // }

                $getInPatientData = mysqli_query($conn, "SELECT * FROM inp_beds, inp_wards, inp_bed_type WHERE inp_beds.ward_id = inp_wards.ward_id AND inp_beds.bed_type = inp_bed_type.bed_type_id AND inp_beds.status = '1'") or die(mysqli_error($conn));

                $i = 1;
                while (
                    $patientData = mysqli_fetch_object(
                        $getInPatientData
                    )
                ) { ?>
                <tr>
                    <td> <?= $i++ ?> </td>
                    <?php if ($SessionUserId == "1") { ?>
                    <td> <?= getUserNameByOrgId(
                        $conn,
                        $patientData->org_id
                    ) ?> </td>
                    <?php } ?>

                    <td> <?= $patientData->floor_number ?> </td>
                    <td> <?= $patientData->ward_name ?> </td>
                    <td> <?= $patientData->room_number ?> </td>
                    <td> <?= $patientData->bed_number ?> </td>
                    <td> <?= $patientData->bed_type_name ?> </td>
                    <td> <?= $patientData->bed_price ?> </td>
                    <!-- <td> <?= $patientData->admission_date ?> </td>
                    <td> <?= $patientData->doctor_name ?> </td> -->
                    <td class="text-center">
                        <a class="has-icon me-3" style="cursor:pointer;"
                            data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="editBeds('<?= $patientData->bed_id ?>', '<?= $patientData->org_id ?>', '<?= $patientData->floor_number ?>', '<?= $patientData->ward_id ?>', '<?= $patientData->room_number ?>', '<?= $patientData->bed_number ?>', '<?= $patientData->bed_type_id ?>', '<?= $patientData->bed_price ?>', 2 )">
                            <i class="fa fa-edit fa-lg"></i>
                        </a>
                        <a class="has-icon text-danger" style="cursor:pointer;"
                            onclick="deleteBed('<?= $patientData->bed_id ?>')">
                            <i class="fa fa-trash fa-lg"></i>
                        </a>
                    </td>
                </tr>
                <?php }
                ?>
            </tbody>
        </table>

    </div>
</div>