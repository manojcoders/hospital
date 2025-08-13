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
    .tanNumber, .gstNumber{
    text-transform: uppercase;
}
    .TimeSlot{
        border: 1px solid;
        padding: 5px;
        margin: 8px;
        box-shadow: 1px 1px grey;
        text-align: center;
        width: 80px;
        height: 30px;
        color: white;
        cursor: pointer;
        font-size: 14px;
        padding: 5px;
        color: green;
    }
    .TimeSlot:focus{
        background-color: red;
        color: white;
    }

    .TimeSlot:active{
        background-color: red;
        color: white;
    }

    .TimeSlot:hover{
        background-color: green;
        color: white;
    }
    /* a {

}
a:visited {
  background: red;
} */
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
<div class="main-content">
    <section class="section">

        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Setting</h4>
            </li>
            <li class="breadcrumb-item active">Add/Modify Appointment</li>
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
                    <h4> Appointment Online </h4>
                </div>
                
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="" >
                    <div class="card-body">
                        <div class="row">


                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="date"> Date <span class="text-danger">*</span> </label>
                                <input type="date" class="form-control"  name="appoint_date" id="appoint_date"  value="<?php echo $currentDate ?>"/>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="Doctor Name"> Doctor Name <span class="text-danger">*</span> </label>
                                <select class="form-control form-select" name="doctor_name" id="doctor_name" onchange="GetDoctorTime()">
                                </select>
                            </div>



                            <div class="form-group col-lg-12 col-sm-12" id="myDIV">
                                <input type="hidden" name="start_time" id="start_time" value=""/>  
                                <input type="hidden" id="end_time" name="end_time"  value="" />
                                <label for="Time Slot"> Time Slot <span class="text-danger">*</span> </label>
                                <div class="row" id="showTimeSlot" name="showTimeSlot" id='myDIV1'>

                                </div>
                            </div>


                        </div>
                    </div>
                    <!-- <a href="delete.php?id=22" onclick="return confirm('Are you sure?')">Link</a> -->

                    <div class="card-footer text-center">
                    <!-- <button class="btn btn-primary" name="saveData" id="saveData" value="" data-bs-toggle='modal' data-bs-target='#basicModal' onclick='myFunction(`<?=$resAppointmentData->appoint_id ?>`,`<?=$resAppointmentData->patient_name?>`, `<?=$resAppointmentData->gender?>`, `<?=$resAppointmentData->mobile_number?>`, `<?=$resAppointmentData->patient_email?>`, `<?=$resAppointmentData->appoint_date?>`, `<?=$resAppointmentData->doctor_name?>`, `<?=$resAppointmentData->start_time ?>`,`<?=$resAppointmentData->end_time?>`,`<?=$resAppointmentData->doctor_fee?>`)'> Book pop</button> -->
                    </div>
                    
                </form>
                
                <div class="card-footer text-center">
                <!-- <button class="btn btn-primary" name="saveData" id="saveData" value="" data-bs-toggle='modal' data-bs-target='#basicModal' onclick='myFunction(`<?=$resAppointmentData->appoint_id ?>`,`<?=$resAppointmentData->patient_name?>`, `<?=$resAppointmentData->gender?>`, `<?=$resAppointmentData->mobile_number?>`, `<?=$resAppointmentData->patient_email?>`, `<?=$resAppointmentData->appoint_date?>`, `<?=$resAppointmentData->doctor_name?>`, `<?=$resAppointmentData->start_time ?>`,`<?=$resAppointmentData->end_time?>`,`<?=$resAppointmentData->doctor_fee?>`)'> Book pop</button> -->
                </div>
                
            
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Appointment List</h4>
                </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tableExport1" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                    <th> S.No </th>
                                    <th> Patient Name </th>
                                    <th> Gender </th>
                                    <th> Mobile </th>
                                    <th> Email </th>
                                    <th> Date </th>
                                    <th> Doctor Name </th>
                                    <th> Start Time </th>
                                    <th> End Time </th>
                                    <th> Doctor Fee </th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody id="showMenusData">
                            </tbody>                            
                        </table>
                    </div>
                </div>
            </div>


        <form action="" method="POST" id="deleteFormId">
            <input type="hidden" name="deleteID" id="deleteID" value="" />
        </form>
        <form action="" method="POST" id="deleteFormId1">
            <input type="hidden" name="deleteID1" id="deleteID1" value="" />
        </form>
    </section>

</div>
    <!-- basic modal -->
    <from action="" method="POST" id="FormId1">
        <div class="modal fade" id="basicModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
          aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Appointment Conformation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">

              <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="" >
                    <input type="hidden" name="appoint_id" id="appoint_id" value="" >
                    <div class="card-body">
                        <div class="row">
                            <p id="data"></p>
                            <div class="form-group col-lg-12 col-sm-12">
                                <label for="Patient Name"> Patient Name <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control"  name="patient_name" id="patient_name"  value=""/>
                                <span id="patient_nameID"></span>
                            </div>

                            <div class="form-group col-lg-12 col-sm-12">
                                <label for="patient_email" style="margin: 4px; margin-left: 40px;"> Gender <span class="text-danger">*</span></label>
                                <br> 
                                <div class="" style="margin: 5px; margin-left: 40px;">
                                <input type="radio" name="gender" id="male" value="Male"/> Male
                                <input type="radio" name="gender" id="female" value="Female" /> Female
                                <input type="radio" name="gender" id="other"  value="others" /> Others 
                                </div>                                 
                            </div>

                            <div class="form-group col-lg-12 col-sm-12">
                                <label for="mobileNumber"> Mobile <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control"  name="mobile_number" id="mobile_number"  value="" minlength="10" maxlength="10"/>
                                <span id="mobile_numberID"></span>
                            </div>

                            
                            <div class="form-group col-lg-12 col-sm-12">
                                <label for="patient_email"> Email  </label>
                                <input type="text" class="form-control"  name="patient_email" id="patient_email"  value=""/>
                            </div>


                            <div class="form-group col-lg-12 col-sm-12">
                                <label for="Doctor Name"> Doctor Fee <span class="text-danger">*</span> </label>
                                <input class="form-control" name="doctor_fee" id="doctor_fee" value=""/>
                            </div>

                        </div>
                    </div>
              <div class="modal-footer br">
                <button class="btn btn-primary" value="">Booking Conform</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
              </form>
              
            </div>
          </div>
        </div>
    </from>


<script>

</script>


<?php require_once("ajax/footer.php") ?>



<script>


$("document").ready(function() {
    GetDoctorName();

});


var elems = document.getElementsByClassName('confirmation');
    var confirmIt = function (e) {
        if (!confirm('Are you sure?')) e.preventDefault();
    };
    for (var i = 0, l = elems.length; i < l; i++) {
        elems[i].addEventListener('click', confirmIt, false);
    }

// slots times
function move(start_time, end_time){

  $('#start_time').val(start_time);
  $('#end_time').val(end_time); 
  
}



// doctor Names
function GetDoctorName(){
    $.ajax({
        url: "ajax/AppointmentBooking/getdoctors.php",
        type: 'get',
        dataType: 'json',
        success: function(data) {
            console.log(data);
            var optionData = '<option value=""> Select Doctor Name</option>';
            $.each(data, function(key, val) {
            optionData += '<option value="'+ val.doctors_time_id +'.' + val.doctorName_registrationNumber + '"> ' + val.doctorName_registrationNumber + ' </option>';
            });
        //   alert();
            $("#doctor_name").html(optionData);
        //   alert();
        },
        error: function(err) {
            console.log(err);
        }
});
}

// div times
function GetDoctorTime() {
      var timeId = $("#doctor_name").val();
      var item = {};
      item['doctors_time_id'] = timeId;
      console.log(item);
      
      $.ajax({
        url: "ajax/AppointmentBooking/AppoinmentGetTimes.php",
        type: 'post',
        data: item,
        success: function (data) {
           console.log(data);
          $("#showTimeSlot").html(data);
          $('#data').html(start_time);
        },
        error: function (err) {
          console.log(err);
        }
      });
    }




</script>
