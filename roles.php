<?php
require_once('ajax/header.php');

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
        <h4 class="page-title m-b-0">Access Control</h4>
      </li>
      <li class="breadcrumb-item active">Roles</li>
    </ul>
    <form method="POST" action="" id="rolesformid" >
      <div class="col-12 col-md-12 col-lg-12">
        <div class="card">
          <div class="card-header">
            <h4>Roles</h4>
          </div>
          <!-- <p style="<?= $color; ?>;font-size:18px;padding-left:27px;"><?= $message; ?></p> -->
          <div class="card-body">
            <div class="row">
              <div class="form-group col-12 col-md-6 col-lg-3">
                <label> Role Name <span class="text-danger">*</span></label>
                <input type="hidden" name="role_id" id="role_id" value="" />
                <input class="form-control" name="role_name" id="role_name" value="" >
              </div>
            </div>
            <div id="getmenu">
              <?php
              if($SessionUserId=="1"){
                $qryGetRoleMenus = mysqli_query($conn, "SELECT * FROM menus WHERE status='1' and menu_type='p' ORDER BY menu_order ") or die(mysqli_error($conn));
                while ($resGetRoleMenus = mysqli_fetch_object($qryGetRoleMenus)) {
              ?>
                <br>
                <div class="section-title">Menu</div>
                <div class="form-group meuns">
                  <div class="pretty p-icon p-smooth">
                  <input type="checkbox" name="menu_id[]" id="menu<?= $resGetRoleMenus->menu_id ?>" value="<?= $resGetRoleMenus->menu_id ?> " onclick='selecteall(<?= $resGetRoleMenus->menu_id ?>)'/>
                    <div class="state p-success">
                      <i class="icon material-icons">done</i>
                      <label><b><?= $resGetRoleMenus->menu_name ?></b></label>
                    </div>
                  </div>
                </div>

                <?php
                $qryGetRoleSubMenus = mysqli_query($conn, "SELECT * FROM menus WHERE status='1' AND menu_type='s' AND parent_id='$resGetRoleMenus->menu_id' ORDER BY menu_order") or die(mysqli_error($conn));
                $subMenusExists = mysqli_num_rows($qryGetRoleSubMenus);
                if ($subMenusExists !== 0) {
                ?>
                  <div class="section-title">Sub Menus</div>
                  <?php
                  while ($resGetRoleSubMenus = mysqli_fetch_object($qryGetRoleSubMenus)) {
                  ?>
                    <div class="pretty p-icon p-smooth">
                      <input type="checkbox" class="submenu<?= $resGetRoleMenus->menu_id ?>" name="menu_id[]" id="menu<?= $resGetRoleSubMenus->menu_id ?>" value="<?= $resGetRoleSubMenus->menu_id ?>" onclick='unselect(<?= $resGetRoleMenus->menu_id ?>)'>
                      <div class="state p-success">
                        <i class="icon material-icons">done</i>
                        <label><?= $resGetRoleSubMenus->menu_name ?></label>
                      </div>
                    </div><br>
              <?php 
              }
                  }
                  } 
                } else{

                  $SessionRoleId = $SessionRoleId;

                  $allowedMenusQuery = mysqli_query($conn, "SELECT menu_id FROM role_menus WHERE role_id = '$SessionRoleId'") or die(mysqli_error($conn));
                  $allowedMenuIds = [];

                  while ($row = mysqli_fetch_assoc($allowedMenusQuery)) {
                      $allowedMenuIds[] = $row['menu_id'];
                  }
                  
                  $menuIdsStr = implode(',', array_map('intval', $allowedMenuIds));


                $qryGetRoleMenus = mysqli_query($conn, "SELECT * FROM menus WHERE status='1' and menu_type='p' AND menu_id IN ($menuIdsStr) ORDER BY menu_order") or die(mysqli_error($conn));
                while ($resGetRoleMenus = mysqli_fetch_object($qryGetRoleMenus)) {
              ?>
                <br>
                <div class="section-title">Menu</div>
                <div class="form-group meuns">
                  <div class="pretty p-icon p-smooth">
                  <input type="checkbox" name="menu_id[]" id="menu<?= $resGetRoleMenus->menu_id  ?>" value="<?= $resGetRoleMenus->menu_id ?> " onclick='selecteall(<?= $resGetRoleMenus->menu_id ?>)'/>
                    <div class="state p-success">
                      <i class="icon material-icons">done</i>
                      <label><b><?= $resGetRoleMenus->menu_name ?></b></label>
                    </div>
                  </div>
                </div>
                
                <?php
                $qryGetRoleSubMenus = mysqli_query($conn, "SELECT * FROM menus WHERE status='1' AND menu_type='s' AND menu_id IN ($menuIdsStr) AND parent_id='$resGetRoleMenus->menu_id' ORDER BY menu_order ") or die(mysqli_error($conn));
                $subMenusExists = mysqli_num_rows($qryGetRoleSubMenus);
                if ($subMenusExists !== 0) {
                ?>
                  <div class="section-title">Sub Menus</div>
                  <?php
                  while ($resGetRoleSubMenus = mysqli_fetch_object($qryGetRoleSubMenus)) {
                  ?>
                    <div class="pretty p-icon p-smooth">
                      <input type="checkbox" class="submenu<?= $resGetRoleMenus->menu_id ?>" name="menu_id[]" id="menu<?= $resGetRoleSubMenus->menu_id ?>" value="<?= $resGetRoleSubMenus->menu_id ?>" onclick='unselect(<?= $resGetRoleMenus->menu_id ?>)'>
                      <div class="state p-success">
                        <i class="icon material-icons">done</i>
                        <label><?= $resGetRoleSubMenus->menu_name ?></label>
                      </div>
                    </div><br>
              <?php }
                  }
                  } 
                }
              ?>






              <?php

                
                ?>
              <div id="message" class="message"></div>

            </div>
            <div class="card-footer">
              <button type="button" class="btn btn-primary" name="savemenus" id="savemenus">Submit</button>
            </div>

          </div>
        </div>
    </form>

    <div class="card">
                <div class="card-header"> 
                    <h4>Roles List</h4>
                </div>     
                <div class="card-header">
               </div>
                <div class="card-body" id="roles">
                    <div class="col-12 col-md-12 table-responsive">
                      
                    </div>

                <form method="POST" id="inputid" action="">
                    <div class="card-body">
                        <div class="row">
                           
                        </div>
                    </div>

                </form>
                </div>

            </div>
        </div>

        <form action="" method="POST" id="deleterolesFormid">
            <input type="hidden" name="deleterolesid" id="deleterolesid" value="" /> 
        </form> 

  </section>

</div>

<?php require_once("ajax/footer.php"); ?>

<script>

// function message() {
//   var msg = null;
//   msg = "<?php echo $message ?>";
//   msg1 = "<?php echo $message ?>";

//   if (msg) {
//     swal("Success", "<?php echo $message ?>");
//   } else if (msg1) {
//     swal("Success", "<?php echo $message1 ?>");
//   }
// }
// get roles start

  $("document").ready(function() {
        Getroles();
        // message();
    });

    var org_id = '<?=$SessionOrgId ?>';


    function Getroles() {
        $.ajax({
            url: 'ajax/accesscontrol/roles/getroles.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#roles").html(data);
                    var buttons_array =  [0, 1]; 
                    if(org_id == "0"){
                        buttons_array = [0, 1];
                        }
                    // document.getElementById("rolesformid").reset();
                    $("#tableroles1").dataTable({ 
                        retrieve: true,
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
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }

$("#savemenus").click(function() {
  // event.preventDefault();

  var role_id = $("#role_id").val();
  var menu_ids =[];
  var role_name=$("#role_name").val();
  var menu=$("#menu").val();
  if(role_name == "" || menu == "" ) {
    swal('', 'All fields Required','warning')
    // alert("Please Enter Doctor Name")
    return false; 
  }

  // alert(0);

    var menu_id_elements = document.getElementsByName("menu_id[]");
    var menu_ids = [];

    for (var i = 0; i < menu_id_elements.length; i++) {
      if (menu_id_elements[i].checked) {
        var menu_id = menu_id_elements[i].value;
        menu_ids.push(menu_id);
      }
    }

  // console.log(menu_ids);


  // if(role_id != "" && menu_id != "" && role_name != "") {
      $.ajax({
          url: 'ajax/accesscontrol/roles/insertupdate.php',
          type: 'POST',
          data: {
              'role_id': role_id,
              'menu_id': menu_ids,
              'role_name': role_name
          },
          success: function(data) {
            console.log(data);
              if (data == 1) {
                  swal('', 'Added Successfully', 'success').then(() => {
                      $("#role_id").val('');
                      // Getroles();
                      location.reload(); // Reloads the page
                  });

              } else if (data == 2) {
                  swal('', 'Updated Successfully', 'success').then(() => {
                      $("#role_id").val('');
                      // Getroles();
                      location.reload(); // Reloads the page
                  });

              } else if (data == 3) {
                  swal('', `"${role_name}" already exists`, 'warning');
              }
              $("#rolesformid")[0].reset();
          },

          error: function(err)  {
              console.log(err);
          }
      });
  // }
});



function editroles(role_id, role_name, menu_id) {
  window.scrollTo(0,0);
  console.log("role_id:", role_id);
  console.log("role_name:", role_name);
  console.log("menu_id:", menu_id);

  $("#role_id").val(role_id);
  $("#role_name").val(role_name);
  var menus_ids_array = JSON.parse(menu_id);

  console.log("menus_ids_array:", menus_ids_array);

  // Uncheck all checkboxes with name="menu_id[]"
  $('input[type="checkbox"][name="menu_id[]"]').prop('checked', false);

  // Check the checkboxes based on the menu_ids_array
  for (let i = 0; i < menus_ids_array.length; i++) {
    var menuID = menus_ids_array[i];
    console.log("menuID:", menuID);
    $("#menu" + menuID).prop('checked', true);
  }
}


// update roles end

// delete roles start

function deleteroles(role_id, role_name) {    
        swal({
            title: "Are you sure?",
            text: "Do you want to delete Role Record!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/accesscontrol/roles/rolesdelete.php',
                    type: 'POST',
                    data: {
                        'role_id': role_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            // swal(' Deleted Successfully', 'success');
                            swal( 'Role Deleted Successfully', 'success');
                            // swal("Success", "Deleted Successfully");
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
                    $('#deleterolesFormid').submit();
                });
            }
        });
    }

// delete roles end

$(document).ready(function() {
    if (<?php echo isset($_SESSION['display_message']) ? 'true' : 'false'; ?>) {
      $('#message').show();
      setTimeout(function() {
        $('#message').hide();
      }, 5000);
       <?php unset($_SESSION['']); ?>;
    }
  });

  $(function () {
        $("#role_name").keypress(function (e) {
            var keyCode = e.keyCode || e.which;
            $("#nameId").html("");
            var regex = /^[A-Za-z 0-9 ]+$/;
            var isValid = regex.test(String.fromCharCode(keyCode));
            if (!isValid) {
                $("#nameId").html("Only Alphabets Allowed.");
            }
            return isValid;
        });
    });
    $(function () {
    $("#role_name").keyup(function () {
        var role_name = $(this).val();
        if (!role_name.trim()) {
        $(this).val('');
        } 
    });
    });



function selecteall(parentMenuId) {

    var parentCheckbox = document.getElementById('menu' + parentMenuId);

    var submenuCheckboxes = document.querySelectorAll('.submenu' + parentMenuId);

    for (var i = 0; i < submenuCheckboxes.length; i++) {
        submenuCheckboxes[i].checked = parentCheckbox.checked;
    }
}

function unselect(parentMenuId) {
    var parentCheckbox = document.getElementById('menu' + parentMenuId);
    var submenuCheckboxes = document.querySelectorAll('.submenu' + parentMenuId);

    var anySubmenuChecked = false;
    for (var i = 0; i < submenuCheckboxes.length; i++) {
        if (submenuCheckboxes[i].checked) {
            anySubmenuChecked = true;
            break;
        }
    }

    if (!anySubmenuChecked) {
        parentCheckbox.checked = false;
    }
}

</script>







