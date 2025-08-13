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

.PAN
    {
        text-transform: uppercase;
    }
    .error
    {
        color: Red;
        visibility: hidden;
    }

</style>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Access Control</h4>
            </li>
            <li class="breadcrumb-item active">Access Control / Roles</li>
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
                    <h4>Roles</h4>
                    <!-- <button class="btn btn-primary"><i class="fas fa-plus"></i> Add Investigations</button> -->
                </div>
                
                <form method="POST" id="rolesformid" action="" enctype="multipart/form-data" class="" novalidation="">
                    <input type="hidden" name="roles_hid_id" id="roles_hid_id" value="" >
                    <div class="card-body">
                        <div class="row">
                            
                        <div class="form-group col-lg-3 col-sm-12">
                                <label for="roles Name"> Role Name <span class="text-danger"></span></label>
                                <input type="text" class="form-control" name="roleName" id="roleName" value=""  title="Please Enter Valid Roles Name" required> 
                                  
                            </div>

                            <!-- <div class="form-group col-lg-3 col-sm-12">
                                <label for="tan number">Tan Number <span class="text-danger error" id="pan"></span></label>
                                <input type="text" class="form-control" class="pan" name="tanNumber" id="tanNumber" value="" minlength="10" maxlength="10" title="Please Enter Valid Tan Number" required>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                            <label for="percentage">Percentage <span class="text-danger"></span></label>
                                <select class="form-control form-select" name="percentage" id="percentage" value="">
                                     <option value="select">Select</option>
                                     <option value="18%">18%</option>
                                     <option value="18.5%">18.5%</option>
                                     <option value="16%">16%</option>
                                     <option value="16.5%">16.5%</option>
                                     <option value="12%">12%</option>
                                </select>
                                <input type="text" class="form-control" name="percentage" id="percentage" value="" title="Please Enter Valid Percentage" required>
                            </div> -->
                            

                            <div class="card-footer text-center">
                        <!-- <button class="btn btn-primary" name="saveData" id="saveData" value=""><i class='fas fa-save'></i> Save</button> -->
                        <button class="btn btn-primary" name="saveData" id="saveData" value="">Submit</button>
                        <!-- <button class="btn btn-primary" name="print" id="print" value=""><i class="fas fa-print"></i> Print</button>
                        <button class="btn btn-primary" name="email" id="email" value=""><i class="fas fa-envelope"></i> Email</button>
                        <button class="btn btn-primary" name="sms" id="sms" value=""><i class="fas fa-sms"></i>  SMS</button> -->

                    </div>
                        </div>
                    </div>

                    <!-- <div class="card-footer text-center">
                        <button class="btn btn-primary" name="saveData" id="saveData" value="">Submit</button>
                    </div> -->
                </form>
            </div>

            <div class="card">
                <div class="card-header"> 
                    <h4>Roles List</h4>
                </div>     
                <div class="card-header">
               <!-- <div class="form-group col-lg-5 col-sm-12">
               <button type="button" class="btn btn-primary btn-csv" onclick="exportTableToCSV('members.csv')">CSV</button> 
               <button type="button" class="btn btn-primary btn-print" value="Print Table" onclick="myApp.printTable()"/>Print</button>
               <button type="button" class="btn btn-primary btn-Pdf" value="Pdf" onclick="()">PDF</button>
                </div> -->

               </div>
                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tableroles1" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                    <th>Id</th>
                                    <th>Role Name</th>
                                    <!-- <th>Tan Number</th>
                                    <th>Percentage</th>
                                    <th>Amount</th> -->
                                    <th class="action">Action</th>
                                </tr>
                            </thead>
                            <tbody id="roles" class="text-center">

                            </tbody>                            
                        </table>
                        
                    </div>

                <form method="POST" id="inputid" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
                    <div class="card-body">
                        <div class="row">
                            <!-- <div class="card-footer text-center">
                                <button class="btn btn-primary" name="print" id="print" value="">Print</button>
                            </div> -->
                        </div>
                    </div>

                </form>
                
                </div>

            </div>
        </div>
        

        <form action="" method="POST" id="deleterolesFormid">
            <input type="hidden" name="deleterolesid" id="deleterolesid" value="" /> 
        </form> 

            </div>
        </div>
        
    </section>

</div>

<?php require_once("ajax/footer.php") ?>



<script>

// get ajax start

    $("document").ready(function() {
        Getroles();
    });

    function Getroles() {
        $.ajax({
            url: 'ajax/accesscontrol/getroles.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#roles").html(data);
                    document.getElementById("rolesformid").reset();
                    // $("#tabletax1").dataTable().destroy();
                    $("#tableroles1").dataTable({
                        // destroy: true,
                        retrieve: true,
                        // paging: false,
                        // dom: 'Bftrip',
                        // dom: '<"top"B>rt<"bottom"flip><"clear">',
                        dom: 'lBrftip',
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
// get ajax end

// insert edit start 

$("#rolesformid").submit(function(){
    //    alert(1);
        var role_id = $("#roles_hid_id").val();
        var roleName = $("#roleName").val();

        if(roleName != "" ) {
            // alert(3);   
            event.preventDefault();
            $.ajax({
                url: 'ajax/accesscontrol/insertroles.php',
                type: 'POST',
                data: {
                    'roles_hid_id':role_id,
                    'roleName':roleName
                },
                success: function(data) {
                    // alert(3);
                    console.log(data);
                    // return;
                    if(data == 1) {
                        swal('', ' Added Successfully', 'success');
                        // swal("Success", "Added Successfully");
                        Getroles();
                        $('#formid').load('taxes.php');
                    } else if(data == 2) {
                        swal('', " Updated \"" + roleName + "\" Successfully", "success");
                        // swal("Success", "Updated Successfully");
                        Getroles();
                    } else {
                        swal('','Error occured. Please try again', 'error');
                        // swal("error", "Error occured. please try again");
                        
                    }
                },
                error: function(err)  {
                    // alert(4);
                    console.log(err);
                }
            });
        }

    })

    // insert ajax end
  
    // edit ajax start

function editroles(role_id,roleName) {
        // alert(5);
    $("#roles_hid_id").val(role_id);
        $("#roleName").val(roleName);
    }
// edit ajax end

    // delete ajax start

function deleteroles(role_id, roleName) {    
        swal({
            title: "Are you sure?",
            text: "Do you wish to delete \"" + roleName + "\" Taxes!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/accesscontrol/rolesdelete.php',
                    type: 'POST',
                    data: {
                        'role_id': role_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            // swal(' Deleted Successfully', 'success');
                            swal("\"" + roleName + "\"", "Deleted Successfully");
                            Getroles();
                        } else {
                            // swal('','Error occured. Please try again', 'error');
                            swal("error", "Error occured. please try again");
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });

                
                $('#deleterolesid').val(role_id);
                swal('',' Deleted Successfully', 'success').then((result) => {
                    $('#deleterolesformid').submit();
                });
            }
        });
    }
    

    


</script>

<!-- delete ajax end -->


<!-- roles name validation start -->

<script>
//     $(function () {
//         $("#roleName").keypress(function (e) {
//             var keyCode = e.keyCode || e.which;
 
//             $("#lblError").html("");
 
//             //Regex for Valid Characters i.e. Alphabets.
//             var regex = /^[A-Za-z]+$/;
 
//             //Validate TextBox value against the Regex.
//             var isValid = regex.test(String.fromCharCode(keyCode));
//             if (!isValid) {
//                 $("#lblError").html("Only Alphabets allowed.");
//             }
 
//             return isValid;
//    });
// });
</script>



<!-- roles name validation end -->

