<?php
require_once("ajax/header.php");

?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Appointment</h4>
            </li>
            <li class="breadcrumb-item active">Appointment Pending List</li>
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
                    <h4>Appointment Pending List</h4>
                </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tableExport1" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                <th> S.No </th>
                                    <th>PatientName </th>
                                    <th>Phonenumber </th>
                                    <th>Medical Specialtis</th>
                                    <th>Doctors Names </th>
                                    <th>preferred language</th>
                                    <th>Appointment Booking date</th>
                                    <th>Available Time</th>
                                    <!-- <th>created_by</th> -->
                                    <th>Booking Status</th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody id="showMenusData">
                            </tbody>                            
                        </table>
                        
                    </div>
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
        GetMenus();
    });

    function GetMenus() {
        $.ajax({
            url: 'ajax/AppointmentBooking/getdata.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#showMenusData").html(data);
                    document.getElementById("FormId").reset();
                    
                    $("#tableExport1").dataTable().destroy();
                    $("#tableExport1").dataTable({
                        dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel', 'pdf', 'print'
                        ],
                        
                    });
                }
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }

  

    function delete1(app_id, ap_name) {
        // alert(menu_id, menu_name);
        swal({
            title: "Are you sure?",
            text: "Do you want to delete Apponiment Record ",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/AppointmentBooking/Approveddelete.php',
                    type: 'POST',
                    data: {
                        'app_id':app_id
                    },
                   
                    success: function(data) {
                       
                        if(data == 1) {
                            swal('',  ' Deleted Successfully', 'success');
                            GetMenus();
                        } else {
                            swal('','Error occured. Please try again', 'error')
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                
                $('#deleteID').val(app_id);
                swal('', ' Deleted Successfully', 'success').then((result) => {
                    $('#deleteFormId').submit();
                });
            }
        });
    }
    function approval(app_id, ap_name) {
        // alert(menu_id, menu_name);
        swal({
            title: "Are you sure?",
            text: "Do you want to approved Apponiment  ",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/AppointmentBooking/Approved.php',
                    type: 'POST',
                    data: {
                        'app_id':app_id
                    },
                   
                    success: function(data) {
                       
                        if(data == 1) {
                            swal('',  ' Approved Successfully', 'success');
                            GetMenus();
                        } else {
                            swal('','Error occured. Please try again', 'error')
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                
                $('#deleteID1').val(app_id);
                swal('', ' Approved Successfully', 'success').then((result) => {
                    $('#deleteFormId1').submit();
                });
            }
        });
    }
</script>