<?php
require_once("ajax/header.php");

?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Laboratory</h4>
            </li>
            <li class="breadcrumb-item active">Add Test</li>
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
                    <h4>Add Test</h4>
                </div>
                
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="">
                    <input type="hidden" name="menu_id" id="menu_id" value="" >
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="Test_Number"> Test Number<span class="text-danger">*</span> </label>
                                <input class="form-control" name="Test_Number" id="Test_Number"  pattern="[A-Za-z0-9]+"   required>
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="Test_Category"> Test Category <span class="text-danger">*</span> </label>
                                <select class="form-control form-select" name="Test_Category" id="Test_Category" required>
                                    <option value=""> select option </option>
                                    <option value="Urine Test"> Urine Test </option>
                                    <option value="Eye Test "> Eye Test </option>
                                    <option value=" Blood Test"> Blood Test </option>                                   
                                </select>  
                            </div>

                            <div class="form-group col-lg-5 col-sm-12">
                                <label for="Test_Description"> Test Description<span class="text-danger"></span> </label>
                                <input class="form-control" name="Test_Description" id="Test_Description"  pattern="[A-Za-z0-9]+"   required>  
                            </div>

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="government_id"> Report Result <span class="text-danger">*</span></label>
                                <select class="form-control form-select" name="Report_heading" id="Report_heading" required>
                                    <option value=""> select option </option>
                                    <option value="Urine Test"> positive </option>
                                    <option value="Eye Test "> Negative </option>
                                </select> 
                            </div>
                            
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="rupee-txt"> charges <span class="text-danger">&#8377;</span> </label>
                                <input class="form-control" type="number" name="charges" id="charges" step="0.01"  min="0.1" max="10000"   required>
                            </div>
                            
                             <div class="form-group col-lg-3 col-sm-12">
                                <label for="web_class_name">Report Delivery <span class="text-danger">*</span> </label>
                                <input type="datetime-local" class="form-control" name="Report_delivery" id="Report_delivery" value="" required>                              
                            </div>
                            
                            <!-- <div class="form-group col-lg-4 col-sm-12">
                                <label for="web_icon">  Type </label>
                                <input type="textarea" class="form-control" name="BranchName" id="BranchName" value="" pattern="[A-Za-z]+" required>
                            </div> -->

                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="testStatus">  Status <span class="text-danger">*</span></label>
                                <select class="form-control form-select" name="testStatus" id="testStatus" required>
                                    <option value=""> select option </option>
                                    <option value="Progress"> Progress </option>
                                    <option value="in Progress  "> Completed </option>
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
                    <h4>Laboratory Test Detial List</h4>
                    <!-- <button onclick="exportTableToCSV('members.csv')">CSV</button> -->
                    <!-- <button type="button" value="Print Table" onclick="myApp.printTable()"/>Print</button> -->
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
                                    <th>Test Number </th>
                                    <th> Test Category </th>
                                    <th> Test Description </th>
                                    <th> Report Result</th>
                                    <th>  charges </th>
                                    <th>Report Delivery</th>
                                    <th> Status </th>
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
        gettest();
    });

    function gettest() {
        $.ajax({
            url: 'ajax/WLaboratory/Gettest.php',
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
        var Test_Number = $("#Test_Number").val();
        var Test_Category = $("#Test_Category").val();
        var Test_Description = $("#Test_Description").val();
        var Report_heading = $("#Report_heading").val();
        var charges = $("#charges").val();
        var Report_delivery = $("#Report_delivery").val();
        var testStatus = $("#testStatus").val();

        // var BranchName = $("#BranchName").val();

        if(Test_Number != "" && Test_Description != "" && Test_Category != "") {
            event.preventDefault();
            $.ajax({
                url: 'ajax/WLaboratory/addtest.php',
                type: 'POST',
                data: {
                    'menu_id': menu_id,
                    'Test_Number': Test_Number,
                    'Test_Category': Test_Category,
                    'Test_Description': Test_Description,
                    'Report_heading': Report_heading,
                    'charges': charges,
                    'Report_delivery':Report_delivery,
                    'testStatus':testStatus,

                    // 'email': email,
                    // 'BranchName': BranchName
                },
                success: function(data) {
                    if(data == 1) {
                        swal('', 'Laboratory Added Successfully', 'success');
                        gettest();
                    } else if(data == 2) {
                        swal('', 'Laboratory Updated Successfully', 'success');
                        gettest();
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

    function editP(menu_id,Test_Number,Test_Category,Test_Description,Report_heading,charges,Report_delivery,testStatus) {
        $("#menu_id").val(menu_id);
        $("#Test_Number").val(Test_Number);
        $("#Test_Category").val(Test_Category);
        $("#Test_Description").val(Test_Description);
        $("#Report_heading").val(Report_heading);
        $("#charges").val(charges);
        $("#Report_delivery").val(Report_delivery);
        $("#testStatus").val(testStatus);

        // $("#BranchName").val(BranchName);
    }

    function deleteP(menu_id, Test_Number) {
        swal({
            title: "Are you sure?",
            text: "Do you really want to Delete Laboratory  Record?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/WLaboratory/delete.php',
                    type: 'POST',
                    data: {
                        'menu_id': menu_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal('',  ' Deleted Successfully', 'success');
                            gettest();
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

    <!-- print close  -->

    <!-- <script>
        $(document).ready(function(){
            // $("#showMenusData").html(data);
               $('#tableExport1').DataTable({
                    processing: true,
                    dom: 'lBfrtip',
                   
                      buttons: [
                          'copy', 'csv', 'excel', 'pdf', 'print'
                    ],
                    "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "All"] ],

               });
});

        </script> -->