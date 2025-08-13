<?php
require_once("ajax/header.php");

?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="pAge-title m-b-0">Custom Report</h4>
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
                    <h4></h4>
                </div>
                
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="">
                    <input type="hidden" name="menu_id" id="menu_id" value="" >
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="Patient_id"> Patient ID <span class="text-danger">*</span> </label>
                                <input class="form-control" name="Patient_id" id="Patient_id"  pattern="[A-Za-z0-9]+"   required>
                            </div>
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="Gender">  Gender <span class="text-danger">*</span> </label>
                                <select class="form-control form-select" name="Gender" id="Gender" required>
                                    <option value=""> select option </option>
                                    <option value="Male"> Male </option>
                                    <option value="Female"> Female </option>
                                    <option value="Others"> Others </option>

                                </select>   
                            </div>
                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="Age"> Age <span class="text-danger">*</span> </label>
                                <input class="form-control" name="Age" id="Age"  pattern="[A-Za-z0-9]+"   required> 
                            </div>
                            <!-- <div class="form-group col-lg-2 col-sm-12">
                                <label for="government_id"> Government ID <span class="text-danger">*</span></label>
                                <select class="form-control form-select" name="government_id" id="government_id" required>
                                    <option value="">select option</option>
                                    <option value="215182589621"> 215182589621 </option>
                                    <option value="215182589621"> 215182589621 </option>
                                    <option value="512543892312"> 512543892312 </option>
                                    <option value="904323456324"> 904323456324</option>
                                    <option value="554323456789"> 554323456789 </option>
                                    <option value="773423456745"> 773423456745 </option>
                                    <option value="543234567896"> 543234567896 </option>

                                </select>
                            </div> -->
                            
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="Email"> Email <span class="text-danger">*</span> </label>
                                <input type="email" class="form-control" name="Email" id="Email" value=""  required>
                            </div>
                            
                             <div class="form-group col-lg-4 col-sm-12">
                                <label for="Mobile">Mobile <span class="text-danger">*</span> </label>
                                <input type="Mobile" class="form-control" name="Mobile" id="Mobile" value="" pattern="[7-9]{1}[0-9]{9}" 
                          title="Please use a 10 digit telephone number with no dashes or dots"maxlength="10" required>                               
                            </div>
                            
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="VisitDate"> Visit Date </label>
                                <input type="datetime-local" class="form-control" name="VisitDate" id="VisitDate" value=""  required>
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
                    <h4>Custom Report List</h4>
                </div>

                
                <div class="card-header">
               <div class="form-group col-lg-5 col-sm-12">
               <button type="button" class="btn btn-secondary btn-lg" onclick="exportTableToCSV('members.csv')">CSV</button> 
               <button type="button" class="btn btn-primary btn-lg" value="Print Table" onclick="myApp.printTable()"/>Print</button>
                </div>

               </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tableExportP" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                <th> S.No </th>
                                    <th> Patient ID  </th>
                                    <th> Gender</th>
                                    <th> Age </th>
                                    <!-- <th> Government ID</th> -->
                                    <th> Email </th>
                                    <th> Mobile </th>
                                    <th>  Visit Date </th>
                                    <!-- <th>  Note </th> -->
                                    <th> Action </th>
                                    <!-- <th> weight </th> -->
                                    <!-- <th> Created By </th> -->
                                    <!-- <th> Action </th> -->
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
        getcustom();
    });

    function getcustom() {
        $.ajax({
            url: 'ajax/Wcustom/getcustom.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#showPData").html(data);
                    document.getElementById("FormId").reset();
                    
                    $("#tableExportP").dataTable().destroy();
                    $("#tableExportP").dataTable({
                        dom: 'Bfrtip',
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

    $("#FormId").submit(function() {
        var menu_id = $("#menu_id").val();
        var Patient_id = $("#Patient_id").val();
        var Gender = $("#Gender").val();
        var Age = $("#Age").val();
        // var government_id = $("#government_id").val();
        var Email = $("#Email").val();
        var Mobile = $("#Mobile").val();
        var VisitDate = $("#VisitDate").val();

        if(Patient_id != "" && Gender != "" && Age != "") {
            event.preventDefault();
            $.ajax({
                url: 'ajax/Wcustom/addcustom.php',
                type: 'POST',
                data: {
                    'menu_id': menu_id,
                    'Patient_id': Patient_id,
                    'Gender': Gender,

                    'Age': Age,
                    // 'government_id': government_id,
                    'Email': Email,
                    'Mobile': Mobile,
                    'VisitDate': VisitDate,
                },
                success: function(data) {
                    if(data == 1) {
                        swal('', 'Physician Added Successfully', 'success');
                        getcustom();
                    } else if(data == 2) {
                        swal('', 'Physician Updated Successfully', 'success');
                        getcustom();
                    } else {
                        swal('','Error occured. Please try again', 'error')
                    }
                },
                error: function(err)  {
                    console.log(err);
                }
            });
        }

    })

    function editP(menu_id,Patient_id,Gender,Age,Email,Mobile,VisitDate) {
        $("#menu_id").val(menu_id);
        $("#Patient_id").val(Patient_id);
        $("#Gender").val(Gender);
        $("#Age").val(Age);
        // $("#government_id").val(government_id);
        $("#Email").val(Email);
        $("#Mobile").val(Mobile);
        $("#VisitDate").val(VisitDate);
    }

    function deleteP(menu_id,Patient_id) {
        swal({
            title: "Are you sure?",
            text: "Do you really want to Delete Physician  Record?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/Wcustom/delete.php',
                    type: 'POST',
                    data: {
                        'menu_id': menu_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal('',  ' Deleted Successfully', 'success');
                            getcustom();
                        } else {
                            swal('','Error occured. Please try again', 'error')
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                
                $('#deleteID').val(menu_id);
                swal('',' Deleted Successfully', 'success').then((result) => {
                    $('#deleteFormId').submit();
                });
            }
        });
    }
// </script>

<script>
    // number key press
const $input = document.querySelector("#Mobile");
const PHONENUMBER_ALLOWED_CHARS_REGEXP = /[0-9\/]+/;
$input.addEventListener("keypress", e => {
  console.log(e);
  if (!PHONENUMBER_ALLOWED_CHARS_REGEXP.test(e.key)) {
    e.preventDefault();
}
});

</script>




<script>
function downloadCSV(csv, filename) {
    var csvFile;
    var downloadLink;

    // CSV file
    csvFile = new Blob([csv], {type: "text/csv"});

    // Download link
    downloadLink = document.createElement("a");

    // File name
    downloadLink.download = filename;

    // Create a link to the file
    downloadLink.href = window.URL.createObjectURL(csvFile);

    // Hide download link
    downloadLink.style.display = "none";

    // Add the link to DOM
    document.body.appendChild(downloadLink);

    // Click download link
    downloadLink.click();
}

function exportTableToCSV(filename) {
    var csv = [];
    var rows = document.querySelectorAll("table tr");
    
    for (var i = 0; i < rows.length; i++) {
        var row = [], cols = rows[i].querySelectorAll("td, th");
        
        for (var j = 0; j < cols.length; j++) 
            row.push(cols[j].innerText);
        
        csv.push(row.join(","));        
    }

    // Download CSV file
    downloadCSV(csv.join("\n"), filename);
}
 </script>

 <!-- CSV end  -->


<!-- print end  -->
<script>
       let myApp = new function () {
        this.printTable = function () {
            let tab = document.getElementById('tableExportP');
            let win = window.open('', '', 'height=800,width=800');
            win.document.write(tab.outerHTML);
            win.document.close();
            win.print();
        }
    }
    </script>