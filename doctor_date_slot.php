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
    margin-top: 20px;
}


</style>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Dashboard</h4>
            </li>
            <li class="breadcrumb-item active">Doctor Date Slot</li>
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
                    <h4>Doctor Date Slot</h4>
                </div>
                
                <form method="POST" id="doctordateslotformid" action="" enctype="multipart/form-data" class="" novalidation="">
                    <input type="hidden" name="hid_id" id="hid_id" value="" >
                    <div class="card-body">
                        <div class="row">
  
                        <div class="form-group col-lg-4 col-sm-12">
                                <label for="Doctor Name"> Doctor Name <span class="text-danger">*</span></label>
                                <span id="doctor"></span>
                                <input type="text" class="form-control" name="doctorname" id="doctorname" value="" title="Please Enter Valid Doctor Name" > 
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="From Date">From Date <span class="text-danger">*</span></label>
                                <span id="fromDate"></span>
                                <input type="date" class="form-control" name="fromdate" id="fromdate" value="">
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                            <label for="To Date" class="To Date">To Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" class="todate" name="todate" id="todate" value="" >
                            </div>

                            <div class="card-footer text-center">
                        <button class="btn btn-primary" name="doctordata" id="doctordata" value="">Assign Slot</button>
                    </div>
                        </div>
                    </div>

                </form>
            </div>

            <div class="card">
                <div class="card-header"> 
                    <h4>Doctor Date Slot List</h4>
                </div>     
                <div class="card-header">
               </div>
                <div class="card-body" id="doctordateslot">
                    <div class="col-12 col-md-12 table-responsive">
                        
                    </div>

                <form method="POST" id="inputid" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                    <div class="card-body">
                        <div class="row">
                        
                        </div>
                    </div>

                </form>
                
                </div>

            </div>
        </div>
        

        <form action="" method="POST" id="deletedoctorFormid">
            <input type="hidden" name="deletedoctorid" id="deletedoctorid" value="" /> 
        </form> 

            </div>
        </div>
        
    </section>

</div>

<?php require_once("ajax/footer.php") ?>


<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>


<script>

// get ajax start

    $("document").ready(function() {
        Getdoctordateslot();
    });

    function Getdoctordateslot() {
        $.ajax({
            url: 'ajax/doctordateslot/getdoctordateslot.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#doctordateslot").html(data);
                    document.getElementById("doctordateslotformid").reset();
                    $("#tabledoctordateslot1").dataTable({
                        retrieve: true,
                        dom: 'lBrftip',
                        buttons: [
                                    {
                                        extend: 'copy',
                                        exportOptions: {
                                        columns: [ 0, 1, 2, 3 ]
                                        },
                                    },
                                    {
                                        extend: 'excel',
                                        exportOptions: {
                                        columns: [ 0, 1, 2, 3 ]
                                        },
                                    },
                                    {
                                        extend: 'csv',
                                        exportOptions: {
                                        columns: [ 0, 1, 2, 3]
                                        },
                                    },
                                    {
                                        extend: 'pdf',
                                        exportOptions: {
                                        columns: [ 0, 1, 2, 3]
                                        },
                                    },
                                    {
                                        extend: 'print',
                                        exportOptions: {
                                        columns: [ 0, 1, 2, 3 ]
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

    $("#doctordateslotformid").submit(function(){
        event.preventDefault();
        var id = $("#hid_id").val();
        var doctorname = $("#doctorname").val();
        var fromdate = $("#fromdate").val();
        var todate = $("#todate").val();
    
        if(doctorname != "" && fromdate != "" && todate != "" ) {
            // alert(3);
            $.ajax({
                url: 'ajax/doctordateslot/insertdoctordateslot.php',
                type: 'POST',
                data: {
                    'hid_id':id,
                    'doctorname':doctorname,
                    'fromdate':fromdate,
                    'todate':todate
                },
                success: function(data) {
                    console.log(data);
                    if(data == 1) {
                        swal('', 'Doctor Date Slot Assigned Successfully', 'success');
                        Getdoctordateslot();
                    } else if(data == 2) {
                        swal('', 'Doctor Date Slot Updated Successfully', 'success');
                        Getdoctordateslot();
                    } 
                    else if(data == 3) {
                        swal('', "Doctor Date Slot Already Assigned ", "warning");
                    } 
                    else {
                        swal('','Error occured. Please try again', 'error')
                    }
                },
                error: function(err)  { 
                    console.log(err);
                }
            });
        } else {
            swal('', 'Please fill all the mandatory fields!','warning');
        }

    });

    // insert ajax end
  
    // edit ajax start

    function editdoctordateslot(id,doctorname,fromdate,todate) {
        $("#hid_id").val(id);
        $("#doctorname").val(doctorname);
        $("#fromdate").val(fromdate);
        $("#todate").val(todate);
    }

// edit ajax end

    // delete ajax start

    function deletedoctordateslot(id, doctorname) {    
        swal({
            title: "Are you sure?",
            text: "Do you wish to delete Doctor Date Slot Record!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/doctordateslot/deletedoctordateslot.php',
                    type: 'POST',
                    data: {
                        'id': id
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal("Doctor Date Slot Record", "Deleted Successfully");
                            Getdoctordateslot();
                        } else {
                            swal("error", "Error occured. please try again");
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                
                $('#deletedoctorid').val(id);
                swal('',' Deleted Successfully', 'success').then((result) => {
                    $('#deletedoctorFormid').submit();
                });
            }
        });
    }

// delete ajax end

// no spacing allowed for dates start

$(function () {
        $("#fromdate").keypress(function (e) {
            var keyCode = e.keyCode || e.which;
            $("#fromDate").html("");
            var regex = /^[A-Za-z. ]+$/;
            var isValid = regex.test(String.fromCharCode(keyCode));
            if (!isValid) {
                $("#fromDate").html("Only Alphabets allowed.");
            }
            return isValid;
    });
});


// no spacing allowed for dates end

// doctor name validation start

$(function () {
    $("#doctorname").keypress(function (e) {
        var keyCode = e.keyCode || e.which;
        $("#doctor").html("");
        var regex = /^[A-Za-z. ]+$/;
        var isValid = regex.test(String.fromCharCode(keyCode));
            if (!isValid) {
            $("#doctor").html("Only Alphabets allowed.");
        }
        return isValid;
    });
});


// doctor name validation end

// not allowed previous fromdate start

$(function(){
    var dtToday = new Date();

    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();

    var minDate= year + '-' + month + '-' + day;

    $('#fromdate').attr('min', minDate);
});

// not allowed previous fromdate end

// not allowed previous todate start

$(function(){
    var dtToday = new Date();

    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();

    var minDate= year + '-' + month + '-' + day;

    $('#todate').attr('min', minDate);
});

// not allowed previous todate end

</script>








