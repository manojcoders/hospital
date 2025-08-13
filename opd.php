<?php
require_once("ajax/header.php");

?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Entries</h4>
            </li>
            <li class="breadcrumb-item active">Outpatient Department</li>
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
                    <h4>Entries</h4>
                </div>
                
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="">
                    <input type="hidden" name="menu_id" id="menu_id" value="" >
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="PatientName"> Patient Name<span class="text-danger">*</span> </label>
                                <input class="form-control" name="PatientName" id="PatientName"  pattern="[A-Za-z0-9]+"   required>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="opd_no"> OPD No <span class="text-danger">*</span> </label>
                                <input class="form-control" type="number" name="opd_no" id="opd_no"  step="1"  min="1" max="10000"   required> 
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="age"> Age <span class="text-danger">*</span> </label>
                                <input class="form-control" name="age" id="age"  pattern="[A-Za-z0-9]+"   required>  
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="mobile"> Mobile <span class="text-danger">*</span></label>
                                <input class="form-control" name="mobile" id="mobile" pattern="[7-9]{1}[0-9]{9}" 
                          title="Please use a 10 digit telephone number with no dashes or dots"maxlength="10"  required>  

                            </div>
                            
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="email"> Email <span class="text-danger">*</span> </label>
                                <input class="form-control" type="email" name="email" id="email"  required>
                            </div>
                            
                             <div class="form-group col-lg-3 col-sm-12">
                                <label for="amount"> Amount <span class="text-danger">&#8377;</span> </label>
                                <input type="number" class="form-control" name="amount" id="amount" value="" step="0.01"  min="0.1" max="10000" required>                              
                            </div>
                            
                            <!-- <div class="form-group col-lg-4 col-sm-12">
                                <label for="web_icon">  Type </label>
                                <input type="textarea" class="form-control" name="BranchName" id="BranchName" value="" pattern="[A-Za-z]+" required>
                            </div> -->

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="">  Date <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" name="date_time" id="date_time" value="">                               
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
                    <h4>Outpatient Department List</h4>
                    <!-- <button onclick="exportTableToCSV('members.csv')">CSV</button> -->
                    <!-- <button type="button" value="Print Table" onclick="myApp.printTable()"/>Print</button> -->
                </div>

               <div class="card-header">
               <div class="form-group col-lg-5 col-sm-12">
               <button type="button" class="btn btn-secondary btn-lg" onclick="exportTableToCSV('members.csv')">CSV</button> 
               <button type="button" class="btn btn-primary btn-lg" value="Print Table" onclick="myApp.printTable()">Print</button>
                </div>

               </div>
                  

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tableExportP" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                <th> S.No </th>
                                    <th>Patient Name </th>
                                    <th> OPD No </th>
                                    <th>  age  </th>
                                    <th>  mobile </th>
                                    <th> email </th>
                                    <th>amount</th>
                                    <th>  Date </th>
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
        getopd();
    });

    function getopd() {
        $.ajax({
            url: 'ajax/Wopd/getopd.php',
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
        var PatientName = $("#PatientName").val();
        var opd_no = $("#opd_no").val();
        var age = $("#age").val();
        var mobile = $("#mobile").val();
        var email = $("#email").val();
        var amount = $("#amount").val();
        var date_time = $("#date_time").val();

        // var BranchName = $("#BranchName").val();

        if(PatientName != "" && opd_no != "" && age != "") {
            event.preventDefault();
            $.ajax({
                url: 'ajax/Wopd/addopd.php',
                type: 'POST',
                data: {
                    'menu_id': menu_id,
                    'PatientName': PatientName,
                    'opd_no': opd_no,
                    'age': age,
                    'mobile': mobile,
                    'email': email,
                    'amount':amount,
                    'date_time':date_time,

                    // 'email': email,
                    // 'BranchName': BranchName
                },
                success: function(data) {
                    if(data == 1) {
                        swal('', 'O.P.D Added Successfully', 'success');
                        getopd();
                    } else if(data == 2) {
                        swal('', 'O.P.D Updated Successfully', 'success');
                        getopd();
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

    function editP(menu_id,PatientName,opd_no,age,mobile,email,amount,date_time) {
        $("#menu_id").val(menu_id);
        $("#PatientName").val(PatientName);
        $("#opd_no").val(opd_no);
        $("#age").val(age);
        $("#mobile").val(mobile);
        $("#email").val(email);
        $("#amount").val(amount);
        $("#date_time").val(date_time);

        // $("#BranchName").val(BranchName);
    }

    function deleteP(menu_id,PatientName) {
        swal({
            title: "Are you sure?",
            text: "Do you really want to Delete O.P.D  Record?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/Wopd/delete.php',
                    type: 'POST',
                    data: {
                        'menu_id': menu_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal('',  ' Deleted Successfully', 'success');
                            getopd();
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

<!-- CSV open  -->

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

<script>
    // number key press
const $input = document.querySelector("#mobile");
const PHONENUMBER_ALLOWED_CHARS_REGEXP = /[0-9\/]+/;
$input.addEventListener("keypress", e => {
  console.log(e);
  if (!PHONENUMBER_ALLOWED_CHARS_REGEXP.test(e.key)) {
    e.preventDefault();
}
});

</script>