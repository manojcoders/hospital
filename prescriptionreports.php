<?php
require_once("ajax/header.php");

?>

<style>
    .btn-group, .btn-group-vertical {
    position: relative;
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    vertical-align: middle;
    margin-top: 15px;
}
</style>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
        <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Prescription</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
                <li class="breadcrumb-item active">Reports</li>
            <li class="breadcrumb-item active">Prescription List</li>
        </ul>
        
        <ul class="breadcrumb breadcrumb-style" >
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">
                    
                </div>
            </li>
        </ul>
            <div class="card">
                <div class="card-header">
                    <h4>Prescription List</h4>
                </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive" id="showpData">
                </div>
            </div>

        </div>
        

        <form action="" method="POST" id="deleteFormId">
            <input type="hidden" name="deleteID" id="deleteID" value="" />
        </form>

    </section>

</div>



<?php require_once("ajax/footer.php") ?>

<script>

$("document").ready(function() {
    getPrescriptionList();
});


    var org_id = '<?=$SessionOrgId ?>';
    function getPrescriptionList() {
    $.ajax({
        url: 'ajax/prescription_report/getprescriptionlist.php',
        type: 'GET',
        success: function(data) {
            console.log(data);
            if(data) {
                $("#showpData").html(data);
                var buttons_array =  [0, 1, 2, 3, 4, 5, 6, 7]; 
                    if(org_id == "0"){
                        buttons_array = [0, 1, 2, 3, 4, 5, 6, 7, 8];
                        }
                $("#tableExport1").dataTable({
                    retrieve: true,
                    dom: 'lBrftip',
                    buttons: [
                                {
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
        error: function(err)  {
            console.log(err);
        }
    });
}


      function deletePrescription(prescription_id, patient_name) {

        swal({
            title: "Are you sure?",
            text: "Do you wish to delete Prescription !",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/prescription_report/deleteprescription.php',
                    type: 'POST',
                    data: {
                        'prescription_id': prescription_id,
                        'patient_name': patient_name
                    },
                    success: function(data) {
                        
                        if(data == 1) {
                            swal(''," Deleted Successfully", 'success');
                            getPrescriptionList();
                        } else {
                            swal('','Error occured. Please try again', 'error')
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                
                $('#deleteID').val(support_id);
                swal(''," Deleted Successfully", 'success').then((result) => {
                    $('#deleteFormId').submit();
                });
            }
        });
    }

    function printPrescription(prescription_id,org_id, appoint_register_id) {
        if (org_id && appoint_register_id && prescription_id) {
            window.open("patientPrescription.php?ItemId=" + prescription_id+" & OrgID=" + org_id, "_blank");
        } else {
            swal("Error!", "Something went wrong. Please try again.", "error");
        }
    }

</script>