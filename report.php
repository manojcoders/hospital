<?php
require_once("ajax/header.php");

?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Organization User Report</h4>
            </li>
            <li class="breadcrumb-item active"></li>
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
                    <h4>Organization </h4>
                </div>
                
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="">
                    <input type="hidden" name="org_id" id="org_id" value="" >
                    <div class="card-body">
                        <div class="row">
                        <div class="form-group col-lg-4 col-sm-12">
                                <label  for="report"> Organization  <span class="text-danger">*</span> </label>                          
                                <select  class="form-control form-select report"  name="report" id="report" onchange="getreport()">
                                    <!-- <option value="">Organization All</option>
                                    <option value="">select Organization </option> -->
                                </select>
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
                    <h4>Organization</h4>
                </div>

                
               

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tableExportP" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                <th> S.No </th>
                                    <th>Roles</th>
                                    <th>Organization</th>
                                    <!-- <th>Organization</th> -->
                                </tr>
                            </thead>
                            <tbody id="showPData" style="text-align:center;">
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
        // getreport();
        getorg();
    getpatient();

        // gettest();
    });

    // function getreport() {
    //     $.ajax({
    //         url: 'ajax/Wphysician/getreport.php',
    //         type: 'GET',
    //         success: function(data) {
    //             if(data) {
    //                 $("#showPData").html(data);
    //                 document.getElementById("FormId").reset();
                    
    //                 $("#tableExportP").dataTable().destroy();
    //                 $("#tableExportP").dataTable({
    //                     dom: 'Bfrtip',
    //                     buttons: [
    //                         'copy', 'csv', 'excel', 'pdf', 'print'
    //                     ]
    //                 });
    //             }
    //         },
    //         error: function(err)  {
    //             console.log(err);
    //         }
    //     });
    // }


    // function getMedichines() {
    //     $.ajax({
    //         url: 'ajax/Wphysician/gettest.php',
    //         type: 'get',
    //         dataType: 'json',
    //         success: function(data) {
    //            console.log(data);
    //             var optionData = '<option value=""> select Test Report </option>';
    //             $.each(data, function(key, val) {
    //                 optionData += '<option value="' + val.test_id + '"> ' + val.test_report + ' </option>';
    //             });
    //             $("#report" + id).html(optionData);
    //             if(value) {
    //                 $("#report" + id).val(value);
    //             }
    //         },
    //         error: function(err) {
    //             console.log(err);
    //         }
    //     });
    // }


 



function getorg(){
    $.ajax({
        url:'ajax/Wphysician/gettest.php',
        type: 'get',
        dataType: 'json',
        success:function(data){
            var optionData = '<option value="" selected="selected">select All Organization</option>';
            $.each(data, function(key, val){
                optionData +='<option value="'+ val.org_id +'">'+ val.organization_name +'</option>';
            });
            $("#report").html(optionData);
        },
        error:function(err){
            console.log(err);
        }
    });
}


// function getorg(){
// $.ajax({
//     url:'ajax/Wphysician/gettest.php',
//         type:'get',
//         dataType:'json',
//         success:function(data){
//             // console.log(data);
//            var optionData = '<option value="">Select Patient Type </option>';
//         //    console.log(optionData);
//            $.each(data, function(key, val){
//             optionData +='<option value="'+ val.patienttype_id +'">' + val.patient_type + '</option>';
//            });
//            $("#type_Id").html(optionData);         
//         //    console.log(optionData);
//         },          
//         error:function(err){
//             console.log(err);
//       }
//    });
// }


// get view patienttype end

// view table patientdetails start

// function getreport(){
//     // alert(1);
//     var org_id =$("#report").val();
//     alert(org_id);
//     var part ={};
//     part['org_id'] = org_id;
//     $.ajax({
//         url:'ajax/Wphysician/getall.php',
//         type:'post', 
//         data: part,
//         dataType:'json',
//         success:function(data){
//             console.log(data);
//             var optionDatatable = '';
//             $.each(data, function(key, val){
//                 optionDatatable +='<tr class="data-left-table" style="font-family: Arial, Helvetica, sans-serif; font-size: 14px; background-color:#f5f5f5">\
//                 <td>' + val.role_id + '</td>\
//                 <td>' + val.role_name + '</td>\
//                 <td>' + val.org_id + '</td>\
//             </tr>';
//             });
//             $("#showPData").html(optionDatatable);
//         },
//         error:function(err){
//             console.log(err);
// }
// });
// }


// function getreport(){
//     var report =$("#report").val();
//     var part ={};
//     part['org_id'] = org_id;
//     console.log(part)
//     $("#tableExportP").dataTable({
//                 retrieve: true,
//             });
//     $.ajax({
//         url:"ajax/Wphysician/getall.php",
//         type:'post',
//         data: part,
//         dataType:'json',
//         success:function(data){
//             console.log(data);
//             var optionDatatable = '';
//             $.each(data, function(key, val){
//                 optionDatatable +='<tr class="data-left-table" style=" font-size: 13px; text-align:center">\
//                 <td>' + val.role_id + '</td>\
//                 <td>' + val.role_name + '</td>\
//                 <td>' + val.org_id + '</td>\
//             </tr>';
//             });
//             $("#showPData").html(optionDatatable);
//         },
//         error:function(err){
//             console.log(err);
//  }
// });
// }



function getreport(value){
    var report =$("#report").val();
    var part ={};
    part['org_id'] = report;
    // alert(type_Id);
    $("#tableExportP").dataTable({
                retrieve: true,
            });
    $.ajax({
        url:"ajax/Wphysician/getall.php",
        type:'post',
        data: part,
        dataType:'json',
        success:function(data){
            console.log(data);
            var optionDatatable = '';
            $.each(data, function(key, val){
                optionDatatable +='<tr class="data-left-table" style=" font-size: 13px; text-align:center">\
                <td>' + val.role_id + '</td>\
                <td>' + val.role_name + '</td>\
                <td>' + val.org_id + '</td>\
            </tr>';
            });
            $("#showPData").html(optionDatatable);
        },
        error:function(err){
            console.log(err);
        }
    });
}



// function getreport(){
//     var report =$("#report").val();
//     var part ={};
//     part['org_id'] = report;
//     $.ajax({
//         url:"ajax/Wphysician/getall.php",
//         type:'post', 
//         data: part,
//         dataType:'json',
//         success:function(data){
//             var optionDatatable = '';
//             $.each(data, function(key, val){
//                 console.log(data);
//                 optionDatatable +='<tr class="data-left-table" style="font-family: Arial, Helvetica, sans-serif; font-size: 14px; background-color:#f5f5f5">\
//                 <td>' + val.role_id + '</td>\
//                 <td>' + val.role_name + '</td>\
//                 <td>' + val.org_id + '</td>\
//             </tr>';
//             });
//             $("#showPData").html(optionDatatable);
//             if(data == 1) {
//                 getreport();
//                     } else if(data == 2) {
//                         getreport();
//                     } else {
//                     }  
//         },
//         error:function(err){
//             console.log(err);
//         }
//     });
// }
</script>




