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
                    <th> Action </th>
                    <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                    <th> Organization </th>
                    <?php } ?>
                    <th> Floor </th>
                    <th> Ward </th>
                    <th> Room Number </th> 
                    <th> Room Type </th> 
                    <th> Bed Number </th>
                    <th> Bed Type </th>
                    <th> Price </th>
                    <!-- <th> Date </th>
                    <th> Doctor </th> -->
                </tr>
            </thead>
            <tbody>
                <?php
                // $addorgid = " AND org_id='$SessionOrgId'";

                // if ($SessionUserId == "1") {
                //     $addorgid = "";
                // }

                $orgFilter = ($SessionUserId != "1" && $SessionRoleId != "1") ? "AND inp_beds.org_id = '$SessionOrgId'" : "";

                $query = "
                    SELECT 
                        inp_beds.*, 
                        inp_wards.ward_name, 
                        inp_bed_type.bed_type_name,
                        inp_floor.floor_name, 
                        inp_room_types.room_type_name, 
                        inp_room_no.room_no_name, 
                        inp_bed_no.bed_no_name
                    FROM inp_beds
                    LEFT JOIN inp_wards ON inp_beds.ward_id = inp_wards.ward_id
                    LEFT JOIN inp_bed_type ON inp_beds.bed_type_id = inp_bed_type.bed_type_id
                    LEFT JOIN inp_floor ON inp_beds.floor_id = inp_floor.floor_id
                    LEFT JOIN inp_room_types ON inp_beds.room_type_id = inp_room_types.room_type_id
                    LEFT JOIN inp_room_no ON inp_beds.room_no_id = inp_room_no.room_no_id
                    LEFT JOIN inp_bed_no ON inp_beds.bed_no_id = inp_bed_no.bed_no_id
                    WHERE inp_beds.status = '1' $orgFilter
                ";

                $getInPatientData = mysqli_query($conn, $query) or die(mysqli_error($conn));

                $i = 1;
                while (
                    $patientData = mysqli_fetch_object(
                        $getInPatientData
                    )
                ) { ?>
                <tr>
                    <td  class="text-center"> <?= $i++ ?> </td>
                    <td class="text-center">
                        <a class="has-icon me-3" style="cursor:pointer;"
                            data-bs-toggle="modal" data-bs-target="#exampleModal" 
                            onclick="editBeds(
                                    '<?= $patientData->bed_id ?>',
                                    '<?= $patientData->org_id ?>',
                                    '<?= $patientData->floor_id ?>',
                                    '<?= $patientData->ward_id ?>',
                                    '<?= $patientData->room_type_id ?>',
                                    '<?= $patientData->room_no_id ?>',
                                    '<?= $patientData->bed_no_id ?>',
                                    '<?= $patientData->bed_no_name ?>',
                                    '<?= $patientData->bed_type_id ?>',
                                    '<?= $patientData->bed_price ?>',
                                    2
                                )"
                            >
                            <i class="fa fa-edit fa-lg"></i>
                        </a>
                        <a class="has-icon text-danger" style="cursor:pointer;" onclick="deleteBed('<?= $patientData->bed_id ?>')">
                            <i class="fa fa-trash fa-lg"></i>
                        </a>

                    </td>
                    <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                    <td  class="text-center"> <?= getUserNameByOrgId(
                        $conn,
                        $patientData->org_id
                    ) ?> </td>
                    <?php } ?>

                    <td class="text-center"><?= $patientData->floor_name ?></td>
                    <td class="text-center"><?= $patientData->ward_name ?></td>
                    <td class="text-center"><?= $patientData->room_no_name ?></td>
                    <td class="text-center"><?= $patientData->room_type_name ?></td>
                    <td class="text-center"><?= $patientData->bed_no_name ?></td>
                    <td class="text-center"><?= $patientData->bed_type_name ?></td>
                    <td class="text-center" ><?= $patientData->bed_price ?></td>
                    
                </tr>
                <?php }
                ?>
            </tbody>
        </table>

    </div>
</div>