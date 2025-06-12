<?php
require_once("ajax/header.php");


?>
<style>
    .btn-group,
    .btn-group-vertical {
        position: relative;
        display: -webkit-inline-box;
        display: -ms-inline-flexbox;
        display: inline-flex;
        vertical-align: middle;
        margin-top: 20px;

    }

    input {
        position: relative;
    }

    input[type="date"]::-webkit-calendar-picker-indicator {
        background-position: right;
        background-size: auto;
        cursor: pointer;
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        top: 15px;
        width: auto;
    }

    .add_row {
        cursor: pointer;
        /* border-radius: 10px 10px 10px 10px; */
    }

    .nav-tabs {
        border: 0px solid;
    }

    .disabled-button {
        background-color: red;
        color: red;
        cursor: not-allowed;
    }

    .tabs {
        margin-left: 25px;
    }
</style>



<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Data Architecture</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            <li class="breadcrumb-item active">Data Menu</li>
            <li class="breadcrumb-item active">Add/Modify Data Architecture</li>
        </ul>

        <ul class="breadcrumb breadcrumb-style">
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">

                </div>
            </li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">

            <div class="tabs">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <input class="nav-link active" id="pills-ward-tab" data-bs-toggle="pill" data-bs-target="#pills-ward" name="add_ward_name" type="button" role="tab" aria-controls="pills-ward" aria-selected="true" value="Add Ward Name">
                    </li>
                    <li class="nav-item" role="presentation">
                        <input class="nav-link" id="pills-room-tab" data-bs-toggle="pill" data-bs-target="#pills-room" name="add_room_type" type="button" role="tab" aria-controls="pills-room" aria-selected="false" value="Add Room Type">
                    </li>
                    <li class="nav-item" role="presentation">
                        <input class="nav-link" id="pills-bed-tab" data-bs-toggle="pill" data-bs-target="#pills-bed" name="add_bed_type" type="button" role="tab" aria-controls="pills-bed" aria-selected="false" value="Add Bed Type">
                    </li>
                    <li class="nav-item" role="presentation">
                        <input class="nav-link" id="pills-package-tab" data-bs-toggle="pill" data-bs-target="#pills-package" name="add_package_type" type="button" role="tab" aria-controls="pills-package" aria-selected="false" value="Add Package Type">
                    </li>
                    <li class="nav-item" role="presentation">
                        <input class="nav-link" id="pills-scheme-tab" data-bs-toggle="pill" data-bs-target="#pills-scheme" name="add_scheme_type" type="button" role="tab" aria-controls="pills-scheme" aria-selected="false" value="Add Scheme Type">
                    </li>
                    <li class="nav-item" role="presentation">
                        <input class="nav-link" id="pills-facilities-tab" data-bs-toggle="pill" data-bs-target="#pills-facilities" name="add_facilities" type="button" role="tab" aria-controls="pills-facilities" aria-selected="false" value="Add Facilities">
                    </li>
                    <li class="nav-item" role="presentation">
                        <input class="nav-link" id="pills-procedure-tab" data-bs-toggle="pill" data-bs-target="#pills-procedure" name="add_procedure_type" type="button" role="tab" aria-controls="pills-procedure" aria-selected="false" value="Add Procedure Type">
                    </li>
                    <li class="nav-item" role="presentation">
                        <input class="nav-link" id="pills-roles-tab" data-bs-toggle="pill" data-bs-target="#pills-roles" name="add_roles_name" type="button" role="tab" aria-controls="pills-roles" aria-selected="false" value="Add Role Name">
                    </li>
                </ul>
            </div>
            <div class="tab-content" id="pills-tabContent">
                <!-- Ward Name Tab -->
                <div class="tab-pane fade show active" id="pills-ward" role="tabpanel" aria-labelledby="pills-ward-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Ward Name</h4>
                        </div>

                        <div class="tab-pane active" id="add_ward_name">
                            <form method="POST" id="WardNameForm" action="" enctype="multipart/form-data">
                                <input type="hidden" id="ward_id" name="ward_id">
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                        ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="organizations">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_ward" id="organizations_ward">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <input type="hidden" name="organizations" id="organizations_ward" value="<?= $SessionOrgId ?>">
                                        <?php
                                        }
                                        ?>

                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="ward_name">Ward Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="ward_name" id="ward_name" placeholder="Enter Ward Name" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="saveData" id="saveData">Submit</button>
                                    <button type="button" id="redSaveData" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4>Ward Name List</h4>
                        </div>

                        <div class="card-body" id="showWardNameData">
                            <div class="col-12 col-md-12 table-responsive">
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Add Room Type -->
                <div class="tab-pane fade" id="pills-room" role="tabpanel" aria-labelledby="pills-room-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Room Type</h4>
                        </div>

                        <div class="tab-pane active" id="add_room_type">
                            <form method="POST" id="RoomTypeForm" action="" enctype="multipart/form-data">
                                <input type="hidden" id="room_type_id" name="room_type_id">
                                <div class="card-body">
                                    <div class="row">
                                        <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="organizations_room">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_room" id="organizations_room">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php } else { ?>
                                            <input type="hidden" name="organizations" id="organizations_room" value="<?= $SessionOrgId ?>">
                                        <?php } ?>

                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="room_type">Room Type <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="room_type" id="room_type" placeholder="Enter Room Type" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="saveRoomType" id="saveRoomType">Submit</button>
                                    <button type="button" id="redSaveRoomType" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h4>Room Type List</h4>
                        </div>

                        <div class="card-body" id="showRoomTypeData">
                            <div class="col-12 col-md-12 table-responsive">
                                <!-- Room Type table will be shown here via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bed Type Tab -->
                <div class="tab-pane fade" id="pills-bed" role="tabpanel" aria-labelledby="pills-bed-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Bed Type</h4>
                        </div>

                        <div class="tab-pane active" id="add_bed_type">
                            <form method="POST" id="BedTypeForm" action="" enctype="multipart/form-data">
                                <input type="hidden" id="bed_type_id" name="bed_type_id">
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                        ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="organizations">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_bed" id="organizations_bed">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <input type="hidden" name="organizations" id="organizations_bed" value="<?= $SessionOrgId ?>">
                                        <?php
                                        }
                                        ?>

                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="bed_type">Bed Type <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="bed_type" id="bed_type" placeholder="Enter Bed Type" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="saveBedType" id="saveBedType">Submit</button>
                                    <button type="button" id="redSaveBedType" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Bed Type List</h4>
                        </div>

                        <div class="card-body" id="showBedTypeData">
                            <div class="col-12 col-md-12 table-responsive">
                                <!-- Bed Type table will be shown here via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Package Type Tab -->
                <div class="tab-pane fade" id="pills-package" role="tabpanel" aria-labelledby="pills-package-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Package Type</h4>
                        </div>

                        <div class="tab-pane active" id="add_package_type">
                            <form method="POST" id="PackageTypeForm" action="" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                        ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="organizations">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_package" id="organizations_package">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <input type="hidden" name="organizations" id="organizations_package" value="<?= $SessionOrgId ?>">
                                        <?php
                                        }
                                        ?>

                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="package_type">Package Type <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="package_type" id="package_type" placeholder="Enter Package Type" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="savePackageType" id="savePackageType">Submit</button>
                                    <button type="button" id="redSavePackageType" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Package Type List</h4>
                        </div>

                        <div class="card-body" id="showPackageTypeData">
                            <div class="col-12 col-md-12 table-responsive">
                                <!-- Package Type table will be shown here via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Scheme Type Tab -->
                <div class="tab-pane fade" id="pills-scheme" role="tabpanel" aria-labelledby="pills-scheme-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Scheme Type</h4>
                        </div>

                        <div class="tab-pane active" id="add_scheme_type">
                            <form method="POST" id="SchemeTypeForm" action="" enctype="multipart/form-data">
                                <input type="hidden" id="scheme_type_id" name="scheme_type_id" value="">
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                        ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="organizations">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_scheme" id="organizations_scheme">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <input type="hidden" name="organizations" id="organizations_scheme" value="<?= $SessionOrgId ?>">
                                        <?php
                                        }
                                        ?>

                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="scheme_type">Scheme Type <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="scheme_type" id="scheme_type" placeholder="Enter Scheme Type" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="saveSchemeType" id="saveSchemeType">Submit</button>
                                    <button type="button" id="redSaveSchemeType" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Scheme Type List</h4>
                        </div>
                        <div class="card-body" id="showSchemeTypeData">
                            <div class="col-12 col-md-12 table-responsive">
                                <!-- Facilities table will be shown here via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Facilities Tab -->
                <div class="tab-pane fade" id="pills-facilities" role="tabpanel" aria-labelledby="pills-facilities-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Facilities</h4>
                        </div>

                        <div class="tab-pane active" id="add_facilities">
                            <form method="POST" id="FacilitiesForm" action="" enctype="multipart/form-data">
                                <input type="hidden" id="facility_id" name="facility_id">
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                                        ?>
                                            <div class="form-group col-lg-4 col-sm-12">
                                                <label for="organizations">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_facilities" id="organizations_facilities">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php
                                        } else {
                                        ?>
                                            <input type="hidden" name="organizations" id="organizations_facilities" value="<?= $SessionOrgId ?>">
                                        <?php
                                        }
                                        ?>

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="facility_name">Facility Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="facility_name" id="facility_name" placeholder="Enter Facility Name" required>
                                        </div>

                                        <div class="form-group col-lg-4 col-sm-12">
                                            <label for="facility_cost">Facility Cost <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" name="facility_cost" id="facility_cost" placeholder="Enter Facility Cost" step="0.01" min="0" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="saveFacilities" id="saveFacilities">Submit</button>
                                    <button type="button" id="redSaveFacilities" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Facilities List</h4>
                        </div>

                        <div class="card-body" id="showFacilitiesData">
                            <div class="col-12 col-md-12 table-responsive">
                                <!-- Facilities table will be shown here via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Procedure Type Tab -->
                <div class="tab-pane fade" id="pills-procedure" role="tabpanel" aria-labelledby="pills-procedure-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Procedure Type</h4>
                        </div>

                        <div id="add_procedure_type">
                            <form method="POST" id="ProcedureTypeForm" action="" enctype="multipart/form-data">
                                <input type="hidden" id="procedure_type_id" name="procedure_type_id">
                                <div class="card-body">
                                    <div class="row">
                                        <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="organizations_procedure">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_procedure" id="organizations_procedure">
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php } else { ?>
                                            <input type="hidden" name="organizations" id="organizations_procedure" value="<?= $SessionOrgId ?>">
                                        <?php } ?>

                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="procedure_type_name">Procedure Type <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="procedure_type_name" id="procedure_type_name" placeholder="Enter Procedure Type" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="saveProcedureType" id="saveProcedureType">Submit</button>
                                    <button type="button" id="redSaveProcedureType" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h4>Procedure Type List</h4>
                        </div>

                        <div class="card-body" id="showProcedureTypeData">
                            <div class="col-12 col-md-12 table-responsive">
                                <!-- Procedure Type table will be shown here via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Roles Tab -->
                <div class="tab-pane fade" id="pills-roles" role="tabpanel" aria-labelledby="pills-roles-tab" tabindex="0">
                    <div class="card">
                        <div class="card-header">
                            <h4>Add Role Name</h4>
                        </div>

                        <div id="add_role_name">
                            <form method="POST" id="RoleNameForm" action="" enctype="multipart/form-data">
                                <input type="hidden" id="role_name_id" name="role_name_id" value="">
                                <div class="card-body">
                                    <div class="row">
                                        <?php if ($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                                            <div class="form-group col-lg-6 col-sm-12">
                                                <label for="organizations_role">Organization <span class="text-danger">*</span></label>
                                                <select class="form-control form-select" name="organizations_role" id="organizations_role" required>
                                                    <option value="">Select Organization</option>
                                                    <?php
                                                    $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                                    while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                                    ?>
                                                        <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php } else { ?>
                                            <input type="hidden" name="organizations" id="organizations_role" value="<?= $SessionOrgId ?>">
                                        <?php } ?>

                                        <div class="form-group col-lg-6 col-sm-12">
                                            <label for="role_name">Role Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="role_name" id="role_name" placeholder="Enter Role Name" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer text-center">
                                    <button type="submit" class="btn btn-primary" name="saveRole" id="saveRole">Submit</button>
                                    <button type="button" id="redSaveRole" class="btn btn-danger" style="display: none;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h4>Role List</h4>
                        </div>

                        <div class="card-body" id="showRoleNameData">
                            <div class="col-12 col-md-12 table-responsive">
                                <!-- Role table will be shown here via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>




            <!-- </div>   -->
            <form action="" method="POST" id="deleteWardNameForm">
                <input type="hidden" name="deleteWardNameForm" id="deleteWardNameForm" value="" />
            </form>
            <form action="" method="POST" id="deleteRoomTypeForm">
                <input type="hidden" name="deleteRoomTypeForm" id="deleteRoomTypeForm" value="" />
            </form>
            <form action="" method="POST" id="deleteBedTypeForm">
                <input type="hidden" name="deleteBedTypeForm" id="deleteBedTypeForm" value="" />
            </form>
            <form action="" method="POST" id="deletePackageTypeForm">
                <input type="hidden" name="deletePackageTypeForm" id="deletePackageTypeForm" value="" />
            </form>
            <form action="" method="POST" id="deleteSchemeTypeForm">
                <input type="hidden" name="deleteSchemeTypeForm" id="deleteSchemeTypeForm" value="" />
            </form>
            <form action="" method="POST" id="deleteFacilitiesForm">
                <input type="hidden" name="deleteFacilitiesForm" id="deleteFacilitiesForm" value="" />
            </form>
            <form action="" method="POST" id="deleteProcedureTypeForm">
                <input type="hidden" name="deleteProcedureTypeForm" id="deleteProcedureTypeForm" value="" />
            </form>
            <form action="" method="POST" id="deleteRoleNameForm">
                <input type="hidden" name="deleteRoleNameForm" id="deleteRoleNameForm" value="" />
            </form>
    </section>
</div>


<?php require_once("ajax/footer.php") ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.17.1/moment.min.js"></script>
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script> -->
<script>
    function GetWardName() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_dataarchitecture/GetWardName.php',
            type: 'GET',
            success: function(data) {
                if (data) {
                    $("#showWardNameData").html(data);
                    document.getElementById("WardNameForm").reset();
                    var buttons_array = [0, 1, 2];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3];
                    }
                    $("#tableExport1").dataTable({

                        retrieve: true,

                        dom: 'lBrftip',
                        buttons: [{
                                extend: 'copy',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'excel',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'csv',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                        ],
                    });
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    $(document).ready(function() {
        GetWardName();

        // Always use delegated event for dynamic content
        $(document).on('click', '#saveData', function(e) {
            e.preventDefault();

            var ward_id = $("#ward_id").val();
            var ward_name = $("#ward_name").val().trim();
            var org_id = ($("#organizations_ward").length > 0) ?
                $("#organizations_ward").val() :
                $("#organizations").val();
            console.log({
                ward_id,
                ward_name,
                org_id
            });
            if (ward_name == "") {
                swal('', "Please Enter Ward Name", 'warning');
                return false;
            }

            if (org_id == "") {
                swal('', "Please Select Organization", 'warning');
                return false;
            }

            $.ajax({
                url: 'ajax/inp_dataarchitecture/UpdateWardName.php',
                type: 'POST',
                data: {
                    ward_id: ward_id,
                    ward_name: ward_name,
                    org_id: org_id
                },
                success: function(data) {
                    console.log("AJAX response:", data); // <-- add this to debug

                    if (data == 1) {
                        swal('', "Added Successfully", 'success');
                        $("#WardNameForm")[0].reset();
                        GetWardName();
                    } else if (data == 2) {
                        swal('', "Updated Successfully", 'success');
                        $("#WardNameForm")[0].reset();
                        GetWardName();
                    } else if (data == 3) {
                        swal('', "Already Exists", 'warning');
                    } else {
                        swal('', 'Error. Please try again', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.log("AJAX error:", status, error);
                    console.log("Response:", xhr.responseText);
                }
            });
        });
    });

    function editWard(id, name, orgId) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        $('#ward_id').val(id);
        $('#ward_name').val(name);
        if ($("#organizations_ward").length > 0) {
            $("#organizations_ward").val(orgId);
        } else {
            $("#organizations").val(orgId);
        }
    }

    function deleteWard(id, name) {
        swal({
            title: `Are you sure you want to delete ward: ${name}?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_dataarchitecture/DeleteWardName.php',
                    type: 'POST',
                    data: {
                        ward_id: id
                    },
                    success: function(response) {
                        swal('', 'Ward deleted successfully', 'success');
                        GetWardName();
                    },
                    error: function() {
                        swal('', 'Error deleting ward.', 'error');
                    }
                });
            }
        });
    }

    $(document).ready(function() {
        GetRoomType(); // Load room types initially
    });

    // Fetch and show room types
    function GetRoomType() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_dataarchitecture/GetRoomType.php',
            type: 'GET',
            success: function(data) {
                console.log(data);
                if (data) {
                    $("#showRoomTypeData").html(data);
                    document.getElementById("RoomTypeForm").reset();

                    var buttons_array = [0, 1, 2];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3];
                    }

                    $("#tableExport8").DataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [{
                                extend: 'copy',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'excel',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'csv',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            }
                        ]
                    });
                }
            },
            error: function(err) {
                console.log("Fetch Error: ", err);
            }
        });
    }

    // Submit Room Type
    $('#RoomTypeForm').on('submit', function(e) {
        e.preventDefault();
        console.log("Room Type:", $('#room_type').val());
        console.log("Org ID:", $('#organizations_room').val());

        $.ajax({
            url: 'ajax/inp_dataarchitecture/UpdateRoomType.php',
            type: 'POST',
            data: {
                room_type: $('#room_type').val(), // ✅ required
                room_type_id: $('#room_type_id').val(), // optional
                organizations_room: $('#organizations_room').val() // ✅ required
            },
            success: function(response) {
                console.log(response);
                if (response == 1) {
                    swal('', 'Room Type added successfully!', 'success');
                } else if (response == 2) {
                    swal('', 'Room Type updated successfully!', 'success');
                } else if (response == 3) {
                    swal('', 'Room Type already exists!', 'warning');
                } else {
                    swal('', 'Error saving data.', 'error');
                }
                GetRoomType();
            },
            error: function() {
                swal('', 'AJAX error.', 'error');
            }
        });
    });

    // Edit Room Type
    function editRoomType(id, name, org_id) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        $('#room_type_id').val(id);
        $('#room_type').val(name);
        $('#organizations_room').val(org_id).change();
    }

    // Delete Room Type
    function deleteRoomType(id, name) {
        swal({
            title: `Are you sure you want to delete the room type: ${name}?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_dataarchitecture/DeleteRoomType.php',
                    type: 'POST',
                    data: {
                        room_type_id: id
                    },
                    success: function(response) {
                        if (response === 'success') {
                            GetRoomType();
                            swal('', 'Room Type deleted successfully.', 'success');
                        } else {
                            swal('', 'Deletion failed.', 'error');
                        }
                    },
                    error: function() {
                        swal('', 'AJAX error.', 'error');
                    }
                });
            }
        });
    }

    $(document).ready(function() {
        GetBedType(); // Load the table initially
    });

    function GetBedType() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_dataarchitecture/GetBedType.php',
            type: 'GET',
            success: function(data) {
                console.log(data);
                if (data) {
                    $("#showBedTypeData").html(data);
                    document.getElementById("BedTypeForm").reset();

                    var buttons_array = [0, 1, 2];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3];
                    }

                    $("#tableExport2").DataTable({ // make sure "DataTable" is capitalized properly
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [{
                                extend: 'copy',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'excel',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'csv',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: buttons_array
                                }
                            }
                        ]
                    });
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    function editBedType(id, name, org_id) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        $('#bed_type_id').val(id);
        $('#bed_type').val(name);
        $('#organizations_bed').val(org_id).change();
    }

    function deleteBedType(id, name) {
        swal({
            title: `Are you sure you want to delete the bed type: ${name}?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_dataarchitecture/DeleteBedType.php',
                    type: 'POST',
                    data: {
                        bed_type_id: id
                    },
                    success: function(response) {
                        if (response === 'success') {
                            GetBedType();
                            swal('', 'Bed Type deleted successfully.', 'success');
                        } else {
                            swal('', 'Deletion failed.', 'error');
                        }
                    },
                    error: function() {
                        swal('', 'AJAX error.', 'error');
                    }
                });
            }
        });
    }

    $('#BedTypeForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: 'ajax/inp_dataarchitecture/UpdateBedType.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response == 1) {
                    swal('', 'Bed Type added successfully!', 'success');
                } else if (response == 2) {
                    swal('', 'Bed Type updated successfully!', 'success');
                } else if (response == 3) {
                    swal('', 'Bed Type already exists!', 'warning');
                } else {
                    swal('', 'Error saving data.', 'error');
                }
                GetBedType();
            },
            error: function() {
                swal('', 'AJAX error.', 'error');
            }
        });
    });

    $(document).ready(function() {
        GetPackageType();
    });

    function GetPackageType() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_dataarchitecture/GetPackageType.php',
            type: 'GET',
            success: function(data) {
                $("#showPackageTypeData").html(data);
                document.getElementById("PackageTypeForm").reset();

                var buttons_array = [0, 1, 2];
                if (org_id == "0") buttons_array = [0, 1, 2, 3];

                $("#tableExport3").dataTable({
                    retrieve: true,
                    dom: 'lBrftip',
                    buttons: [{
                            extend: 'copy',
                            exportOptions: {
                                columns: buttons_array
                            }
                        },
                        {
                            extend: 'excel',
                            exportOptions: {
                                columns: buttons_array
                            }
                        },
                        {
                            extend: 'csv',
                            exportOptions: {
                                columns: buttons_array
                            }
                        },
                        {
                            extend: 'pdf',
                            exportOptions: {
                                columns: buttons_array
                            }
                        },
                        {
                            extend: 'print',
                            exportOptions: {
                                columns: buttons_array
                            }
                        }
                    ]
                });
            },
            error: function(err) {
                console.log(err);
            }
        });
    }
    $("#PackageTypeForm").on("submit", function(e) {
        e.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: 'ajax/inp_dataarchitecture/UpdatePackageType.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response == 1) {
                    swal('', 'Package Type added successfully.', 'success');
                } else if (response == 2) {
                    swal('', 'Package Type updated successfully.', 'success');
                } else if (response == 3) {
                    swal('', 'Package Type already exists.', 'warning');
                } else {
                    swal('', 'Error occurred.', 'error');
                }

                GetPackageType();
            },
            error: function(err) {
                console.log(err);
            }
        });
    });

    function editPackageType(id, name, orgId) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        $("#package_type").val(name);
        $("#organizations_package").val(orgId);
        $('<input>').attr({
            type: 'hidden',
            id: 'package_type_id',
            name: 'package_type_id',
            value: id
        }).appendTo('#PackageTypeForm');
    }

    function deletePackageType(id, name) {
        swal({
            title: `Are you sure you want to delete '${name}'?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_dataarchitecture/DeletePackageType.php',
                    type: 'POST',
                    data: {
                        package_type_id: id
                    },
                    success: function(res) {
                        if (res.trim() == "success") {
                            swal('', 'Deleted successfully.', 'success');
                            GetPackageType();
                        } else {
                            swal('', 'Error deleting record.', 'error');
                        }
                    },
                    error: function(err) {
                        console.log(err);
                        swal('', 'AJAX error occurred.', 'error');
                    }
                });
            }
        });
    }

    function GetSchemeType() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_dataarchitecture/GetSchemeType.php',
            type: 'GET',
            success: function(data) {
                console.log(data);
                if (data) {
                    $("#showSchemeTypeData").html(data);
                    document.getElementById("SchemeTypeForm").reset();
                    var buttons_array = [0, 1, 2];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3];
                    }
                    $("#tableExport4").dataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [{
                                extend: 'copy',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'excel',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'csv',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                        ],
                    });
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    $(document).ready(function() {
        GetSchemeType();

        $(document).on('click', '#saveSchemeType', function(e) {
            e.preventDefault();

            var scheme_type_id = $("#scheme_type_id").val();
            var scheme_type = $("#scheme_type").val().trim();
            var org_id = ($("#organizations_scheme").length > 0) ?
                $("#organizations_scheme").val() :
                $("#organizations").val();

            console.log({
                scheme_type_id,
                scheme_type,
                org_id
            });

            if (scheme_type == "") {
                swal('', "Please Enter Scheme Type", 'warning');
                return false;
            }

            if (org_id == "") {
                swal('', "Please Select Organization", 'warning');
                return false;
            }

            $.ajax({
                url: 'ajax/inp_dataarchitecture/UpdateSchemeType.php',
                type: 'POST',
                data: {
                    scheme_type_id: scheme_type_id,
                    scheme_type: scheme_type,
                    org_id: org_id
                },
                success: function(data) {
                    console.log("AJAX response:", data);

                    if (data == 1) {
                        swal('', "Added Successfully", 'success');
                        $("#SchemeTypeForm")[0].reset();
                        GetSchemeType();
                    } else if (data == 2) {
                        swal('', "Updated Successfully", 'success');
                        $("#SchemeTypeForm")[0].reset();
                        GetSchemeType();
                    } else if (data == 3) {
                        swal('', "Already Exists", 'warning');
                    } else {
                        swal('', 'Error. Please try again', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.log("AJAX error:", status, error);
                    console.log("Response:", xhr.responseText);
                }
            });
        });
    });

    function editSchemeType(id, name, orgId) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        $('#scheme_type_id').val(id);
        $('#scheme_type').val(name);
        if ($("#organizations_scheme").length > 0) {
            $("#organizations_scheme").val(orgId);
        } else {
            $("#organizations").val(orgId);
        }
    }

    function deleteSchemeType(id, name) {
        swal({
            title: `Are you sure you want to delete scheme type: ${name}?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_dataarchitecture/DeleteSchemeType.php',
                    type: 'POST',
                    data: {
                        scheme_type_id: id
                    },
                    success: function(response) {
                        swal('', 'Scheme Type deleted successfully', 'success');
                        GetSchemeType();
                    },
                    error: function() {
                        swal('', 'Error deleting scheme type.', 'error');
                    }
                });
            }
        });
    }

    function GetFacilities() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_dataarchitecture/GetFacilities.php',
            type: 'GET',
            success: function(data) {
                console.log(data);
                if (data) {
                    $("#showFacilitiesData").html(data);
                    document.getElementById("FacilitiesForm").reset();
                    $("#facility_id").val('');

                    var buttons_array = [0, 1, 2];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3];
                    }

                    $("#tableExport5").dataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [{
                                extend: 'copy',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'excel',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'csv',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                        ],
                    });
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }
    $(document).ready(function() {
        GetFacilities();

        $(document).on("click", "#saveFacilities", function(e) {
            e.preventDefault();

            var facility_id = $("#facility_id").val();
            var facility_name = $("#facility_name").val().trim();
            var facility_cost = $("#facility_cost").val();
            var org_id = ($("#organizations_facilities").length > 0) ?
                $("#organizations_facilities").val() :
                $("#organizations").val();

            if (facility_name == "") {
                swal('', "Please Enter Facility Name", 'warning');
                return false;
            }

            if (facility_cost == "") {
                swal('', "Please Enter Facility Cost", 'warning');
                return false;
            }

            if (org_id == "") {
                swal('', "Please Select Organization", 'warning');
                return false;
            }

            $.ajax({
                url: 'ajax/inp_dataarchitecture/UpdateFacilities.php',
                type: 'POST',
                data: {
                    facility_id: facility_id,
                    facility_name: facility_name,
                    facility_cost: facility_cost,
                    organizations_facilities: org_id
                },
                success: function(data) {
                    console.log("AJAX response:", data);

                    if (data == 1) {
                        swal('', "Added Successfully", 'success');
                    } else if (data == 2) {
                        swal('', "Updated Successfully", 'success');
                    } else if (data == 3) {
                        swal('', "Already Exists", 'warning');
                        return;
                    } else {
                        swal('', "Error. Please try again", 'error');
                    }

                    $("#FacilitiesForm")[0].reset();
                    $("#facility_id").val('');

                    GetFacilities();
                },
                error: function(xhr, status, error) {
                    console.log("AJAX error:", status, error);
                    console.log("Response:", xhr.responseText);
                }
            });
        });
    });

    function editFacility(id, name, cost, org_id) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        $('#facility_id').val(id);
        $('#facility_name').val(name);
        $('#facility_cost').val(cost);

        if ($("#organizations_facilities").length > 0) {
            $("#organizations_facilities").val(org_id);
        } else {
            $("#organizations").val(org_id);
        }
    }

    function deleteFacility(id, name) {
        swal({
            title: `Are you sure you want to delete facility: ${name}?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_dataarchitecture/DeleteFacilities.php',
                    type: 'POST',
                    data: {
                        facility_id: id
                    },
                    success: function(response) {
                        if (response.trim() === "success") {
                            swal('', 'Facility deleted successfully', 'success');
                            GetFacilities();
                        } else {
                            swal('', 'Failed to delete facility', 'error');
                        }
                    },
                    error: function() {
                        swal('', 'Error deleting facility.', 'error');
                    }
                });
            }
        });
    }

    function GetProcedureType() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_dataarchitecture/GetProcedureType.php',
            type: 'GET',
            success: function(data) {
                console.log("AJAX response data:", data);
                if (data) {
                    $("#showProcedureTypeData").html(data);
                    console.log($("#tableExport6").length); // Should log 1 if the table exists

                    // Destroy existing DataTable if already initialized
                    if ($.fn.DataTable.isDataTable("#tableExport6")) {
                        $('#tableExport6').DataTable().destroy();
                    }

                    var buttons_array = [0, 1, 2];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3];
                    }

                    // Re-initialize DataTable
                    $("#tableExport6").DataTable({
                        dom: 'lBrftip',
                        buttons: [{
                                extend: 'copy',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'excel',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'csv',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                        ],
                    });
                }
            },
            // error: function (err) {
            //     console.log("AJAX Error:", err);
            // }
            error: function(xhr, status, error) {
                console.error("AJAX error:", status, error);
                console.error("Response Text:", xhr.responseText);
            }
        });
    }
    $(document).ready(function() {
        GetProcedureType();

        $(document).on('click', '#saveProcedureType', function(e) {
            e.preventDefault();

            var procedure_type_id = $("#procedure_type_id").val();
            var procedure_type_name = $("#procedure_type_name").val().trim();
            var org_id = ($("#organizations_procedure").length > 0) ?
                $("#organizations_procedure").val() :
                $("#organizations").val();

            console.log({
                procedure_type_id,
                procedure_type_name,
                org_id
            });

            if (procedure_type_name == "") {
                swal('', "Please Enter Procedure Type", 'warning');
                return false;
            }

            if (org_id == "") {
                swal('', "Please Select Organization", 'warning');
                return false;
            }

            $.ajax({
                url: 'ajax/inp_dataarchitecture/UpdateProcedureType.php',
                type: 'POST',
                data: {
                    procedure_type_id: procedure_type_id,
                    procedure_type: procedure_type_name,
                    org_id: org_id
                },
                success: function(data) {
                    console.log("AJAX response:", data);

                    if (data == 1) {
                        swal('', "Added Successfully", 'success');
                        $("#ProcedureTypeForm")[0].reset();
                        GetProcedureType();
                    } else if (data == 2) {
                        swal('', "Updated Successfully", 'success');
                        $("#ProcedureTypeForm")[0].reset();
                        GetProcedureType();
                    } else if (data == 3) {
                        swal('', "Already Exists", 'warning');
                    } else {
                        swal('', 'Error. Please try again', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.log("AJAX error:", status, error);
                    console.log("Response:", xhr.responseText);
                }
            });
        });
    });

    function editProcedureType(id, name, orgId) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        $('#procedure_type_id').val(id); // Must be set here
        $('#procedure_type_name').val(name);
        if ($("#organizations_procedure").length > 0) {
            $("#organizations_procedure").val(orgId);
        } else {
            $("#organizations").val(orgId);
        }
    }

    function deleteProcedureType(id, name) {
        swal({
            title: `Are you sure you want to delete procedure type: ${name}?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_dataarchitecture/DeleteProcedureType.php',
                    type: 'POST',
                    data: {
                        id: id
                    },
                    success: function(response) {
                        swal('', 'Procedure Type deleted successfully', 'success');
                        GetProcedureType();
                    },
                    error: function() {
                        swal('', 'Error deleting Procedure Type.', 'error');
                    }
                });
            }
        });
    }

    function GetRoleName() {
        var org_id = '<?= $SessionOrgId ?>';

        $.ajax({
            url: 'ajax/inp_dataarchitecture/GetRoleName.php',
            type: 'GET',
            success: function(data) {
                console.log(data);
                if (data) {
                    $("#showRoleNameData").html(data);
                    document.getElementById("RoleNameForm").reset();
                    var buttons_array = [0, 1, 2];
                    if (org_id == "0") {
                        buttons_array = [0, 1, 2, 3];
                    }
                    $("#tableExport7").dataTable({

                        retrieve: true,

                        dom: 'lBrftip',
                        buttons: [{
                                extend: 'copy',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'excel',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'csv',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'pdf',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: buttons_array
                                },
                            },
                        ],
                    });
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }
    $(document).ready(function() {
        GetRoleName();

        $(document).on('click', '#saveRole', function(e) {
            e.preventDefault();

            var role_name_id = $("#role_name_id").val(); // your hidden input
            var role_name = $("#role_name").val().trim();
            var org_id = ($("#organizations_role").length > 0) ? $("#organizations_role").val() : "<?= $SessionOrgId ?>";

            if (role_name === "") {
                swal('', "Please Enter Role Name", 'warning');
                return false;
            }

            if (org_id === "") {
                swal('', "Please Select Organization", 'warning');
                return false;
            }

            $.ajax({
                url: 'ajax/inp_dataarchitecture/UpdateRoleName.php',
                type: 'POST',
                data: {
                    role_name_id: role_name_id,
                    role_name: role_name,
                    org_id: org_id
                },
                success: function(data) {
                    console.log("AJAX response:", data);

                    if (data == 1) {
                        swal('', "Added Successfully", 'success');
                        $("#RoleNameForm")[0].reset();
                        GetRoleName();
                    } else if (data == 2) {
                        swal('', "Updated Successfully", 'success');
                        $("#RoleNameForm")[0].reset();
                        GetRoleName();
                    } else if (data == 3) {
                        swal('', "Already Exists", 'warning');
                    } else {
                        swal('', 'Error. Please try again', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.log("AJAX error:", status, error);
                    console.log("Response:", xhr.responseText);
                }
            });
        });
    });

    function editRoleName(id, name, orgId) {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
        $('#role_name_id').val(id);
        $('#role_name').val(name);
        if ($("#organizations_role").length > 0) {
            $("#organizations_role").val(orgId);
        }
    }

    function deleteRoleName(id, name) {
        swal({
            title: `Are you sure you want to delete role: ${name}?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/inp_dataarchitecture/DeleteRoleName.php',
                    type: 'POST',
                    data: {
                        id: id
                    },
                    success: function(response) {
                        swal('', 'Role deleted successfully', 'success');
                        GetRoleName();
                    },
                    error: function() {
                        swal('', 'Error deleting role.', 'error');
                    }
                });
            }
        });
    }
</script>