<?php 
require_once("ajax/header.php"); 
session_start();
$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];
?>

<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Prescription Report</h1>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Filter</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if($SessionUserId == "1" && $SessionRoleId == "1") { ?>
                    <div class="form-group col-md-4">
                        <label>Organization</label>
                        <select class="form-control" id="org_id">
                            <option value="">Select</option>
                            <?php
                            $q = mysqli_query($conn, "SELECT * FROM organization WHERE status='1'");
                            while($row = mysqli_fetch_assoc($q)) {
                                echo "<option value='{$row['org_id']}'>{$row['organization_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <?php } ?>
                    <div class="form-group col-md-4">
                        <label>Start Date</label>
                        <input type="date" class="form-control" id="startdate">
                    </div>
                    <div class="form-group col-md-4">
                        <label>End Date</label>
                        <input type="date" class="form-control" id="enddate">
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Prescription List</h4>
            </div>
            <div class="card-body">
                <div id="prescriptionData" class="table-responsive"></div>
            </div>
        </div>
    </section>
</div>

<?php require_once("ajax/footer.php"); ?>

<script>
$(document).ready(function() {
    function fetchData() {
        let org_id = $('#org_id').val() || '<?=$SessionOrgId?>';
        let startdate = $('#startdate').val();
        let enddate = $('#enddate').val();

        $.ajax({
            url: 'ajax/inpatient/inp_prescriptionreports/inp_getprescriptionlist.php',
            type: 'POST',
            data: {
                org_id: org_id,
                startdate: startdate,
                enddate: enddate
            },
            success: function(response) {
                $('#prescriptionData').html(response);

                if ($.fn.DataTable.isDataTable('#prescriptionTable')) {
                    $('#prescriptionTable').DataTable().destroy();
                }

                $('#prescriptionTable').DataTable({
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 
                        {
                            extend: 'print',
                            title: 'Prescription Report',
                            customize: function (win) {
                                $(win.document.body).css('font-size', '10pt');
                                $(win.document.body).find('table').addClass('compact').css('font-size', 'inherit');
                            }
                        }
                    ]
                });
            },
            error: function() {
                $('#prescriptionData').html('<p>Error loading data.</p>');
            }
        });
    }

    $('#org_id, #startdate, #enddate').on('change', fetchData);

    // Initial load
    fetchData();
});
</script>
