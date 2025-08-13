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
    }*
    input[type='time']::-webkit-calendar-picker-indicator {
        background-position: right;
        background-size: auto;
        cursor: pointer;
        position: absolute;
        bottom: 0;
        left: 0;
        right: 10px;
        top: 10px;
        width: auto;
    }

    .pluse{
        cursor: pointer;
        /* border-radius: 10px 10px 10px 10px;    */
    }
    .add_row{
        cursor: pointer;
        /* border-radius: 10px 10px 10px 10px; */
    }
    .nav-tabs {
        border: 0px solid ;
    }
    .weekDays-selector input {
    display: none!important;
    }

    .weekDays-selector input[type=checkbox] + label {
    display: inline-block;
    border-radius: 6px;
    background: #dddddd;
    height: 40px;
    width: 46px;
    margin-right: 3px;
    line-height: 40px;
    text-align: center;
    cursor: pointer;
    }

    .weekDays-selector input[type=checkbox]:checked + label {
    background: #2AD705;
    color: #ffffff;
    }
</style>

<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Setting</h4>
            </li>
            <li class="breadcrumb-item active">Add/Modify Doctors slot</li>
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
                    <h4>Doctors Time Slot</h4>
                 </div>
                    <div class="col-12 col-md-12 col-lg-12">
                    <ul class="nav nav-tabs" id="myTab">
                        <li class="active">
                            <a href="#Daily">
                            <div style="margin-left:30px ;" class="checkbox">
                                <label >
                                    <input style="display: inline-block;" type="checkbox" id="product" value="Daily" checked/>
                                    </a>
                                    <div style="display: inline-block;text-decoration:none;"><b>Daily</b></div>
                                </label>
                            </div>
                        </li>
                        <li>
                            <a href="#Range">
                            <div style="margin-left:15px ;" class="checkbox">
                                <label >
                                    <input style="display: inline-block;" type="checkbox" id="product1" value="Range"/>
                                    </a>
                                    <div style="display: inline-block;"><b>Range</b></div>
                                </label>
                            </div>
                        </li>
                    </ul>
                </div>
                <div id='content' class="tab-content">
                    <div class="tab-pane active" id="Daily">
                        <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="" >
                            <div class="card-body">
                                <input type="hidden"  name="Timeslot_id" id="Timeslot_id" value="" >
                                <div class="row" >
                                    <div class="form-group col-lg-6 col-sm-12">
                                        <label >Doctor Name <span class="text-danger" id="name">*</span> </label>
                                        <select class="form-control form-select" name="doc_name" id="doc_name"  value="">
                                            <option value="">Select Option</option>
                                                <?php
                                                $getMenus = mysqli_query($conn,"SELECT  doc_registration_number,doctor_name FROM doctors  WHERE status='1' ORDER BY doc_id DESC") or die(mysqli_error($conn));
                                                while ($resMenus = mysqli_fetch_object($getMenus)) {
                                            ?>
                                                <option value="<?=$resMenus->doctor_name?> - <?=$resMenus->doc_registration_number?>">  '<b><?=$resMenus->doctor_name?></b>' - <?=$resMenus->doc_registration_number?> </option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-6 col-sm-12">
                                        <label>Available Date<span class="text-danger">*</span> </label>
                                        <input type ="date" class="form-control" name="available_date" id="available_date">          
                                    </div>
                                    <div class="form-group col-lg-12 col-sm-12" style="margin-top:-10px;">
                                        <a href="javascript:void(0)" class="adding-form float-end btn btn-primary pluse"><i class=" fas fa-plus pluse"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="adding-new-record card-body">
                                <div class="row">       
                                    <div class="form-group col-lg-6 col-sm-12 timepicker-max-time" style="margin-top:-80px;">
                                        <label for="">Starting Time<span class="text-danger">*</span></label>
                                        <input type ="time" class="form-control available_start_time" name="available_start_time[]" id="available_start_time" value="" />
                                    </div>
                                    <div class="form-group col-lg-6 col-sm-12" style="margin-top:-80px;">
                                        <label for=""> Ending Time <span class="text-danger">*</span> </label>
                                        <input type ="time" class="form-control " name="available_ending_time[]" id="available_ending_time" value="" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-footer text-center">
                                <button type="Submit" class="btn btn-primary" name="saveData" id="saveData" value="">Submit</button>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane" id="Range">
                        <form method="POST" id="FormId1" action="" enctype="multipart/form-data" class="" >
                            <div class="card-body">
                                <input type="hidden"  name="Timeslot_id1" id="Timeslot_id1" value="" >
                                <div class="row" >
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label >Doctor Name <span class="text-danger" id="name">*</span> </label>
                                        <select class="form-control form-select" name="doc_name1" id="doc_name1"  value="">
                                            <option value="">Select Option</option>
                                            <?php
                                                $getMenus = mysqli_query($conn,"SELECT  doc_registration_number,doctor_name FROM doctors  WHERE status='1' ORDER BY doc_id DESC") or die(mysqli_error($conn));
                                                while ($resMenus = mysqli_fetch_object($getMenus)) {
                                            ?>
                                                <option value="<?=$resMenus->doctor_name?> - <?=$resMenus->doc_registration_number?>">  '<b><?=$resMenus->doctor_name?></b>' - <?=$resMenus->doc_registration_number?> </option>
                                            <?php
                                                }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label>Form Date<span class="text-danger">*</span> </label>
                                        <input type ="date" class="form-control" name="available_date1" id="available_date1">          
                                    </div>
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <label>To Date<span class="text-danger">*</span> </label>
                                        <input type ="date" class="form-control" name="end_date1" id="end_date1">          
                                    </div>
                                    <div class="form-group col-lg-4 col-sm-12">
                                        <div class="weekDays-selector" onclick="getDays()" >
                                            <input type="checkbox" id="weekday-sun" class="weekday" />
                                            <label for="weekday-sun">Sun</label>
                                            <input type="checkbox" id="weekday-mon" class="weekday" />
                                            <label for="weekday-mon">Mon</label>
                                            <input type="checkbox" id="weekday-tue" class="weekday" />
                                            <label for="weekday-tue">Tue</label>
                                            <input type="checkbox" id="weekday-wed" class="weekday" />
                                            <label for="weekday-wed">Wed</label>
                                            <input type="checkbox" id="weekday-thu" class="weekday" />
                                            <label for="weekday-thu">Thu</label>
                                            <input type="checkbox" id="weekday-fri" class="weekday" />
                                            <label for="weekday-fri">Fri</label>
                                            <input type="checkbox" id="weekday-sat" class="weekday" />
                                            <label for="weekday-sat">Sat</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-8 col-sm-12">
                                        <a href="javascript:void(0)" class="adding-form1 float-end btn btn-primary pluse"><i class=" fas fa-plus pluse"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="adding-new-record1 card-body">
                                <div class="row">       
                                    <div class="form-group col-lg-6 col-sm-12 timepicker-max-time" style="margin-top:-60px;">
                                        <label for="">Starting Time<span class="text-danger">*</span></label>
                                        <input type ="time" class="form-control available_start_time" name="available_start_time1[]" id="available_start_time1" value="" />
                                    </div>
                                    <div class="form-group col-lg-6 col-sm-12" style="margin-top:-60px;">
                                        <label for=""> Ending Time <span class="text-danger">*</span> </label>
                                        <input type ="time" class="form-control " name="available_ending_time1[]" id="available_ending_time1" value="" />
                                    </div>
                                </div>
                            </div>
                                    
                            <div class="card-footer text-center">
                                <button type="submit" class="btn btn-primary" name="saveData1" id="saveData1" value="" >Submit</button>
                            </div>
                        </form>
                    </div>
                </div>   
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Doctors Time Slot</h4>
                </div>

                <div class="card-body" id="showData">
                    <div class="col-12 col-md-12 table-responsive">
                   </div>
                </div>
            </div>
        </div>
    <!-- </div>   -->
        
        <form action="" method="POST" id="deleteFormId">
            <input type="hidden" name="deleteID" id="deleteID" value="" />
        </form>
    </section>
</div>




<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Doctors Times</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       
        <p>Name  : <b class="" name="doctornameview" id="doctornameview"></b></p>
        <p>Date : <b class="" name="dateview" id="dateview"></b></p>
        <p>Doctors Times : <b class="" name="dateview1" id="dateview1"></b></p>
       
        <div class="row">
            <div class="col-10">
                
            </div>
            <div class="col-2">
            <button type="button" class="btn btn-primary" data-bs-dismiss="modal" style="text">Close</button>
            </div>
        </div>
      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button> -->
        <!-- <button type="button" class="btn btn-primary">Understood</button> -->
      <!-- </div> -->
    </div>
  </div>
</div>

<?php require_once("ajax/footer.php") ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.17.1/moment.min.js"></script>

<script>

    var NewInputsCount = 1;

    $("document").ready(function() {
        Getdoctorstime();  
    });

    //  Daily AND Range Option functionality
    $('#myTab li').click(function (e) {
        $(this).find('a').tab('show');
        $(this).closest('ul').find('input[type="checkbox"]').prop('checked','');
        $(this).closest('li').find('input[type="checkbox"]').prop('checked','checked');
    });

    // get Data
    function Getdoctorstime() {
        $.ajax({
            url: 'ajax/doctors_time _slots/getdata.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#showData").html(data);
                    document.getElementById("FormId").reset();
                    
                    $("#tableExport1").dataTable({
                        
                        retrieve: true,
                        
                        dom: 'lBrftip',
                        buttons: [
                                    {
                                        extend: 'copy',
                                        exportOptions: {
                                        columns: [ 0, 1, 2,3,4 ]
                                        },
                                    },
                                    {
                                        extend: 'excel',
                                        exportOptions: {
                                        columns: [ 0, 1, 2,3,4]
                                        },
                                    },
                                    {
                                        extend: 'csv',
                                        exportOptions: {
                                        columns: [ 0, 1, 2,3,4]
                                        },
                                    },
                                    {
                                        extend: 'pdf',
                                        exportOptions: {
                                        columns: [ 0, 1, 2,3,4]
                                        },
                                    },
                                    {
                                        extend: 'print',
                                        exportOptions: {
                                        columns: [ 0, 1, 2,3,4]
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


    // insert and update functionality

    $("#FormId").submit( function() {
        event.preventDefault();
        var Timeslot_id = $("#Timeslot_id").val();
        var doc_name = $("#doc_name").val();
        var available_date = $("#available_date").val();
       
        var available_start_time = [];
        $("input[name='available_start_time[]']").each(function() {
            available_start_time.push($(this).val());
        });
        
        var available_ending_time = [];
        $("input[name='available_ending_time[]']").each(function() {
            available_ending_time.push($(this).val());
        });
        if(doc_name == "" || available_date == "") {
        swal('', 'All fields Required','warning')
        return false; 
         }

         for (let i = 0; i < available_start_time.length; i++) {
            const time = available_start_time[i];
            if (time.trim() === '') {
                swal('', 'All fields are required', 'warning');
                return false;
            }
         }

         const encounteredTimes = new Set();

            for (let i = 0; i < available_start_time.length; i++) {
                const time = available_start_time[i];

                if (time.trim() === '') {
                    swal('', 'All fields are required', 'warning');
                    return false;
                }

                if (encounteredTimes.has(time)) {
                    swal('', 'Duplicate times are not allowed', 'warning');
                    return false;
                }

                encounteredTimes.add(time);
            }

         for (let i = 0; i < available_ending_time.length; i++) {
            const time2 = available_ending_time[i];
            if (time2.trim() === '') {
                swal('', 'All fields are required', 'warning');
                return false;
            }
         }
         for (var i = 0; i < available_start_time.length; i++) {
        var startTime = new Date(available_date + ' ' + available_start_time[i]);
        var endTime = new Date(available_date + ' ' + available_ending_time[i]);

        if (startTime >= endTime) {
            swal("Warning","Ending time should be greater than starting time",'warning');
            return false;
        }
        }


        var subitem = {};

        subitem['Timeslot_id'] = Timeslot_id;
        subitem['doc_name'] = doc_name;
        subitem['available_date'] = available_date;
        subitem['available_start_time'] = available_start_time;
        subitem['available_ending_time'] = available_ending_time;

        $.ajax({
            url: 'ajax/doctors_time _slots/inserupdate.php',
            type: 'POST',
            data: subitem,
            success: function(data) {
                console.log(data)
                if(data == 1) {
                    swal("success", "\"" +doc_name + "\" Record Added  Successfully", "success");
                    $("#Timeslot_id").val('');
                    Getdoctorstime();
                    clearData();
                } else if(data == 2) {
                    swal("success", "\"" +doc_name + "\" Record Updated Successfully","success");
                    $("#Timeslot_id").val('');
                    Getdoctorstime();
                    clearData();
                }else if(data == 0) {
                    swal("Warning", "All Fields Required" );
                }else if(data == 3) {
                        swal('Warning',"\"" +doc_name+ "\"  Date And Times  Already Exists",'warning');
                    } 
            },
            error: function(err)  {
                console.log(err);
            }
        });

    });

    // clearData
    function clearData() {
        $('.adding-new-record').html('');
        NewInputsCount = 1;
        $('.adding-new-record').append('<div class="row open-form">\
        <input type="hidden" name="lastid[]" id="lastid" value="" >\
                    <div class="form-group col-lg-6 col-sm-12" style="margin-top:-40px;">\
                    <label for="">Starting Time<span class="text-danger">*</span></label>\
                        <input type ="time" class="form-control available_start_time" name="available_start_time[]" id="available_start_time' + NewInputsCount + '" value="" >\
                    </div>\
                    <div class="form-group col-lg-6 col-sm-12" style="margin-top:-40px;">\
                        <label for=""> Ending Time <span class="text-danger">*</span></label>\
                    <input type ="time" class="form-control " name="available_ending_time[]" id="available_ending_time'+ NewInputsCount + '" value="" maxlength="10" >\
                </div>\
        </div>');
        NewInputsCount++;
    }

    // on click update
    function editdoctor(Timeslot_id,doc_name, available_date,available_start_time,available_ending_time) {
        $("#Timeslot_id").val(Timeslot_id);
        $("#doc_name").val(doc_name);
        $("#available_date").val(available_date);

        getdoctorMedi(Timeslot_id);
        $('#Daily').tab('show');
    }

    //  loop update
    function getdoctorMedi(Timeslot_id) {
        $.ajax({
            url: 'ajax/doctors_time _slots/getdoctorMedi.php',
            type: 'post',
            data: {
                'Timeslot_id': Timeslot_id
            },
            dataType: 'json',
            success: function(data) {
                console.log(data);
                $('.adding-new-record').html('');
                NewInputsCount = 1;
                $.each(data, function(key, val){
              $('.adding-new-record').append('<div class="row open-form">\
                    <input type="hidden" name="lastid[]" id="lastid" value="" >\
                    <div class="form-group col-lg-12 col-sm-12" style="margin-top:-20px;">\
                    <span style="margin-right: 100px;"><a href="javascript:void(0)" class="delet-btn float-end btn btn-danger add_row"><i class=" fas fa-minus"></i></a></span>\
                    </div>\
                    <div class="form-group col-lg-6 col-sm-12" style="margin-top:-40px;">\
                    <label for="">Starting Time<span class="text-danger">*</span></label>\
                        <input type ="time" class="form-control available_start_time" name="available_start_time[]" id="available_start_time' + NewInputsCount + '" value="' + val.starting_Time + '">\
                    </div>\
                    <div class="form-group col-lg-6 col-sm-12" style="margin-top:-40px;">\
                        <label for=""> Ending Time <span class="text-danger">*</span></label>\
                    <input type ="time" class="form-control " name="available_ending_time[]" id="available_ending_time'+ NewInputsCount + '" value="' + val.ending_Time + '">\
                </div>\
                </div>');
                 NewInputsCount++;
                });
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    // view data
    function viewdoctor(Timeslot_id,doc_name, available_date,available_start_time,available_ending_time) {
        $("#doctornameview").html(doc_name);
        $("#dateview").html(available_date);
        getdoctorMeditime(Timeslot_id);
    }


    // loop view data
    function getdoctorMeditime(Timeslot_id) {
        $.ajax({
            url: 'ajax/doctors_time _slots/getdoctorMedi.php',
            type: 'post',
            data: {
                'Timeslot_id': Timeslot_id
            },
            dataType: 'json',
            success: function(data) {
                // console.log(data);
                var timeformatted = data.map(slot => slot.starting_Time + "-" + slot.ending_Time).join(',');
                // console.log(formattedData);
                $("#dateview1").html(timeformatted);
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    // delete
    function deletedoctor(Timeslot_id, doc_name) {
        swal({
            title: "Are you sure?",
            text: "Do you want to delete \"" + doc_name + "\" Record ",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/doctors_time _slots/deleted.php',
                    type: 'POST',
                    data: {
                        'Timeslot_id':Timeslot_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal("success", "\"" +doc_name + "\" Record Deleted Successfully", 'success');
                          Getdoctorstime();
                        } else {
                            swal('','Error occured. Please try again', 'error')
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                
                $('#deleteID').val(Timeslot_id);
                swal('', "\"" +doc_name + "\" Record Deleted Successfully", 'success').then((result) => {
                    $('#deleteFormId').submit();
                });
            }
        });
    }

    // daily Current Date On TIme Functionality
    $(document).on('change', '.available_start_time', function(event) {
        const time = event.target.value;
        const splitted = time.split(":");
        const selecthours = parseInt(splitted[0]);
        const selectminutes = parseInt(splitted[1]);
        const currentDate = new Date();
        const prasenthours = currentDate.getHours();
        const prasentminutes = currentDate.getMinutes();
        const dateInputValue = $('#available_date').val();
        // alert(dateInputValue);
        const selectedDate = new Date(dateInputValue);
        if (
            selectedDate.getDate() === currentDate.getDate() &&
            selectedDate.getMonth() === currentDate.getMonth() &&
            selectedDate.getFullYear() === currentDate.getFullYear()
        ) {
            if (selecthours < prasenthours || (selecthours === prasenthours && selectminutes < prasentminutes)) {
                swal('Please select the current Time or later.'); 
                event.target.value = prasenthours.toString().padStart(2, '0') + ':' + prasentminutes.toString().padStart(2, '0');
            }
        }
    });

    $(document).on('paste', '.available_start_time', function(event) {
        event.preventDefault();
    });

    // daily current date
    $(function() {
        function getCurrentDate() {
            var dtToday = new Date();
            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if (month < 10)
            month = '0' + month;
            if (day < 10)
            day = '0' + day;
             return year + '-' + month + '-' + day;
        }

        var minDate = getCurrentDate();
        $('#available_date').attr('min', minDate);
        $('#available_date').on('change', function() {
            var selectedDate = $(this).val();
            if (selectedDate < minDate) {
                swal("Please select a date on or after ","error");
            }
        });
    });




    // Range Functionality Start

    // Daily Add Rows
    $(document).on('click', '.delet-btn', function () {
        $(this).closest('.open-form').remove();
    });

    $(document).on('click', '.adding-form', function () {
        $('.adding-new-record').append('<div class="row open-form">\
                    <input type="hidden" name="lastid[]" id="lastid" value="" >\
                    <div class="form-group col-lg-12 col-sm-12" style="margin-top:-12px;">\
                    <span style="margin-right: 100px;"><a href="javascript:void(0)" class="delet-btn float-end btn btn-danger add_row"><i class=" fas fa-minus"></i></a></span>\
                    </div>\
                    <div class="form-group col-lg-6 col-sm-12" style="margin-top:-40px;">\
                    <label for="">Starting Time<span class="text-danger">*</span></label>\
                        <input type ="time" class="form-control available_start_time" name="available_start_time[]" id="available_start_time' + NewInputsCount + '" value="">\
                    </div>\
                    <div class="form-group col-lg-6 col-sm-12" style="margin-top:-40px;">\
                        <label for=""> Ending Time <span class="text-danger">*</span></label>\
                    <input type ="time" class="form-control " name="available_ending_time[]" id="available_ending_time'+ NewInputsCount + '" value="" maxlength="10" >\
                </div>\
                </div>');
    
        NewInputsCount++;
    });


    
    // Range Add rows
    $(document).on('click', '.delet-btn1', function () {
        $(this).closest('.open-form1').remove();
    });

    $(document).on('click', '.adding-form1', function () {
        $('.adding-new-record1').append('<div class="row open-form1">\
                    <input type="hidden" name="lastid[]" id="lastid" value="" >\
                    <div class="form-group col-lg-12 col-sm-12" style="margin-top:-12px;">\
                    <span style="margin-right: 100px;"><a href="javascript:void(0)" class="delet-btn1 float-end btn btn-danger add_row"><i class=" fas fa-minus"></i></a></span>\
                    </div>\
                    <div class="form-group col-lg-6 col-sm-12" style="margin-top:-40px;">\
                    <label for="">Starting Time<span class="text-danger">*</span></label>\
                        <input type ="time" class="form-control available_start_time" name="available_start_time1[]" id="available_start_time1' + NewInputsCount + '" value="">\
                    </div>\
                    <div class="form-group col-lg-6 col-sm-12" style="margin-top:-40px;">\
                        <label for=""> Ending Time <span class="text-danger">*</span></label>\
                    <input type ="time" class="form-control " name="available_ending_time1[]" id="available_ending_time1'+ NewInputsCount + '" value="" maxlength="10" >\
                </div>\
                </div>');
    
          NewInputsCount++;
    });


    var week = [];

    // check box functions
    function getDays() {
        var datelot_id = $("#available_date1").val();
        var date2 = $("#end_date1").val();

        if (datelot_id >= date2) {
            swal('', "From date should be greater than Todate", 'warning');
            $("#FormId1")[0].reset();
            return false;
        }

        var start = moment(datelot_id);
        var end = moment(date2);

        var Mapping = {
            "weekday-sun": 0,
            "weekday-mon": 1,
            "weekday-tue": 2,
            "weekday-wed": 3,
            "weekday-thu": 4,
            "weekday-fri": 5,
            "weekday-sat": 6
        };

        var days = [];
        for (var i = 0; i < 7; i++) {
            var checkbox = document.getElementById("weekday-" + getDayName(i));
            if (checkbox.checked) {
            var mappedDay = Mapping[checkbox.id];
            days.push(mappedDay);
            }
        }

        week = [];
        for (var i = 0; i < days.length; i++) {
            var day = days[i];
            var current = start.clone();
            var result = [];

            while (current.day() !== day) {
            current.add(1, 'day');
            }

            while (current.isBefore(end) || current.isSame(end, 'day')) {
            result.push(current.format('YYYY-MM-DD'));
            current.add(1, 'week');
            }

            week.push(result);
        }

        console.log(week);
    }

    function getDayName(dayIndex) {
    var days = ["sun", "mon", "tue", "wed", "thu", "fri", "sat"];
    return days[dayIndex];
    }




    //  Range insert data
    var NewInputsCount = 1;

    $("#FormId1").submit( function() {
        event.preventDefault();
        var Timeslot_id1 = $("#Timeslot_id1").val();
        var doc_name1 = $("#doc_name1").val();
        var selectdays = $("#selectgetdays").val();
        var available_start_time1 = [];
        $("input[name='available_start_time1[]']").each(function() {
            available_start_time1.push($(this).val());
        });  
        var available_ending_time1 = [];
        $("input[name='available_ending_time1[]']").each(function() {
            available_ending_time1.push($(this).val());
        });
        for (let i = 0; i < available_start_time1.length; i++) {
            const monthtime = available_start_time1[i];
            if (monthtime.trim() === '') {
                swal('', 'All fields are required', 'warning');
                return false;
            }
        }
        if( selectdays == "") {
            swal('', 'Please Select days','warning')
            return false; 
            }
            for (let i = 0; i < available_ending_time1.length; i++) {
                const monthtime2 = available_ending_time1[i];
                if (monthtime2.trim() === '') {
                    swal('', 'All fields are required', 'warning');
                    return false;
                }
            }
            for (var i = 0; i < available_start_time1.length; i++) {
            var startTime1 = available_start_time1[i];
            var endTime1 = available_ending_time1[i];
            // alert(endTime1);
            if (startTime1 >= endTime1) {
                swal('',"Ending time should be greater than starting time",'warning');
                return false;
            }
        }

        const encounteredTimes1 = new Set();

            for (let i = 0; i < available_start_time1.length; i++) {
                const time1 = available_start_time1[i];

                if (time1.trim() === '') {
                    swal('', 'All fields are required', 'warning');
                    return false;
                }

                if (encounteredTimes1.has(time1)) {
                    swal('', 'Duplicate times are not allowed', 'warning');
                    return false;
                }

                encounteredTimes1.add(time1);
            }

        var subitem2 = {};

        subitem2['Timeslot_id1'] = Timeslot_id1;
        subitem2['doc_name1'] = doc_name1;
        subitem2['weeks']=week;
        subitem2['available_start_time1'] = available_start_time1;
        subitem2['available_ending_time1'] = available_ending_time1;

        console.log(subitem2);

        if(doc_name1 == "" || available_date1 == "" || available_start_time1 == "" || available_ending_time1 == "" ) {
            swal('', 'All fields Required','warning');
            return false; 
        }

        $.ajax({
            url: 'ajax/doctors_time _slots/doctor_dates_insert.php',
            type: 'POST',
            data: subitem2,
            success: function(data) {
                console.log(data);  
                if(data == 1) {
                    swal("success", "\"" +doc_name1 + "\" Record Added  Successfully", "success");
                    // location.reload();
                    $("#FormId1")[0].reset();
                    Getdoctorstime();
                    clearData1();
                } else if(data == 2) {
                    swal("success", "\"" +doc_name1 + "\" Record Updated Successfully");
                    $("#Timeslot_id1").val('');
                    clearData1();
                }else if(data == 3) {
                        swal('',"\"" +doc_name1+ "\"  Already Date And Times Same Exists",'warning');
                    }else if(data == 0) {
                    swal('', "All Fields Required",'warning' );
                }
            },
            error: function(err)  {
                console.log(err);
            }
        });

    });

    // range clear data
    function clearData1() {
        $('.adding-new-record1').html('');
        NewInputsCount = 1;
        $('.adding-new-record1').append('<div class="row open-form">\
                    <input type="hidden" name="lastid1[]" id="lastid1" value="" >\
                    <div class="form-group col-lg-6 col-sm-12" style="margin-top:-40px;">\
                    <label for="">Starting Time<span class="text-danger">*</span></label>\
                        <input type ="time" class="form-control available_start_time" name="available_start_time1[]" id="available_start_time1' + NewInputsCount + '" value="" >\
                    </div>\
                    <div class="form-group col-lg-6 col-sm-12" style="margin-top:-40px;">\
                        <label for=""> Ending Time <span class="text-danger">*</span></label>\
                    <input type ="time" class="form-control " name="available_ending_time1[]" id="available_ending_time1'+ NewInputsCount + '" value=""  >\
                </div>\
        </div>');
        NewInputsCount++;
    }

    // Range from and to date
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

        $('#available_date1').attr('min', minDate);
    });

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

        $('#end_date1').attr('min', minDate);
    });







  
</script>

