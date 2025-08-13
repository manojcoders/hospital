<?php
require_once("ajax/header.php");

?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Service</h4>
            </li>
            <li class="breadcrumb-item active">Add/Modify Medicine</li>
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
                    <h4>Medicine</h4>
                </div>
                
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="">
                    <input type="hidden" name="menu_id" id="menu_id" value="" >
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="medicine_name"> Medicine <span class="text-danger">*</span> </label>
                                <input class="form-control" name="medicieneName" id="medicieneName" pattern="[A-Za-z0-9]+" value="" required>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="MedicineCost"> Medicine Cost <span class="text-danger">*</span> </label>
                                <input type="number" class="form-control" name="MedicineCost" id="MedicineCost" step="0.5" min="1" max="1000" value="" required>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="dose_d"> Medicine Timing <span class="text-danger">*</span> </label>
                                <select class="form-control form-select" name="PatientDose" id="PatientDose" required>
                                    <option value=""> Select Option </option>
                                    <option value="1-0-0"> 1-0-0 </option>
                                    <option value="0-1-0"> 0-1-0 </option>
                                    <option value="0-0-1"> 0-0-1 </option>
                                    <option value="1-1-0"> 1-1-0 </option>
                                    <option value="1-0-1"> 1-0-1 </option>
                                    <option value="0-1-1"> 0-1-1 </option>
                                    <option value="1-1-1"> 1-1-1 </option>

                                </select>
                            </div>
                            
                            <!-- <div class="form-group col-lg-4 col-sm-12">
                                <label for="menu_web_url"> Timing </label>
                                <input type="text" class="form-control" name="timing" id="timing" value="" >
                            </div> -->

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="dose_d"> Food Medicine <span class="text-danger">*</span> </label>
                                <select class="form-control form-select" name="timing" id="timing" required>
                                    <option value=""> Select Option </option>
                                    <option value="Empty Stomach"> Empty Stomach </option>
                                    <option value="After Breakfast"> After Breakfast </option>
                                    <option value="Before Breakfast"> Before Breakfast </option>
                                    <option value="After Lunch"> After Lunch </option>
                                    <option value="Before Lunch"> Before Lunch </option>
                                    <option value="After Dinner"> After Dinner </option>
                                    <option value="Before Dinner"> Before Dinner </option>

                                </select>
                            </div>
                            
                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="menu_order"> Duration <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="duration" id="duration" pattern="[A-Za-z]+" value="" required>
                            </div>
                            
                             <div class="form-group col-lg-2 col-sm-12">
                                <label for="web_class_name"> Frequency <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="frequency" id="frequency" value="" required>                               
                            </div>
                            
                            <div class="form-group col-lg-8 col-sm-12">
                                <label for="web_icon">  Description </label>
                                <input type="text" class="form-control" name="note" id="note" value="" >
                            </div>

                        </div>
                    </div>

                    <div class="card-footer text-center">
                        <button class="btn btn-primary" name="saveData" id="saveData" value="">Submit</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Medicine List</h4>
                </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tableExportP" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                <th> S.No </th>
                                    <th> Medicine </th>
                                    <th> Medicine Cost </th>
                                    <th> Dose</th>
                                    <th> Food Medicine </th>
                                    <th> Duration </th>
                                    <th> Frequency </th>
                                    <th> Description </th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody id="showPData">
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
        getpriscription();
    });

    function getpriscription() {
        $.ajax({
            url: 'ajax/medicine/GetMenu.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#showPData").html(data);
                    document.getElementById("FormId").reset();
                    
                    $("#tableExportP").dataTable().destroy();
                    $("#tableExportP").dataTable({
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

    $("#FormId").submit(function() {
        var menu_id = $("#menu_id").val();
        var medicieneName = $("#medicieneName").val();
        var MedicineCost = $("#MedicineCost").val();
        var PatientDose = $("#PatientDose").val();
        var timing = $("#timing").val();
        var duration = $("#duration").val();
        var frequency = $("#frequency").val();
        var note = $("#note").val();

        if(medicieneName != "" && PatientDose != "" && duration != "") {
            event.preventDefault();
            $.ajax({
                url: 'ajax/medicine/addpatient.php',
                type: 'POST',
                data: {
                    'menu_id': menu_id,
                    'medicieneName': medicieneName,
                    'MedicineCost': MedicineCost,
                    'PatientDose': PatientDose,
                    'timing': timing,
                    'duration': duration,
                    'frequency': frequency,
                    'note': note
                },
                success: function(data) {
                    if(data == 1) {
                        swal('', 'Record Added Successfully', 'success');
                        getpriscription();
                    } else if(data == 2) {
                        swal('', 'Record Updated Successfully', 'success');
                        getpriscription();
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

    function editP(menu_id, medicieneName,MedicineCost,PatientDose,timing,duration,frequency,note) {
        $("#menu_id").val(menu_id);
        $("#medicieneName").val(medicieneName);
        $("#MedicineCost").val(MedicineCost);
        $("#PatientDose").val(PatientDose);
        $("#timing").val(timing);
        $("#duration").val(duration);
        $("#frequency").val(frequency);
        $("#note").val(note);
    }

    function deleteP(menu_id, medicieneName) {
        swal({
            title: "Are you sure?",
            text: "Do you really want to delete Medicine Record!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/medicine/delete.php',
                    type: 'POST',
                    data: {
                        'menu_id': menu_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal('', 'Record Deleted Successfully', 'success');
                            getpriscription();
                        } else {
                            swal('','Error occured. Please try again', 'error')
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                
                $('#deleteID').val(menu_id);
                swal('',  'Record Deleted Successfully', 'success').then((result) => {
                    $('#deleteFormId').submit();
                });
            }
        });
    }
</script>