<?php
require_once("ajax/header.php");


?>
<!-- <div class="card-header">
<marquee style="background-color:yellow;">
<h6 id="annoucement"> well come to  page </h6>
</marquee>

</div> -->
<!-- Main Content -->
<div class="main-content">
    <section class="section">
    
        <ul class="breadcrumb breadcrumb-style">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Advised visits</h4>
            </li>
            <li class="breadcrumb-item active">Advised visits</li>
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
                    <h4>Advised visits</h4>
                </div>
                
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="" >
                    <input type="hidden" name="advised_id" id="advised_id" value="" >
                    <div class="card-body">
                        <div class="row">
                        <!-- <div class="form-group col-lg-4 col-sm-12">
                                <label for=""> Patient name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="Patient-name" id="Patient-name" required>
                                   
                            </div> -->
                            

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for=""> Next visits date<span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="newbook_date" id="newbook_date" required>
                                   
                            </div>
                            
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for=""> Next visits-Time <span class="text-danger">*</span></label>
                                <input type="Time" class="form-control" name="newweb_time" id="newweb_time" value="" required >
                            </div>

                        </div>
                    </div>

                    <div class="card-footer text-center">
                        <button class="btn btn-primary" name="saveData" id="saveData" value="">Generate</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>visites Booking list</h4>
                </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tableExport1" style="width:100%;">
                            <thead class="">
                                <tr>
                                <th> S.No </th>
                                    <th>PatientName </th>
                                    <th>Phonenumber </th>
                                    <th>Doctors Names </th>
                                    <th> last visiting date</th>
                                    <th>next visiting date</th>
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
        

        <form action="" method="POST" id="deleteId">
            <input type="hidden" name="deleteID" id="deleteID" value="" />
        </form>
        <form action="" method="POST" id="deleted1">
            <input type="hidden" name="deleteID1" id="deleteID1" value="" />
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
            url: 'ajax/AppointmentBooking/getadvised.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#showMenusData").html(data);
                    document.getElementById("FormId").reset();
                    
                    $("#tableExport1").dataTable().destroy();
                    $("#tableExport1").dataTable({
                        dom:'Bfrtip',
                        buttons: [ 'copy','excel', 'pdf', 'print'
                        ],
                        "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
                    });
                }
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }

    

    $("#FormId").submit(function() {
        var advised_id = $("#advised_id").val();
       
        var newbook_date = $("#newbook_date").val();
        var newweb_time = $("#newweb_time").val();

        if(newbook_date  != "" && newweb_time != "" ) {
            event.preventDefault();
            $.ajax({
                url: 'ajax/AppointmentBooking/insertnewvisit.php',
                type: 'POST',
                data: {
                    'advised_id': advised_id,
                   
                    'newbook_date':newbook_date,
                    'newweb_time':newweb_time
                },
                
                success: function(data) {
                    alert(data)
                    if(data == 1) {
                        swal('', ' Added Successfully', 'success');
                        GetMenus();
                    } else if(data == 2) {
                        swal('', ' Updated Successfully', 'success');
                        GetMenus();
                    } else {
                        swal('','Error occured. Please try again', 'error')
                    }
                },
                error: function(err)  {
                    console.log(err);
                }
            });
        }

    })

    function edit(newbook_date, newweb_time) {
        $("#advised_id").val(advised_id);
       
        $("#newbook_date").val(newbook_date);
        $("#newweb_time").val(newweb_time);
    }

    function delete1(advised_id) {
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
                        'advised_id':advised_id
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
                
                $('#deleteID').val(advised_id);
                swal('', ' Deleted Successfully', 'success').then((result) => {
                    $('#deleteFormId').submit();
                });
            }
        });
    }
    function approval(advised_id) {
        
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
                        'advised_id':advised_id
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
                
                $('#deleteID1').val(advised_id);
                swal('', ' Approved Successfully', 'success').then((result) => {
                    $('#deleteFormId1').submit();
                });
            }
        });
    }
</script> 