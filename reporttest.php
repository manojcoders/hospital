<?php
require_once("ajax/header.php");
?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">menus</h4>
            </li>
            <li class="breadcrumb-item active">Patient Details</li>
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
                    <h4>Patient Details</h4>
                </div>
                
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                  
                    <div class="card-body">
                        <div class="row">
                        <div class="form-group col-lg-4 col-sm-12">
                                <label for="type_Id"> Patient   <span class="text-danger">*</span> </label>
                                <select class="form-select patient_id" id="type_Id" aria-label="Default select example" onchange=" getpatient(this.vlaue); " >
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-center">
                        <!-- <button class="btn btn-primary" name="saveData" id="saveData" value="">Submit</button> -->
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4>Patient Details</h4>
                </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                     <input type="hidden" name="patient_id" id="patient_id" value="" >

                        <table class="table" id="tableExportmedicine" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                    <th> S.No </th>
                                    <th> Patient Name </th>
                                    <th> Patient Type </th>
                                    <th> Date </th>
                                    <th> View </th>
                                </tr>
                            </thead>
                            <tbody id="getpatient"  class="getpatient">
                            </tbody>                            
                        </table>
                        
                    </div>
                </div>
            </div>
        </div>

    </section>              
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
  <h1 class="modal-title fs-5" id="exampleModalLabel">Patient Details</h1>
  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body" id="patient">
</div>
<div class="modal-footer">
  <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
  <button type="button" class="btn btn-primary">Save changes</button> -->
</div>
</div>
</div>
</div>

</div>

<?php require_once("ajax/footer.php") ?>

<script>

    $("document").ready(function() {
        Getpatienttype();
        getpatient();
      
    });

function Getpatienttype(){
        $.ajax({
        url:"ajax/Wphysician/Wtest.php",
        type:'get',
        dataType:'json',
        success:function(data){
            // console.log(data);
           var optionData = '<option value="">Select Patient Type </option>';
        //    console.log(optionData);
           $.each(data, function(key, val){
            optionData +='<option value="'+ val.patienttype_id +'">' + val.patient_type + '</option>';
           });
           $("#type_Id").html(optionData);
           
        //    console.log(optionData);
        },          
        error:function(err){
            console.log(err);
      }
   });
}

function getpatient(value){
    var type_Id =$("#type_Id").val();
    var part ={};
    part['patienttype_id'] = type_Id;
    // alert(type_Id);
    $("#tableExportmedicine").dataTable({
                retrieve: true,
            });
    $.ajax({
        url:"ajax/Wphysician/Wreport.php",
        type:'post',
        data: part,
        dataType:'json',
        success:function(data){
            console.log(data);
            var optionDatatable = '';
            $.each(data, function(key, val){
                optionDatatable +='<tr class="data-left-table" style=" font-size: 13px; text-align:center">\
                <td>' + val.patient_id + '</td>\
                <td>' + val.patient_name + '</td>\
                <td>' + val.patient_type + '</td>\
                <td>' + val.date + '</td>\
                <td style="cursor:pointer;"><a type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="patientD('+ val.patient_id+')">VIEW</a></td>\
            </tr>';
            });
            $("#getpatient").html(optionDatatable);
        },
        error:function(err){
            console.log(err);
        }
    });
}

// function getpatientall(){
//     var patient_id =$(".patient_id").val();
//     var part ={};
//     part['patient_id'] = patient_id;
//     // alert(type_Id);
//     $("#tableExportmedicine").dataTable({
//                 retrieve: true,
//             });
//     $.ajax({
//         url:"ajax/patientdetails/getpatientall.php",
//         type:'get',
//         data: part,
//         dataType:'json',
//         success:function(data){
//             console.log(data);
//             var optionDatatable = '';
//             $.each(data, function(key, val){
//                 optionDatatable +='<tr class="data-left-table" style=" font-size: 13px; text-align:center">\
//                 <td>' + val.patient_id + '</td>\
//                 <td>' + val.patient_name + '</td>\
//                 <td>' + val.patient_type + '</td>\
//                 <td>' + val.date + '</td>\
//                 <td style="cursor:pointer;"><a type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="patientD('+ val.patient_id+')">VIEW</a></td>\
//             </tr>';
//             });
//             $("#getpatient").html(optionDatatable);
//         },
//         error:function(err){
//             console.log(err);
//         }
//     });
// }

// function patientD(patient_id){
//         $("#patient_id").val(patient_id);
//         $.ajax({
//             url:'ajax/patientdetails/code.php',
//             type:'post',
//             data:{
//                 patient_id:patient_id,
//             },
//             success:function(data){
//             // console.log(data);
//             $("#patient").html(data);
//             },
//       })
// }

</script>
