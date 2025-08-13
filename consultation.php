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

    .TimeSlot{
        border: 1px solid;
        padding: 5px;
        margin: 8px;
        box-shadow: 1px 1px green;
        text-align: center;
        width: 80px;
        height: 30px;
        color: green;
        cursor: pointer;
        font-size: 14px;
    }
    .TimeSlot:hover{
        background-color: green;
        color: white;
    }
    .TimeSlot2{
        border: 1px solid;
        padding: 5px;
        margin: 8px;
        box-shadow: 1px 1px grey;
        text-align: center;
        width: 80px;
        height: 30px;
        background-color: grey;
        color: white;
        cursor: pointer;
        font-size: 12px;
    }
</style>

<!-- Main Content -->
<div class="main-content" id="cons">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Services</h4>
            </li>
            <li class="breadcrumb-item active">Consultation</li>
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
                    <h4>Consultation</h4>
                </div>
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" >
                    <input type="hidden" name="consul_id" id="consul_id" value="" >
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-lg-5 col-sm-12">
                                <label for="patient_name"> Patient Name <span class="text-danger">*</span> </label>
                                <input class="form-control"  name="patient_name" id="patient_name" value=""  >
                                <span id="lblError" style="color: gray"></span>
                            </div>

                            <div class="form-group col-lg-5 col-sm-12">
                                <label for="date"> Date <span class="text-danger">*</span> </label>
                                <input type="date" class="form-control"  name="select_date" id="select_date"  value="<?php echo $currentDate ?>"/>
                            </div>

                            <div class="form-group col-lg-5 col-sm-12">
                                <label for="contact_num"> Contact Number <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="contact_num" id="contact_num" value="" >
                                <span id="lblError1" style="color: gray"></span>

                            </div>

                            <div class="form-group col-lg-5 col-sm-12">
                                <label for="consul_fee"> amount <span class="text-danger">&#8377;</span> </label>
                                <input type="number" class="form-control" name="consul_fee" id="consul_fee" value="" step="0.01"  min="0.1" max="10000" >                              
                            </div>  

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="doctor "> Doctor Name <span class="text-danger">*</span> </label>
                                <select class="form-control form-select" name="doctor" id="doctor" onchange="GetDoctorTime()">
                                <option value="">Select Date</option>
                                </select>
                            </div>

                            <div class="form-group col-lg-12 col-sm-12" id="myDIV">
                                <label for="Time Slot"> Time Slot <span class="text-danger">*</span> </label>
                                <div class="row" id="showTimeSlot" name="showTimeSlot">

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
                    <h4>Consultations List</h4>
                </div>

                <div class="card-body" id="showMenusData">
                    <div class="col-12 col-md-12 table-responsive">
                        
                        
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
        Getconsult();
        // get_doctor();
        GetDoctorName();
    });

function Getconsult() {
      $.ajax({
            url: 'ajax/consultation/getconsult.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#showMenusData").html(data);
                    document.getElementById("FormId").reset();
                    // $("#tableExport1").dataTable().destroy();
                    $("#tableExport1").dataTable({
                       // destroy: true,
                       retrieve: true,
                        // paging:false,
                        // dom: 'Bfrtip',
                        dom: 'lBrftip',
                        buttons: [
                                    {
                                        extend: 'copy',
                                        exportOptions: {
                                        columns: [ 0, 1, 2, 3, 4,5,6 ]
                                        },
                                    },
                                    {
                                        extend: 'excel',
                                        exportOptions: {
                                        columns: [ 0, 1, 2, 3, 4,5,6 ]
                                        },
                                    },
                                    {
                                        extend: 'csv',
                                        exportOptions: {
                                        columns: [ 0, 1, 2, 3, 4,5,6]
                                        },
                                    },
                                    {
                                        extend: 'pdf',
                                        exportOptions: {
                                        columns: [ 0, 1, 2, 3,4,5,6]
                                        },
                                    },
                                    {
                                        extend: 'print',
                                        exportOptions: {
                                        columns: [ 0, 1, 2, 3, 4,5,6 ]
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

// function get_doctor(){
//         $.ajax({
//         url:"ajax/consultation/getdoctor.php",
//         type:'get',
//         dataType:'json',
//         success:function(data){
//             console.log(data);
//            var optionData = '<option value="">Select Doctors</option>';
//            console.log(optionData);
//            $.each(data, function(key, val){
//             optionData +='<option value="'+ val.doctor_name +'">' + val.doctor_name + '</option>';
//            });
//            $("#doctor").html(optionData);
//            console.log(optionData);
//         },
//         error:function(err){
//             console.log(err);
//       }
//    });
// }


    $("#FormId").submit(function() {
    
        var consul_id = $("#consul_id").val();
        var patient_name = $("#patient_name").val();
        var patient_date = $("#select_date").val();
        var contact_num = $("#contact_num").val();
        var consul_fee = $("#consul_fee").val();
        var doctor = $("#doctor").val();
        var showTimeSlot =$("#showTimeSlot").val();

        if(patient_name != "" && patient_date != "" && doctor != "") {
            event.preventDefault();
            $.ajax({
                url: 'ajax/consultation/addconsult.php',
                type: 'POST',
                data: {
                    'consul_id':consul_id,
                    'patient_name':patient_name,
                    'select_date':patient_date,
                    'contact_num':contact_num,
                    'consul_fee' :consul_fee,
                    'doctor':doctor,
                    'showTimeSlot':showTimeSlot
                },
                success: function(data) {
                console.log(data);

                    if(data == 1) {
                        swal('', 'Menu Added Successfully', 'success');
                        Getconsult();
                        GetDoctorName();
                    } else if(data == 2) {
                        swal('', 'Consultation Updated Successfully', 'success');
                        Getconsult();
                        GetDoctorName();
                    } else {
                        swal('','Error occured. Please try again', 'error')
                    }
                },
                error: function(err)  {
                    console.log(err);
                }
            });

// $("#FormId").load("consultation.php");

        }

    })

    function editMenus(consul_id, patient_name, patient_date, contact_num,consul_fee,doctor,showTimeSlot) {
        $("#consul_id").val(consul_id);
        $("#patient_name").val(patient_name);
        $("#select_date").val(patient_date);
        $("#contact_num").val(contact_num);
        $("#consul_fee").val(consul_fee);
        $("#doctor").val(doctor);
        $("#showTimeSlot").val(showTimeSlot);
    }

    function deleteMenus(consul_id, patient_name) {
        swal({
            title: "Are you sure?",
            text: "Do you realy want to delete Consultation Details!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/consultation/deleteconsult.php',
                    type: 'POST',
                    data: {
                        'consul_id':consul_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal('', 'Consultation Details Deleted Successfully', 'success');
                            Getconsult();
                        } else {
                            swal('','Error occured. Please try again', 'error')
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });

                $('#deleteID').val(consul_id);
                swal('', patient_name + ' Deleted Successfully', 'success').then((result) => {
                    $('#deleteFormId').submit();
                });
            }
        });
    }

// doctor Names
function GetDoctorName(){
    $.ajax({
        url: "ajax/consultation/getdoctor.php",
        type: 'get',
        dataType: 'json',
        success: function(data) {
            console.log(data);
            var optionData = '<option value=""> Select Doctor Name</option>';
            $.each(data, function(key, val) {
            optionData += '<option value="'+ val.doctors_time_id +',' + val.doctorName_registrationNumber + '"> ' + val.doctorName_registrationNumber + ' </option>';
            });
        //   alert();
            $("#doctor").html(optionData);
        //   alert();
        },
        error: function(err) {
            console.log(err);
        }
    });
}

function GetDoctorTime() {
      var timeId = $("#doctor").val();
      var item = {};
      item['doctors_time_id'] = timeId;
      console.log(item);
      
      $.ajax({
        url: "ajax/consultation/consultgettime.php",
        type: 'post',
        data: item,
        success: function (data) {
           console.log(data);
          $("#showTimeSlot").html(data);
        },
        error: function (err) {
          console.log(err);
        }
      });
    }


function myFunction() {
  var x = document.getElementById("myDIV");
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
}

    // current 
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

    $('#select_date').attr('min', minDate);
});



// $("#saveData").click(function(){
              
//               var patient_name = $("#patient_name").val();
//               var patient_date = $("#patient_date").val();
//               var contact_num = $("#contact_numcontact_num").val();
//               var consul_fee = $("#consul_fee").val();
//               var doctor = $("#doctor").val();
//               var showTimeSlot = $("#showTimeSlot").val();
//                     if(patient_name == "" || patient_date == "" || contact_num == "" || consul_fee == "" || doctor == "" || showTimeSlot == "") {
//                       swal('', 'All fields Required','warning')
//                         // alert("Please Enter Doctor Name")
//                 return false; 
//                     }
//       });


$(function () {
        $("#patient_name").keypress(function (e) {
            var keyCode = e.keyCode || e.which;
 
            $("#lblError").html("");
 
            //Regex for Valid Characters i.e. Alphabets.
            var regex = /^[A-Za-z ]+$/;
 
            //Validate TextBox value against the Regex.
            var isValid = regex.test(String.fromCharCode(keyCode));
            if (!isValid) {
                $("#lblError").html("Only Alphabets allowed.");
            }

            return isValid;
        });
    });

    $(function () {
        $("#contact_num").keypress(function (e) {
            var keyCode = e.keyCode || e.which;
 
            $("#lblError1").html("");
 
            //Regex for Valid Characters i.e. Alphabets.
            var regex = /^[0-9 ]+$/;
 
            //Validate TextBox value against the Regex.
            var isValid = regex.test(String.fromCharCode(keyCode));
            if (!isValid) {
                $("#lblError1").html("Only Numnbers allowed.");
            }

            return isValid;
        });
    });
</script>