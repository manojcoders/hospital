<?php
require_once("ajax/header.php");

?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">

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
                <h4 class="page-title m-b-0">Rx Groups</h4>
                </li>
                <li class="breadcrumb-item">
                    <a href="dashboard.php">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                    </a>
                </li>
                <li class="breadcrumb-item">Services</li>
                <li class="breadcrumb-item">Add & Modify Rx Groups</li>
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
                        <h4>RX Groups</h4>
                    </div>
                    <form method="POST" id="FormId" action="" enctype="multipart/form-data"  >
                        <input type="hidden" name="medicine_id[]" id="rx_group_id" value="" >
                        <div class="card-body" id="card">
                            <div class="row">
                                <div class="form-group col-lg-3 col-sm-12">
                                    <label for="rx_group_name"> RX-Group Name <span class="text-danger">*</span> </label>
                                    <input class="form-control" name="rx_group_name[]" id="rx_group_name" >
                                </div>
                                <?php 
                                $SessionUserId = $_SESSION['security_id'];
                                $SessionRoleId = $_SESSION['role_id'];
                                $SessionOrgId = $_SESSION['org_id'];

                                if($SessionUserId == "1" && $SessionRoleId=="1"){
                                ?>
                                <div class="form-group col-lg-3 col-sm-12">
                                    <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                    <select class="form-control form-select" name="organizations" id="organizations" onchange="RangeOrgBymadicines()">
                                        <option value="">Select Organization</option>
                                        <?php
                                        $GetOrganization=mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                        while($ResOrganization=mysqli_fetch_object($GetOrganization)){
                                        ?>
                                            <option value="<?= $ResOrganization->org_id?>"><?= $ResOrganization->organization_name?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <?php
                                }
                                ?> 
                            </div>
                            <div class="form-group col-lg-12 col-sm-10 "  style="float:right; padding-right:24px">
                                    <a href="javascript:void(0)" class="add-more-form float-end btn btn-primary" id="addbtn_id"><i class=" fas fa-plus"></i>
                                    </a>
                                </div>
                        <div class="adding-new-record card-body">
                            <div class="row ">
                                <div class="form-group col-lg-3 col-sm-12">
                                    <label for="depart">  Medicine <span class="text-danger" onchange="gettype(id)">*</span> </label>
                                    <select class="form-control form-select medicine"  name="medicine[]" id="medicine" >
                                    </select>
                                </div>
                                <div class="form-group col-lg-3 col-sm-12 ">
                                    <label for="type"> Medicine Type <span class="text-danger" >*</span> </label>
                                    <select class="form-control form-select type" name="type[]" id="type">
                                    </select>
                                </div>
                                <div class="form-group col-lg-3 col-sm-12 ">
                                    <label for="dose_d"> Unit  <span class="text-danger">*</span> </label>
                                    <select class="form-control form-select unit" name="unit[]" id="unit" >
                                    </select>
                                </div>
                                <div class="form-group col-lg-3 col-sm-12 ">
                                <label for="dosage"> Dosage <span class="text-danger">*</span> </label>
                                    <select class="form-control form-select dosage" name="dosage[]" id="dosage" >
                                    </select>
                                </div> 
                                <div class="form-group col-lg-3 col-sm-12 ">
                                    <label for="when"> In-take-period <span class="text-danger">*</span> </label>
                                    <select class="form-control form-select" name="when[]" id="when" multiple>
                                    </select>
                                </div>
                                <div class="form-group col-lg-3 col-sm-12 ">
                                    <label for="time"> Time <span class="text-danger">*</span> </label>
                                    <select class="form-control form-select time" name="time[]" id="time" >
                                    </select>
                                </div>
                                <div class="form-group col-lg-3 col-sm-12">
                                    <label for="frequency">  Frequency <span class="text-danger">*</span> </label>
                                    <select class="form-control form-select frequency"  name="frequency[]" id="frequency" >
                                    </select>
                                </div>
                                <div class="form-group col-lg-3 col-sm-12">
                                    <label for="duration"> Duration <span class="text-danger">*</span> </label>
                                    <input class="form-control" name="duration[]" id="duration" value="">
                                </div>
                                <div class="form-group col-lg-3 col-sm-12">
                                    <label for="quantity"> Quantity <span class="text-danger">*</span> </label>
                                    <input class="form-control" name="quantity[]" id="quantity" value="">
                                </div>
                                <div class="form-group col-lg-9  col-sm-12 w-35">
                                    <label for="notes">Notes</label><span class="text-danger"></span>
                                    <textarea class="form-control w-100"  name="notes[]"  id="notes" value=""></textarea>
                                </div>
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
                        <div class="col-12 col-md-12 table-responsive" id="showPData">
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

<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>



<script>

var NewInputsCount = 1;

$("document").ready(function() {
    $('.medicine').select2();
    $('.type').select2();
    $('.unit').select2();
    $('.dosage').select2();
    $('.time').select2();
    $('.frequency').select2();
    getRxGroup();
    getMedicine('');
    getMedicineType('');
    getMedicineUnit('');
    getDosages('');
    getInTake('');
    getTimes('');
    getFrequency('');
    getDuration('');
    getQuantity('');
    getNote('');
    durartin();
    quantity();
});

//   // Add event listener to the input field
//   $('#rx_group_name').on('blur', function() {
//     const rx_group_name = $(this).val();

//     // Send an AJAX request to the server
//     $.ajax({
//       url: 'ajax/rxgroup/checkname.php', // Replace with the server-side script to check the name in the database
//       type: 'POST',
//       data: { 'rx_group_name': rx_group_name },
//       success: function(response) {
//         console.log(response);
//         if (response === 'exists') {
//           // Name already exists in the database
//           swal('','Group Name Already Exists', 'warning');
//         }
//         // You can add more logic here for handling the response if needed
//       },
//       error: function() {
//         // Handle AJAX request error
//         alert('Error while checking the name. Please try again.');
//       }
//     });
//   });

var org_id = '<?=$SessionOrgId ?>';


function getRxGroup() {
    $.ajax({
        url: 'ajax/rxgroup/getMedicineData.php',
        type: 'GET',
        success: function(data) {
            if(data) {
                $("#showPData").html(data);
                document.getElementById("FormId").reset();
                var buttons_array =  [0, 1]; 
                    if(org_id == "0"){
                                buttons_array = [0, 1, 2];
                        }
                $("#tableExportmedicine").dataTable({
                    retrieve: true,
                    dom: 'lBrftip',
                    buttons:
                    [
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

// medicine getting
function getMedicine(id, value=null) { 
    var org_id = $("#organizations").val();
    $.ajax({
        url: 'ajax/RxGroup/getMedicine.php',
        type: 'post',
        data: {
            'org_id': org_id
        },
        dataType: 'json',
        success: function(data) {
            var optionData = '<option value=""> Select Medicine Name</option>';
            $.each(data, function(key, val) {
                optionData += '<option value="' + val.medicine_id + '"> ' + val.medicine_name + '-( ' + val.scientific_name + ') </option>';
            });
            $("#medicine" + id).html(optionData);
            if(value) {
                $("#medicine" + id).val(value);
            }
        },
        error: function(err) {
            console.log(err);
        }
    });
}

// medicine type
function getMedicineType(id, value=null) {
    $.ajax({
        url: 'ajax/rxgroup/getMedicineType.php',
        type: 'get',
        dataType: 'json',
        success: function(data) {
            var optionData = '<option value=""> Select Medicine Type </option>';
            $.each(data, function(key, val) {
                optionData += '<option value="' + val.type_id + '"> ' + val.type_name + ' </option>';
            });
            $("#type" + id).html(optionData);
            if(value) {
                $("#type" + id).val(value);
            }
        },
        error: function(err) {
            console.log(err);
        }
    });
}

// get unit getting data
function getMedicineUnit(id, value=null) {
    $.ajax({
        url: 'ajax/rxgroup/getMedicineUnit.php',
        type: 'get',
        dataType: 'json',
        success: function(data) {
            var optionData = '<option value=""> Select Medicine Unit </option>';
            $.each(data, function(key, val) {
                optionData += '<option value="' + val.unit_id + '"> ' + val.unit_name + ' </option>';
            });
            $("#unit" + id).html(optionData);
            if(value) {
                $("#unit" + id).val(value);
            }
        },
        error: function(err) {
            console.log(err);
        }
    });
}


// get dosages
function getDosages(id, value=null) {
    $.ajax({
        url: 'ajax/rxgroup/getDosage.php',
        type: 'get',
        dataType: 'json',
        success: function(data) {
            var optionData = '<option value=""> Select Dosage </option>';
            $.each(data, function(key, val) {
                optionData += '<option value="' + val.dosage_id + '"> ' + val.dosages + ' </option>';
            });
            $("#dosage" + id).html(optionData);
            // console.log(data);
            if(value) {
                $("#dosage" + id).val(value);
            }
        },
        error: function(err) {
            console.log(err);
        }
    });
}

// in Take
function getInTake(id, values = null) {
    $.ajax({
        url: 'ajax/rxgroup/getInTake.php',
        type: 'get',
        dataType: 'json',
        success: function(data) {
            var optionData = '';
            $.each(data, function(key, val) {
                optionData += '<option value="' + val.intake_id + '"> ' + val.intake_name + ' </option>';
            });
            $("#when" + id).html(optionData);
            if(values) {
                values = values.split(',')
                $("#when" + id).val(values);
            }
            var Timing = new Choices('#when' + id, {
                removeItemButton: true,
            }); 
        },
        error: function(err) {
            console.log(err);
        }
    });
}

// get times
function getTimes(id, value=null) { 
    $.ajax({
        url: 'ajax/rxgroup/getTimes.php',
        type: 'get',
        dataType: 'json',
        success: function(data) {
            var optionData = '<option value=""> Select Times </option>';
            $.each(data, function(key, val) {
                optionData += '<option value="' + val.time_id + '"> ' + val.time + ' </option>';
            });
            $("#time" + id).html(optionData);
            // console.log(data);
            if(value) {
                $("#time" + id).val(value);
            }
        },
        error: function(err) {
            console.log(err);
        }
    });
}

// get Frequency
function getFrequency(id, value=null) {
    $.ajax({
        url: 'ajax/rxgroup/getFrequency.php',
        type: 'get',
        dataType: 'json',
        success: function(data) {
            var optionData = '<option value=""> Select frequency </option>';
            $.each(data, function(key, val) {
                optionData += '<option value="' + val.freq_id + '"> ' + val.freq_name + ' </option>';
            });
            $("#frequency" + id).html(optionData);
            if(value) {
                $("#frequency" + id).val(value);
            }
        },
        error: function(err) {
            console.log(err);
        }
    });
}


// get Duration
function getDuration(id, value=null) { 
    $.ajax({
        url: 'ajax/rxgroup/getDuration.php',
        type: 'get',
        dataType: 'json',
        success: function(data) {
            console.log(data);
            var optionData = '';
            $.each(data, function(key, val) {
                optionData += '' + val.duration + '';
            });
            $("#duration" + id).html(optionData);
            if(value) {
                $("#duration" + id).val(value);
            }
        },
        error: function(err) {
            console.log(err);
        }
    });
}

// get quantity
function getQuantity(id, value=null) { 
    $.ajax({
        url: 'ajax/rxgroup/getQuantity.php',
        type: 'get',
        dataType: 'json',
        success: function(data) {
            console.log(data);
            var optionData = '';
            $.each(data, function(key, val) {
                optionData += '' + val.quantity + '';
            });
            $("#quantity" + id).html(optionData);
            if(value) {
                $("#quantity" + id).val(value);
            }
        },
        error: function(err) {
            console.log(err);
        }
    });
}

// get note
function getNote(id, value=null) { 
    $.ajax({
        url: 'ajax/rxgroup/getNote.php',
        type: 'get',
        dataType: 'json',
        success: function(data) {
            console.log(data);
            var optionData = '';
            $.each(data, function(key, val) {
                optionData += '' + val.notes + '';
            });
            // $("#" + id).html(optionData);
            if(value) {
                $("#notes" + id).val(value);
            }
        },
        error: function(err) {
            console.log(err);
        }
    });
}

$("#FormId").submit(function() {
    event.preventDefault();

    var duration_array=[];
    var quantity_array=[];
    var notes_array=[];
    var rx_group_id = $("#rx_group_id").val();  
    var rx_group_name = $("#rx_group_name").val().trim();
    var organizations = $("#organizations").val(); 

    

    var medicine = [];
    $("select[name='medicine[]']").each(function() {
        medicine.push($(this).val());
    });

    var type = [];
    $("select[name='type[]']").each(function() {
        type.push($(this).val());
    });

    var unit = [];
    $("select[name='unit[]']").each(function() {
        unit.push($(this).val());
    });

    var dosage = [];
    $("select[name='dosage[]']").each(function() {
        dosage.push($(this).val());
    });

    var when = [];
    $("select[name='when[]']").each(function() {
        when.push($(this).val());
    });

    var time = [];
    $("select[name='time[]']").each(function() {
        time.push($(this).val());
    });

    var frequency = [];
    $("select[name='frequency[]']").each(function() {
        frequency.push($(this).val());
    });


    if(rx_group_name == "" ) {
        swal('warning', 'Please Enter RX-Group Name !', 'warning');
        return;
    }


    let medicine_elements = document.getElementsByName("medicine[]");
        for (var i = 0; i < medicine_elements.length; i++) {
        var medicine_val = medicine_elements[i].value;

            if(medicine_val == "" ) {
                swal('warning', 'Please Select medicine!', 'warning');
                return;
            }
        }
        
    let type_elements = document.getElementsByName("type[]");
        for (var i = 0; i < type_elements.length; i++) {
        var type_val = type_elements[i].value;

            if(type_val == "" ) {
                swal('warning', 'Please Select medicine Type!', 'warning');
                return;
            }
        }

    let unit_elements = document.getElementsByName("unit[]");
        for (var i = 0; i < unit_elements.length; i++) {
        var unit_val = unit_elements[i].value;

            if(unit_val == "" ) {
                swal('warning', 'Please Select Unit!', 'warning');
                return;
            }
        }

    let dosage_elements = document.getElementsByName("dosage[]");
        for (var i = 0; i < dosage_elements.length; i++) {
            var dosage_val = dosage_elements[i].value;

            if(dosage_val == "" ) {
                swal('warning', 'Please Select Dosage!', 'warning');
                return;
            }

        }

    let when_elements = document.getElementsByName("when[]");
        for (var i = 0; i < when_elements.length; i++) {
        var when_val = when_elements[i].value;

            if(when_val == "" ) {
                swal('warning', 'Please Select In Take Period!', 'warning');
                return;
            }

        }

    let time_elements = document.getElementsByName("time[]");
        for (var i = 0; i < time_elements.length; i++) {
        var time_val = time_elements[i].value;

            if(time_val == "" ) {
                swal('warning', 'Please Select Time!', 'warning');
                return;
            }
        }

    let frequency_elements = document.getElementsByName("frequency[]");
        for (var i = 0; i < frequency_elements.length; i++) {
        var frequency_val = frequency_elements[i].value;
            
                if(frequency_val == "" ) {
                    swal('warning', 'Please Select frequency !', 'warning');
                    return;
                }
        }


    var notes_element =  document.getElementsByName("notes[]");

    var duration_element = document.getElementsByName("duration[]");
    for (var i = 0; i < duration_element.length; i++) {
        var duration_val = duration_element[i].value;
            
                if(duration_val == "" ) {
                    swal('warning', 'Please Select duration !', 'warning');
                    return;
                }
        }

var quantity_element = document.getElementsByName("quantity[]");

for (var i = 0; i < quantity_element.length; i++) {
    var quantity_val = quantity_element[i].value;
        
            if(quantity_val == "" ) {
                swal('warning', 'Please Select quantity !', 'warning');
                return;
            }
        }


    for (var i = 0; i < notes_element.length; i++) {
    var notes = notes_element[i].value;
    notes_array.push(notes);
    var quantity = quantity_element[i].value;
    quantity_array.push(quantity); 
    var duration = duration_element[i].value;
    duration_array.push(duration);


    if( quantity == "" || duration == "") {
                swal('', 'All fields Required','warning')
                return false; 
            }
    }

    var subitem = {};
        subitem['rx_group_id'] = rx_group_id;
        subitem['rx_group_name'] = rx_group_name;
        subitem['organizations'] = organizations;
        subitem['medicine'] = medicine;
        subitem['type'] = type;
        subitem['unit'] = unit;
        subitem['dosage'] = dosage;
        subitem['when'] = when;
        subitem['time'] = time;
        subitem['frequency'] = frequency;
        subitem['duration'] = duration_array;
        subitem['quantity'] = quantity_array;
        subitem['notes'] = notes_array;



        console.log(subitem);
    $.ajax({
        url: 'ajax/rxgroup/AddModifyRxGroup.php',
        type: 'POST',
        data: subitem,
        dataType: 'json',
        success: function(data) {

            console.log(data);
            if(data == 1) {
                swal({
                    title: '',
                    text:'Rx-Group Record Added Successfully',
                    icon: 'success',
                    buttons: {
                        ok: {
                            text: 'OK',
                            value: true,
                            visible: true,
                            className: 'btn btn-primary'
                        }
                    },
                    allowOutsideClick: false
                }).then(function() {
                    $("#rx_group_id").val('');
                    getRxGroup();
                    location.reload(); // Refresh the page
                });
            } else if(data == 2) {

                swal({
                    title: '',
                    text:'Rx-Group Record Updated Successfully',
                    icon: 'success',
                    buttons: {
                        ok: {
                            text: 'OK',
                            value: true,
                            visible: true,
                            className: 'btn btn-primary'
                        }
                    },
                    allowOutsideClick: false
                }).then(function() {
                    $("#rx_group_id").val('');
                    getRxGroup();
                    location.reload(); // Refresh the page
                });
            } else if(data == 3){
                swal('','Group Name Already Exists', 'warning');
            }else if(data == 0){
                swal('','All Field Required', 'warning');
            }

            // $("#FormId").load('rxgroup.php');
        },
        // document.forms[0].load();
        error: function(err)  {
            console.log(err);
        }
    });
});

// edit functionality
function editMedicine(rx_group_id, rx_group_name, organizations) {
    $("#rx_group_id").val(rx_group_id);
    $("#rx_group_name").val(rx_group_name);
    $("#organizations").val(organizations);
    getPresRx(rx_group_id);
    // console.log(getPresRx(rx_group_id));

}

// delete update
function deleteMedicine(rx_group_id,rx_group_name) {
    swal({
        title: "Are you sure?",
        text: "Do you really want to delete Rx-Group Record!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            $.ajax({
                url: 'ajax/rxgroup/deleterxgroup.php',
                type: 'POST',
                data: {
                    'rx_group_id': rx_group_id
                },
                success: function(data) {
                    console.log(data);
                    if(data == 1) {
                        swal('', 'Deleted Successfully', 'success');
                        getRxGroup();
                        location.reload();
                    } else {
                        swal('','Error occured. Please try again', 'error')
                    }
                },  
                error: function(err)  {
                    console.log(err);
                }
            });
            $('#deleteID').val(rx_group_id);
            swal('',  'Record Deleted Successfully', 'success').then((result) => {
                $('#deleteFormId').submit();
            });
        }
    });
}
 // clear data functionality
    function clearData() {
        $('.adding-new-record').html('');
        NewInputsCount = 1;
        $('.adding-new-record').append('<div class="row main-form " >\
            <div class="form-group col-sm-1  col-sm-12">\
                <span ><a href="javascript:void(0)" class="remove-btn float-end btn btn-danger multi_add1 " ><i class=" fas fa-minus"></i></a></span>\
            </div>\
            <div class="row ">\
                <div class="form-group col-lg-3 col-sm-12">\
                    <label for="depart">  Medicine <span class="text-danger" onchange="gettype(id)">*</span> </label>\
                    <select class="form-control form-select medicine"  name="medicine[]" id="medicine' + NewInputsCount + '" >\
                    </select>\
                </div>\
                <div class="form-group col-lg-3 col-sm-12 ">\
                    <label for="type"> Medicine Type <span class="text-danger" >*</span> </label>\
                    <select class="form-control form-select type" name="type[]" id="type' + NewInputsCount + '">\
                    </select>\
                </div>\
                <div class="form-group col-lg-3 col-sm-12 ">\
                    <label for="dose_d"> Unit  <span class="text-danger">*</span> </label>\
                    <select class="form-control form-select unit" name="unit[]" id="unit' + NewInputsCount + '" >\
                    </select>\
                </div>\
                <div class="form-group col-lg-3 col-sm-12 ">\
                <label for="dosage"> Dosage <span class="text-danger">*</span> </label>\
                    <select class="form-control form-select" name="dosage[]" id="dosage' + NewInputsCount + '" >\
                    </select>\
                </div> \
                <div class="form-group col-lg-3 col-sm-12 ">\
                    <label for="when"> In-take-period <span class="text-danger">*</span> </label>\
                    <select class="form-control form-select" name="when[]" id="when' + NewInputsCount + '" multiple>\
                    </select>\
                </div>\
                <div class="form-group col-lg-3 col-sm-12 ">\
                    <label for="time"> Time <span class="text-danger">*</span> </label>\
                    <select class="form-control form-select" name="time[]" id="time' + NewInputsCount + '" >\
                    </select>\
                </div>\
                <div class="form-group col-lg-3 col-sm-12">\
                    <label for="frequency">  Frequency <span class="text-danger">*</span> </label>\
                    <select class="form-control form-select"  name="frequency[]" id="frequency' + NewInputsCount + '" >\
                    </select>\
                </div>\
                <div class="form-group col-lg-3 col-sm-12">\
                    <label for="duration"> Duration <span class="text-danger">*</span> </label>\
                    <input class="form-control" name="duration[]" id="duration' + NewInputsCount + '" value="">\
                </div>\
                <div class="form-group col-lg-3 col-sm-12">\
                    <label for="quantity"> Quantity <span class="text-danger">*</span> </label>\
                    <input class="form-control" name="quantity[]" id="quantity' + NewInputsCount + '" value="">\
                </div>\
                <div class="form-group col-lg-9  col-sm-12 w-35">\
                    <label for="notes">Notes</label>\
                    <textarea class="form-control w-100"  name="notes[]"  id="notes' + NewInputsCount + '" value=""></textarea>\
                </div>\
        </div>');
        getMedicine(NewInputsCount);
        getMedicineType(NewInputsCount);
        getMedicineUnit(NewInputsCount);
        getDosages(NewInputsCount);
        getInTake(NewInputsCount);
        getTimes(NewInputsCount);
        getFrequency(NewInputsCount);
        durartin(NewInputsCount);
        quantity(NewInputsCount);
        NewInputsCount++;
    }


// update loop
function getPresRx(rx_group_id) {
    var org_id=$("#organizations").val();
    $.ajax({
        url: 'ajax/rxgroup/getPresrx.php',
        type: 'POST',
        data: {
            'rx_group_id': rx_group_id,
            'org_id': org_id
        },
        dataType: 'json',
        success: function(data) {
            console.log(data)
            $('.adding-new-record').html('');
            NewInputsCount = 1;
            $.each(data, function(key, val){
            $('.adding-new-record').append('<div class="row main-form " >\
                <div class="form-group col-sm-1  col-sm-12">\
                    <span ><a href="javascript:void(0)" class="remove-btn float-end btn btn-danger multi_add1 " ><i class=" fas fa-minus"></i></a></span>\
                </div>\
                <div class="row ">\
                    <div class="form-group col-lg-3 col-sm-12">\
                        <label for="depart">  Medicine <span class="text-danger" onchange="gettype(id)">*</span> </label>\
                        <select class="form-control form-select medicine"  name="medicine[]" id="medicine' + NewInputsCount + '" >\
                        </select>\
                    </div>\
                    <div class="form-group col-lg-3 col-sm-12 ">\
                        <label for="type"> Medicine Type <span class="text-danger" >*</span> </label>\
                        <select class="form-control form-select type" name="type[]" id="type' + NewInputsCount + '">\
                        </select>\
                    </div>\
                    <div class="form-group col-lg-3 col-sm-12 ">\
                        <label for="dose_d"> Unit  <span class="text-danger">*</span> </label>\
                        <select class="form-control form-select unit" name="unit[]" id="unit' + NewInputsCount + '" >\
                        </select>\
                    </div>\
                    <div class="form-group col-lg-3 col-sm-12 ">\
                    <label for="dosage"> Dosage <span class="text-danger">*</span> </label>\
                        <select class="form-control form-select" name="dosage[]" id="dosage' + NewInputsCount + '" >\
                        </select>\
                    </div> \
                    <div class="form-group col-lg-3 col-sm-12 ">\
                        <label for="when"> In-take-period <span class="text-danger">*</span> </label>\
                        <select class="form-control form-select" name="when[]" id="when' + NewInputsCount + '" multiple>\
                        </select>\
                    </div>\
                    <div class="form-group col-lg-3 col-sm-12 ">\
                        <label for="time"> Time <span class="text-danger">*</span> </label>\
                        <select class="form-control form-select" name="time[]" id="time' + NewInputsCount + '" >\
                        </select>\
                    </div>\
                    <div class="form-group col-lg-3 col-sm-12">\
                        <label for="frequency">  Frequency <span class="text-danger">*</span> </label>\
                        <select class="form-control form-select"  name="frequency[]" id="frequency' + NewInputsCount + '" >\
                        </select>\
                    </div>\
                    <div class="form-group col-lg-3 col-sm-12">\
                        <label for="duration"> Duration <span class="text-danger">*</span> </label>\
                        <input class="form-control" name="duration[]" id="duration' + NewInputsCount + '" value="">\
                    </div>\
                    <div class="form-group col-lg-3 col-sm-12">\
                        <label for="quantity"> Quantity <span class="text-danger">*</span> </label>\
                        <input class="form-control" name="quantity[]" id="quantity' + NewInputsCount + '" value="">\
                    </div>\
                    <div class="form-group col-lg-9  col-sm-12 w-35">\
                        <label for="notes">Notes</label>\
                        <textarea class="form-control w-100"  name="notes[]"  id="notes' + NewInputsCount + '" value=""></textarea>\
                    </div>\
                </div>'); 
                $('#medicine' + NewInputsCount + ', #type' + NewInputsCount + ', #unit' + NewInputsCount + ', #dosage' + NewInputsCount + ', #time' + NewInputsCount + ', #frequency' + NewInputsCount).select2();
                getMedicine(NewInputsCount, val.medicine_name);
                getMedicineType(NewInputsCount, val.medicine_type);
                getMedicineUnit(NewInputsCount, val.unit);
                getDosages(NewInputsCount, val.dosage);
                getInTake(NewInputsCount, val.in_time_period);
                getTimes(NewInputsCount, val.timing);
                getFrequency(NewInputsCount, val.frequency);
                getDuration(NewInputsCount, val.duration);
                getQuantity(NewInputsCount, val.quantity);
                getNote(NewInputsCount, val.notes);
                durartin(NewInputsCount);
                quantity(NewInputsCount);
                NewInputsCount++;

            });
        },
        error: function(err) {
            console.log(err);
            
        }
    });
}


// adding rows
$(document).on('click', '.remove-btn', function () {
    $(this).closest('.main-form').remove();    
});

var NewInputsCount = 1;

$(document).on('click', '.add-more-form', function () {
    $('.adding-new-record').append('<div class="row main-form " >\
        <div class="form-group col-sm-1  col-sm-12">\
            <span ><a href="javascript:void(0)" class="remove-btn float-end btn btn-danger multi_add1 " ><i class=" fas fa-minus"></i></a></span>\
        </div>\
        <div class="row ">\
            <div class="form-group col-lg-3 col-sm-12">\
                <label for="depart">  Medicine <span class="text-danger" onchange="gettype(id)">*</span> </label>\
                <select class="form-control form-select medicine"  name="medicine[]" id="medicine' + NewInputsCount + '" >\
                </select>\
            </div>\
            <div class="form-group col-lg-3 col-sm-12 ">\
                <label for="type"> Medicine Type <span class="text-danger" >*</span> </label>\
                <select class="form-control form-select type" name="type[]" id="type' + NewInputsCount + '">\
                </select>\
            </div>\
            <div class="form-group col-lg-3 col-sm-12 ">\
                <label for="dose_d"> Unit  <span class="text-danger">*</span> </label>\
                <select class="form-control form-select unit" name="unit[]" id="unit' + NewInputsCount + '" >\
                </select>\
            </div>\
            <div class="form-group col-lg-3 col-sm-12 ">\
            <label for="dosage"> Dosage <span class="text-danger">*</span> </label>\
                <select class="form-control form-select" name="dosage[]" id="dosage' + NewInputsCount + '" >\
                </select>\
            </div> \
            <div class="form-group col-lg-3 col-sm-12 ">\
                <label for="when"> In-take-period <span class="text-danger">*</span> </label>\
                <select class="form-control form-select" name="when[]" id="when' + NewInputsCount + '" multiple>\
                </select>\
            </div>\
            <div class="form-group col-lg-3 col-sm-12 ">\
                <label for="time"> Time <span class="text-danger">*</span> </label>\
                <select class="form-control form-select" name="time[]" id="time' + NewInputsCount + '" >\
                </select>\
            </div>\
            <div class="form-group col-lg-3 col-sm-12">\
                <label for="frequency">  Frequency <span class="text-danger">*</span> </label>\
                <select class="form-control form-select"  name="frequency[]" id="frequency' + NewInputsCount + '" >\
                </select>\
            </div>\
            <div class="form-group col-lg-3 col-sm-12">\
                <label for="duration"> Duration <span class="text-danger">*</span> </label>\
                <input class="form-control" name="duration[]" id="duration' + NewInputsCount + '" value="">\
            </div>\
            <div class="form-group col-lg-3 col-sm-12">\
                <label for="quantity"> Quantity <span class="text-danger">*</span> </label>\
                <input class="form-control" name="quantity[]" id="quantity' + NewInputsCount + '" value="">\
            </div>\
            <div class="form-group col-lg-9  col-sm-12 w-35">\
                <label for="notes">Notes</label>\
                <textarea class="form-control w-100"  name="notes[]"  id="notes' + NewInputsCount + '" value=""></textarea>\
            </div>\
        </div>');
        // getRxGroup();
        $('#medicine' + NewInputsCount + ', #type' + NewInputsCount + ', #unit' + NewInputsCount + ', #dosage' + NewInputsCount + ', #time' + NewInputsCount + ', #frequency' + NewInputsCount).select2();
        getMedicine(NewInputsCount);
        getMedicineType(NewInputsCount);
        getMedicineUnit(NewInputsCount);
        getDosages(NewInputsCount);
        getInTake(NewInputsCount);
        getTimes(NewInputsCount);
        getFrequency(NewInputsCount);
        durartin(NewInputsCount);
        quantity(NewInputsCount);
        NewInputsCount++;

    });

// Name Validation
$(function () {
    $("#rx_group_name").keypress(function (e) {
        var keyCode = e.keyCode || e.which;
        $("#lblError").html("");
        var regex = /^[A-Za-z0-9 ]+$/;
        var isValid = regex.test(String.fromCharCode(keyCode));
        if (!isValid) {
            $("#lblError").html("Only Alphabets&Number allowed.");
        }
        return isValid;
    });
});
$(function () {
    $("#rx_group_name").keyup(function () {
        var organizationName = $(this).val();
        if (!organizationName.trim()) {
        $(this).val('');
        }
    });
});

// Quantity Only Numbers
function quantity(NewInputsCount) {
    $("#quantity").keypress(function (e) {
        var keyCode = e.keyCode || e.which;
        $("#lblError2").html("");
        var regex = /^[0-9 ]+$/;
        var isValid = regex.test(String.fromCharCode(keyCode));
        if (!isValid) {
            $("#lblError2").html("Only Numbers allowed.");
        }
        return isValid;
    });

    $("#quantity" + NewInputsCount).keypress(function (e) {
        var keyCode = e.keyCode || e.which;
        $("#lblError2"+ NewInputsCount).html("");
        var regex = /^[0-9 ]+$/;
        var isValid = regex.test(String.fromCharCode(keyCode));
        if (!isValid) {
            $("#lblError2" + NewInputsCount).html("Only Numbers allowed.");
        }
        return isValid;
    });

$(function () {
    $("#quantity").keyup(function () {
        var organizationName = $(this).val();
        if (!organizationName.trim()) {
        $(this).val('');
        }
    });

    $("#quantity"+ NewInputsCount).keyup(function () {
        var organizationName = $(this).val();
        if (!organizationName.trim()) {
        $(this).val('');
        }
    });
});
}
// Duration 
function durartin(NewInputsCount) {

    $("#duration" ).keypress(function (e) {
        var keyCode = e.keyCode || e.which;
        $("#lblError3").html("");
        var regex = /^[A-Za-z0-9 ]+$/;
        var isValid = regex.test(String.fromCharCode(keyCode));
        if (!isValid) {
            $("#lblError3").html("Only Alphabets&Number allowed.");
        }
        return isValid;
    });

    if (typeof NewInputsCount == 'number') {    
    $("#duration" + NewInputsCount).keypress(function (e) {
        var keyCode = e.keyCode || e.which;
        $("#lblError3" + NewInputsCount).html("");
        var regex = /^[A-Za-z0-9 ]+$/;
        var isValid = regex.test(String.fromCharCode(keyCode));
        if (!isValid) {
            $("#lblError3"+ NewInputsCount).html("Only Alphabets&Number allowed.");
        }
        return isValid;
    });
    }

$(function () {
    $("#duration").keyup(function () {
        var organizationName = $(this).val();
        if (!organizationName.trim()) {
        $(this).val('');
        }
    });

    $("#duration" + NewInputsCount).keyup(function () {
        var organizationName = $(this).val();
        if (!organizationName.trim()) {
        $(this).val('');
        }
    });
});
};


function RangeOrgBymadicines(){
    var org_id = $('#organizations').val();
    $.ajax({
        url: 'ajax/rxgroup/GetOrgByIdsmedicines.php',
        type: 'POST',
        data: { org_id: org_id },
        dataType: 'json',
        success: function(data) {
            // console.log(data);
            var optionData = '<option value=""> Select Medicine Name</option>';
            $.each(data, function(key, val) {
                optionData += '<option value="' + val.medicine_id + '"> ' + val.medicine_name + '-( ' + val.scientific_name + ') </option>';
            });
            $(".medicine").html(optionData);
        },
        error: function(err) {
            console.log(err);
        }
    });
}


</script>