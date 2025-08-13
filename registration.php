<?php
require_once("ajax/header.php");
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>

.btn-group, .btn-group-vertical {
    position: relative;
    display: -webkit-inline-box;
    display: -ms-inline-flexbox;
    display: inline-flex;
    vertical-align: middle;
    margin-top: 20px;
}
.password-container {
      position: relative;
    }
.toggle-password{
    cursor: pointer;  
    position: absolute;
    top: 50%;
    right: 20px;
    transform: translateY(-20%);
    font-size: 25px;
}
.eyeIcon{
    width:20px;
}

</style>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Access Control</h4>
            </li>
            <li class="breadcrumb-item active">Registration</li>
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
                    <h4>Registration</h4>
                    <!-- <button class="btn btn-primary"><i class="fas fa-plus"></i> Add Investigations</button> -->
                </div>
                
                <form method="POST" id="regisformid" action="" enctype="multipart/form-data" >
                    <input type="hidden" name="regis_hid_id" id="regis_hid_id" value="" >
                    <div class="card-body">
                        <div class="row">
  
                        <div class="form-group col-lg-4 col-sm-12">
                                <label for="User Name"> User Name <span class="text-danger">*</span></label>
                                <!-- <span id="lblError1"></span> -->
                                <div class = "input-group">
                                      <div class= "input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-user"></i>
                                        </div>
                                      </div>
                                    <input type="text" class="form-control" name="admin_name" id="admin_name" value="" minlength="" maxlength="" title="Please Enter Valid User Name" > 
                                </div>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="Email">Email <span class="text-danger">*</span></label>
                                <div class = "input-group">
                                      <div class= "input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                      </div>
                                    <span id="lblError2"></span>
                                    <input type="text" class="form-control" name="email" id="email"  value="" title="Please Enter Valid Email" >
                                </div>
                            </div>


                            <div class="form-group col-lg-4 col-sm-12">
                              <label for="Contact" class="contact">Contact <span class="text-danger">*</span></label>
                               <div class = "input-group">
                                      <div class= "input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="bi bi-telephone-fill"></i>
                                        </div>
                                      </div>
                                  <input type="text" class="form-control" class="contact" name="contact" id="contact" value=""  >
                                </div>

                            </div>

                            <div class="form-group col-lg-4 col-sm-12 password-container" id="password_field" >
                            <label for="Password" class="password"> Password <span class="text-danger">*</span></label>
                            <div class = "input-group">
                                      <div class= "input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-lock"></i>
                                        </div>
                                      </div>
                              <input type="Password" class="form-control" class="password" name="security_password" id="security_password" value="" title="Please Enter Valid password">
                            </div>
                            <div class="toggle-password">
                                <img id="eyeIcon" class="eyeIcon" src="img/hidden.png" alt="Eye Icon">
                            </div>
                        </div>

                            <div class="form-group col-lg-4 col-sm-12">
                            <label for="security" class="security"> Roles <span class="text-danger">*</span></label>
                               <div class = "input-group">
                                      <div class= "input-group-prepend">
                                        <div class="input-group-text">
                                            <i class="fas fa-users"></i>
                                        </div>
                                      </div>
                                   <select class="form-control form-select" name="security" id="security">
                                   </select>
                                </div>  
                            </div>
                            <?php 
                            if($SessionUserId == "1"){
                                ?>
                           <div class="form-group col-lg-4 col-sm-12">
                                <label for="organizations">Organization <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-buildings-fill"></i></span>
                                    <select class="form-control form-select" name="organizations" id="organizations">
                                        <!-- Options go here -->
                                    </select>
                                </div>
                            </div>
                            <?php
                            }
                            ?>

                            <div class="card-footer text-center">
                        <button class="btn btn-primary" name="regisdata" id="regisdata" value="">Submit</button>
                    </div>
                        </div>
                    </div>

                </form>
            </div>

            <div class="card">
                <div class="card-header"> 
                    <h4>Registration List</h4>
                </div>     
                <div class="card-header">
               </div>
                <div class="card-body" id="regis">
                    <div class="col-12 col-md-12 table-responsive">
                        <!-- <table class="table" id="tableregis1" style="width:100%;">
                            <tbody id="" class="text-center">

                            </tbody>                            
                        </table> -->
                    </div>

                <form method="POST" id="regisinputid" action="" enctype="multipart/form-data" class="needs-validation" novalidate="">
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
        

        <form action="" method="POST" id="deleteregisFormid">
            <input type="hidden" name="deleteregisid" id="deleteregisid" value="" /> 
            <input type="hidden" name="role_id" id="role_id">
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
        Getregis();
        Getsecurity();
        Getroleid();
        GetOrganization();
    });

    function togglePasswordVisibility() {
  const passwordInput = document.getElementById("security_password");
  const passwordIcon = document.getElementById("eyeIcon");

  if (passwordInput.type === "password") {
    passwordInput.type = "text";
    passwordIcon.src = " img/eye.png"; // Image source for open eye icon
  } else {
    passwordInput.type = "password";
    passwordIcon.src = " img/hidden.png"; // Image source for closed eye icon
  }
}

const eyeIcon = document.getElementById("eyeIcon"); 
eyeIcon.addEventListener("click", togglePasswordVisibility);

var org_id = '<?=$SessionOrgId ?>';

    function Getregis() {
        $.ajax({
            url: 'ajax/accesscontrol/registration/getregistration.php',
            type: 'GET',
            success: function(data) {
                
                if(data) {
                    $("#regis").html(data);
                    document.getElementById("regisformid").reset();
                    var buttons_array =  [ 0, 1, 2, 3, 4]; 
                    if(org_id == "0"){
                        buttons_array = [ 0, 1, 2, 3, 4, 5];
                        }
                    // $("#tabletax1").dataTable().destroy();
                    $("#tableregis1").dataTable({
                        // destroy: true,
                        retrieve: true,
                        // paging: false,
                        // dom: 'Bftrip',
                        // dom: '<"top"B>rt<"bottom"flip><"clear">',
                        dom: 'lBrftip',
                        buttons: [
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
                console.log(data);
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }

    function Getsecurity() {
        $.ajax({
            url: 'ajax/accesscontrol/registration/getsecurity.php',
            type: 'GET',
            dataType:'json',
            success: function(data) {
                var optiondata = '<option value="">Select Security</option>';
                $.each(data, function(key, val){
                    optiondata +='<option value="'+ val.role_id +'">' +val.role_name + '</option>'
                });
                $("#security").html(optiondata);
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }

// get Organization
    function GetOrganization() {
        $.ajax({
            url: 'ajax/accesscontrol/registration/getOrganization.php',
            type: 'GET',
            dataType:'json',
            success: function(data) {
                console.log(data);
                var optiondata = '<option value="">Select Organization</option>';
                $.each(data, function(key, val){
                    optiondata +='<option value="'+ val.org_id +'">' +val.organization_name + '</option>'
                });
                $("#organizations").html(optiondata);
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }

    function Getroleid(){
        var role_id = $('#role_id');
        $.ajax({
            url:'ajax/accesscontrol/registration/getroleid.php',
            type: 'GET',
            datatype: 'json',
            success: function(data) {
                console.log(data);
                // You can use the role_id variable here or send it as part of the data
            data.role_id = role_id.val();
            },
        });
    }

    $("#regisformid").submit(function(){
        event.preventDefault();
        var security_id = $("#regis_hid_id").val();
        var admin_name = $("#admin_name").val().trim();
        var email = $("#email").val();  

        var contact = $("#contact").val();
        var security_password = $("#security_password").val();
        var security = $("#security").val();
        var organizations = $("#organizations").val();

        if(admin_name != "" && email != "" && contact != "" && security != "" && organizations != ""){
        } else {
            swal('', 'Please fill all the mandatory fields!','warning');
            return ;
        } 

        if (security_password == null || security_password == ""){
            swal('', 'Please Enter Password!','warning');
            return ;
       } 

        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test($('#email').val())) {
            swal('', 'Please enter a valid email address', 'warning');
            return;
        }

        if(!$('#contact').val().match('[0-9]{10}')){
            swal('', 'Please Enter 10 digit mobile number','warning');
            return;
        }

            $.ajax({
                url: 'ajax/accesscontrol/registration/insertregistration.php',
                type: 'POST',
                data: {
                    'regis_hid_id':security_id,
                    'admin_name':admin_name,
                    'email':email,
                    'contact':contact,
                    'security_password': security_password,
                    'security':security,
                    'organizations':organizations
                },
                success: function(data) {
                    console.log(data);
                    if(data == 1) {
                        swal('', ' Register Successfully', 'success');
                        $("#regis_hid_id").val('');
                        Getregis();
                        Getsecurity()
                        GetOrganization()
                    } else if(data == 2) {
                        
                        swal({
                    title: '',
                    text: 'Updated Successfully',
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
                    $("#regis_hid_id").val('');
                    Getregis();
                        Getsecurity()
                        GetOrganization()
                     
                    location.reload(); // Refresh the page
                });
                        
                    } else if(data == 4) {
                        swal('', "  User Name Already Exists", "warning");
                    } else if(data == 5) {
                        swal('', "   Email Already Exists", "warning");
                    } else if(data == 6) {
                        swal('', "  Contact Already Exists", "warning");
                    } else {
                        swal('','Error occured. Please try again', 'error');
                    }
                },
                error: function(err)  {
                    console.log(err);
                }
            });
      

    });


    // insert ajax end
  
    // edit ajax start

    function showPasswordField() {
    $("#password_field").show();
}

    function editregis(security_id,admin_name,email,contact,security_password,security,organizations) {
        window.scrollTo(0,0);
        
        $("#regis_hid_id").val(security_id);
        $("#admin_name").val(admin_name);
        $("#email").val(email);
        $("#contact").val(contact);
        $("#security_password").val(security_password);
        $("#security").val(security);
        $("#organizations").val(organizations);

        $("#password_field").hide();

        

    }

// edit ajax end

    // delete ajax start

    function deleteregis(security_id, admin_name) {    
        swal({
            title: "Are you sure?",
            text: "Do you wish to delete Registration Record!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/accesscontrol/registration/deleteregistration.php',
                    type: 'POST',
                    data: {
                        'security_id': security_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            // swal(' Deleted Successfully', 'success');
                            swal("Registration Record", "Deleted Successfully");
                            Getregis();
                            Getsecurity()
                        } else {
                            // swal('','Error occured. Please try again', 'error');
                            swal("error", "Error occured. please try again");
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                
                $('#deleteregisid').val(security_id);
                swal('',' Deleted Successfully', 'success').then((result) => {
                    $('#deleteregisFormid').submit();
                });
            }
        });
    }

// delete ajax end

// phone number validation start

const $input = document.querySelector("#contact");
const PHONENUMBER_ALLOWED_CHARS_REGEXP = /[0-9\10/10]+/;

$input.addEventListener("keypress", (e) => {
  if (!PHONENUMBER_ALLOWED_CHARS_REGEXP.test(e.key)) {
    e.preventDefault();
    swal("Only Numbers Allowed.");
  }
});

$input.addEventListener("paste", (e) => {
  e.preventDefault();
  const pastedData = e.clipboardData.getData("text/plain");
  const cleanedValue = pastedData.replace(/[^\d\10/10]+/g, ""); // Remove non-numeric characters
  document.execCommand("insertText", false, cleanedValue);
});

setInterval(function () {
  original = document.getElementById("contact").value;
  if (original.length > 10) {
    lastCharRemove = original.slice(0, original.length - 1);
    document.getElementById("contact").value = lastCharRemove;
  }
}, 100);


// phone number validation end

// no spacing allowed for user name start

// $(function () {
//         $("#admin_name").keypress(function (e) {
//             var keyCode = e.keyCode || e.which;
 
//             $("#lblError1").html("");
 
//             //Regex for Valid Characters i.e. Alphabets.
//             var regex = /^[A-Za-z0-9 ]+$/;
 
//             //Validate TextBox value against the Regex.
//             var isValid = regex.test(String.fromCharCode(keyCode));
//             if (!isValid) {
//                 $("#lblError1").html("Only Alphabets&Number allowed.");
//             }
//             return isValid;
//    });
// });
// $(function () {
//     $("#admin_name").keyup(function () {
//         var organizationName = $(this).val();
//         if (!organizationName.trim()) {
//         $(this).val('');
//         }
//     });
// });



// Your existing code
$(function () {
  $("#admin_name").keypress(function (e) {
    var keyCode = e.keyCode || e.which;
    $("#lblError1").html("");

    // Regex for Valid Characters i.e. Alphabets.
    var regex = /^[A-Za-z.\s]+$/;

    // Validate TextBox value against the Regex.
    var isValid = regex.test(String.fromCharCode(keyCode));
    if (!isValid) {
      $("#lblError1").html("Only Alphabets allowed.");
    }
    return isValid;
  });
});

$(function () {
  $("#admin_name").keyup(function () {
    var organizationName = $(this).val();
    if (!organizationName.trim()) {
      $(this).val('');
    }
  });
});

$(function () {
  $("#admin_name").on("paste", function (e) {
    var pastedData = e.originalEvent.clipboardData.getData("text/plain");
    var cleanedValue = pastedData.replace(/[^A-Za-z ]/g, ""); // Remove non-alphabetic characters
    document.execCommand("insertText", false, cleanedValue);
    e.preventDefault();
  });
});





// no spacing allowed for user name end

// no spacing allowed for email start

$(function () {
        $("#email").keypress(function (e) {
            var keyCode = e.keyCode || e.which;
 
            $("#lblError2").html("");
 
            //Regex for Valid Characters i.e. Alphabets.
            var regex = /^[A-Za-z0-9@.]+$/;
 
            //Validate TextBox value against the Regex.
            var isValid = regex.test(String.fromCharCode(keyCode));
            if (!isValid) {
                $("#lblError2").html("Only Alphabets&Number allowed.");
            }
 
            return isValid;
   });
});

// no spacing allowed for email end




</script>









