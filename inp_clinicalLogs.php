<!DOCTYPE html>
<html lang="en">
<head>
    <?php require_once("ajax/header.php"); ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
    <style>
        .nav-tabs {
            justify-content: flex-end;
        }
        .form-group { margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style">
            <li class="breadcrumb-item"><h4 class="page-title m-b-0">Clinical Logs</h4></li>
            <li class="breadcrumb-item"><a href="dashboard.php"><i class="bi bi-house-fill"></i></a></li>
            <li class="breadcrumb-item">Clinical</li>
            <li class="breadcrumb-item">Logs</li>
        </ul>

        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h5 class="me-auto m-0">Clinical Logs</h5>
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="staff-tab" data-bs-toggle="tab" data-bs-target="#staff" type="button" role="tab">Staff</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="doctor-tab" data-bs-toggle="tab" data-bs-target="#doctor" type="button" role="tab">Doctor</button>
                        </li>
                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content">
                        <!-- Staff Form -->
                        <div class="tab-pane fade show active" id="staff" role="tabpanel" aria-labelledby="staff-tab">
                            <form id="staffForm" method="POST" action="save_staff_log.php">
                                <div class="row">
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="staff_patient_id">Patient ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="staff_patient_id" name="patient_id" required>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="staff_application_id">Application ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="staff_application_id" name="application_id" required>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="staff_bed_id">Bed ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="staff_bed_id" name="bed_id" required>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="staff_shift">Shift <span class="text-danger">*</span></label>
                                        <select class="form-select" id="staff_shift" name="shift" required>
                                            <option value="">Select Shift</option>
                                            <option>Morning</option>
                                            <option>Afternoon</option>
                                            <option>Night</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="staff_role">Staff Role <span class="text-danger">*</span></label>
                                        <select class="form-select" id="staff_role" name="staff_role" required>
                                            <option value="">Select Role</option>
                                            <option>Nurse</option>
                                            <option>Aide</option>
                                            <option>Therapist</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="staff_name">Staff Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="staff_name" name="staff_name" required>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="staff_visit_datetime">Visit Date &amp; Time <span class="text-danger">*</span></label>
                                        <input type="datetime-local" class="form-control" id="staff_visit_datetime" name="visit_datetime" required>
                                    </div>
                                    <div class="form-group col-lg-12 col-sm-12">
                                        <label for="staff_notes">Notes</label>
                                        <textarea class="form-control" id="staff_notes" name="notes" rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="card-footer text-center">
                                    <!-- <button type="reset" class="btn btn-secondary me-2">Reset</button> -->
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                        <!-- Doctor Form -->
                        <div class="tab-pane fade" id="doctor" role="tabpanel" aria-labelledby="doctor-tab">
                            <form id="doctorForm" method="POST" action="save_doctor_log.php">
                                <div class="row">
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="doc_patient_id">Patient ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="doc_patient_id" name="patient_id" required>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="doc_application_id">Application ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="doc_application_id" name="application_id" required>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="doc_bed_id">Bed ID <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="doc_bed_id" name="bed_id" required>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="doctor_name">Doctor Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="doctor_name" name="doctor_name" required>
                                    </div>
                                    <div class="form-group col-lg-3 col-sm-12">
                                        <label for="doc_visit_datetime">Visit Date &amp; Time <span class="text-danger">*</span></label>
                                        <input type="datetime-local" class="form-control" id="doc_visit_datetime" name="visit_datetime" required>
                                    </div>
                                    <div class="form-group col-lg-12 col-sm-12">
                                        <label for="doc_notes">Notes</label>
                                        <textarea class="form-control" id="doc_notes" name="notes" rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="card-footer text-center">
                                    <!-- <button type="reset" class="btn btn-secondary me-2">Reset</button> -->
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once("ajax/footer.php"); ?>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var selectors = document.querySelectorAll('.choices-search');
        selectors.forEach(function(el) {
            new Choices(el, { searchEnabled: true, removeItemButton: el.multiple });
        });
    });
</script>
</body>
</html>
