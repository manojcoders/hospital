<?php
require_once("ajax/header.php");

?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Doctor</h4>
            </li>
            <li class="breadcrumb-item active">Prescription Report</li>
        </ul>
        
        <ul class="breadcrumb breadcrumb-style" >
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">
                    
                </div>
            </li>
        </ul>

        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Prescription Report</h4>
                </div>
                
                <form method="POST" id="form_Id" action="" enctype="multipart/form-data" class="" novalidation="">
                    <input type="hidden" name="hiddenreport_id" id="hiddenreport_id" value="" >
                    <div class="card-body">
                        <div class="row">
                            
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="Date Range"> From Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="c" id="dateRange" value="" required> 
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="Next Visit"> To Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="next_visit" id="next_visit" value="" required> 
                            </div>
                            
                            <div class="form-group col-lg-2 col-sm-12">
                                <button class="btn btn-primary" style="margin-top: 25px;" name="generate" id="generate" value="">Generate</button>
                           </div>

                        </div>
                    </div>

                </form>
            </div>

            <div class="card">
                <div class="card-header"> 
                </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tabledata1" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                    <th>ID</th>
                                    <th>Medicine</th>
                                    <th>Prescriptions</th>
                                    <th>Patients</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody id="prescriptionreport">

                            </tbody>                            
                        </table>
                        
                    </div>
                
                </div>

            </div>
        </div>
        

        <form action="" method="POST" id="deleteform_id">
            <input type="hidden" name="delete_Id" id="deleteId" value="" />
        </form> 

            </div>
        </div>
        
    </section>


</div>

<?php require_once("ajax/footer.php")?>

<script>

    $("document").ready(function() {
        Getprescriptionreport();
    });

    function Getprescriptionreport() {
        // alert(1);
        $.ajax({
            url: 'ajax/prescription_report/getprescriptionreport.php',
            type: 'GET',
            success: function(data) {
                console.log(data);
                if(data) {
                    $("#prescriptionreport").html(data);
                    document.getElementById("form_Id").reset();
                    $("#tabledata1").dataTable().destroy();
                    $("#tabledata1").dataTable({
                        dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });
                }
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }

//     $("#form_Id").submit(function(){
//        alert(2);
//         var emr_id = $("#hiddenreport_id").val();
//         var medicine_name = $("#medicine_name").val();

//         if(dateRange != "" && next_visit != "" && medicine_name != "") {
//             alert(3);
//             event.preventDefault();
//             $.ajax({
//                 url: 'ajax/prescription_report/insertprescriptionreport.php',
//                 type: 'POST',
//                 data: {
//                     'hiddenreport_id':emr_id,
//                     'medicine_name':medicine_name
//                 },
//                 success: function(data) {
//                     // alert(4);
//                     console.log(data);
//                     // return;
//                     if(data == 1) {
//                         swal('', ' Added Successfully', 'success');
//                         Getprescriptionreport();
//                         // $('#formid').load('prescription_emr.php');
//                     } else if(data == 2) {
//                         swal('', ' Updated Successfully', 'success');
//                         Getprescriptionreport();
//                     } else {
//                         swal('','Error occured. Please try again', 'error')
//                     }
//                 },
//                 error: function(err)  {
//                     alert(5);
//                     console.log(err);
//                 }
//             });
//         }

//     })

// function editprescriptionreport(id,medicine_name) {
//         $("#hiddenreport_id").val(emr_id);
//         $("#medicine_name").val(medicine_name);
//     }

// function deleteprescriptionreport(id, medicine_name) {
//         swal({
//             title: "Are you sure?",
//             text: "Do you wish to delete Prescription EMR List!",
//             icon: "warning",
//             buttons: true,
//             dangerMode: true,
//         }).then((willDelete) => {
//             if (willDelete) {
//                 $.ajax({
//                     url: 'ajax/prescription_report/deleteprescription_report.php',
//                     type: 'POST',
//                     data: {
//                         'hiddenreport_id': emr_id
//                     },
//                     success: function(data) {
//                         if(data == 1) {
//                             swal(' Deleted Successfully', 'success');
//                             Getprescriptionreport();
//                         } else {
//                             swal('','Error occured. Please try again', 'error')
//                         }
//                     },
//                     error: function(err)  {
//                         console.log(err);
//                     }
//                 });
                
//                 $('#delete_Id').val(emr_id);
//                 swal('',' Deleted Successfully', 'success').then((result) => {
//                     $('#deleteform_id').submit();
//                 });
//             }
//         });
//     }
</script>

<!-- javascript start -->

<!-- <script>
    $("#dateRange").daterangepicker();
</script> -->

<!-- javascript end -->
