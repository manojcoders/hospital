<?php
require_once("ajax/header.php");

?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Invoice</h4>
            </li>
            <li class="breadcrumb-item active">Add/Modify Invoice</li>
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
                    <h4>Create Invoice</h4>
                </div>
                
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="">
                    <input type="hidden" name="invoice_id" id="invoice_id" value="" >
                    <div class="card-body">
                        <div class="row">

                        <div class="card-header">
                           <h4>Referer Doctor</h4>
                        </div>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="doctor_name"> Doctor Name <span class="text-danger">*</span> </label>
                                <select class="form-control form-select" name="doctor_name" id="doctor_name" value="" required>
                                    <option value="">Select Option</option>
                                    <option value="Dr.Mohan">Mohan</option>
                                    <option value="Dr.Hemanth Kumar">Hemanth Kumar</option>
                                    <option value="Dr.Avinash">Avinash</option>
                                    <option value="Dr.Jagadeesh Kumar">Jagadeesh Kumar</option>
                                    <option value="Dr.Prem Kumar">Prem Kumar</option>
                                </select>
                            </div>
                            
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="mobile_number"> Mobile Number <span class="text-danger">*</span> </label>
                                <!-- <input class="form-control" name="MobileNumber" id="MobileNumber" required> -->
                                <input type ="text" class="form-control" name="mobile_number" id="mobile_number" pattern="[7-9]{1}[0-9]{9}" title="Please use a 10 digit telephone number with no dashes or dots" maxlength="10" value="" required>
                            </div>
                            
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="date"> Date </label><span class="text-danger">*</span>
                                <input type="date" class="form-control" name="invoice_date" id="invoice_date" value="" required>
                            </div>
                            
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="receipt_no"> Receipt No <span class="text-danger">*</span> </label>
                                <input type="Number" class="form-control" name="receipt_no" id="receipt_no" value="" required>
                            </div>
                            
                            <div class="card-header">
                                <h4>Patient Information</h4>
                            </div>

                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="MR_No"> MR No <span class="text-danger">*</span> </label>
                                <input class="form-control" name="MR_No" id="MR_No" value="" required>
                            </div>
                            
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="namePatient"> Patient Name <span class="text-danger">*</span> </label>
                                <input class="form-control" name="namePatient" id="namePatient" value="" required>
                            </div>
                            
                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="age"> Age <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="age" id="age" value="" required>
                            </div>
                            
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="p_number"> Mobile Number <span class="text-danger">*</span> </label>
                                <input type ="text" class="form-control" name="p_number" id="p_number" pattern="[7-9]{1}[0-9]{9}" title="Please use a 10 digit telephone number with no dashes or dots" maxlength="10" value="" required>
                            </div>


                            <div class="form-group col-lg-2 col-sm-12">
                                <label for="Gender"> Gender <span class="text-danger">*</span> </label>
                                <input class="form-control" name="gender" id="gender" value="" required>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="test_name"> Test Name <span class="text-danger">*</span> </label>
                                <input class="form-control" name="test_name" id="test_name" value="" required>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="charge"> Charge <span class="text-danger">*</span> </label>
                                <input class="form-control" name="charge" id="charge" value="" required>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="sub_total"> Sub Total <span class="text-danger">*</span> </label>
                                <input class="form-control" name="sub_total" id="sub_total" value="" required>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="paid"> Paid <span class="text-danger">*</span> </label>
                                <input class="form-control" name="paid" id="paid" value="" required>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="due"> Due <span class="text-danger">*</span> </label>
                                <input class="form-control" name="due" id="due" value="" required>
                            </div>

                            <div class="form-group col-lg-4 col-sm-12">
                                <label for="final_total"> Final Total <span class="text-danger">*</span> </label>
                                <input class="form-control" name="final_total" id="final_total" value="" required>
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
                    <h4>Invoice List</h4>
                </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tableExport1" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                    <th> S.No </th>
                                    <th> Doctor NAME </th>
                                    <th> Mobile Number </th>
                                    <th> Date </th>
                                    <th> Receipt No </th>
                                    <th> MR No </th>
                                    <th> Patient Name </th>
                                    <th> Age </th>
                                    <th> Mobile Number </th>
                                    <th> Gender </th>
                                    <th> Test Name </th>
                                    <th> Charge </th>
                                    <th> sub_total </th>
                                    <th> paid </th>
                                    <th> due </th>
                                    <th> final_total </th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody id="showMenusData">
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


// number key press
const $input = document.querySelector("#mobile_number","p_number");
const PHONENUMBER_ALLOWED_CHARS_REGEXP = /[0-9\/10]+/;
$input.addEventListener("keypress", e => {
  console.log(e);
  if (!PHONENUMBER_ALLOWED_CHARS_REGEXP.test(e.key)) {
    e.preventDefault();
  }
});


    $("document").ready(function() {
        GetInvoice();
    });

    function GetInvoice() {
        $.ajax({
            url: 'ajax/invoice/GetInvoice.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#showMenusData").html(data);
                    document.getElementById("FormId").reset();
                    
                    $("#tableExport1").dataTable().destroy();
                    $("#tableExport1").dataTable({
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
        var invoice_id = $("#invoice_id").val();
        var doctor_name = $("#doctor_name").val();
        var mobile_number = $("#mobile_number").val();
        var invoice_date = $("#invoice_date").val();
        var receipt_no = $("#receipt_no").val();
        var MR_No = $("#MR_No").val();
        var namePatient = $("#namePatient").val();
        var age = $("#age").val();
        var p_number = $("#p_number").val();
        var gender = $("#gender").val();
        var test_name = $("#test_name").val();
        var charge = $("#charge").val();
        var sub_total = $("#sub_total").val();
        var paid = $("#paid").val();
        var due = $("#due").val();
        var final_total = $("#final_total").val();

        if(doctor_name != "" && mobile_number != "" && invoice_date != "" ) {
            event.preventDefault();
            $.ajax({
                url: 'ajax/invoice/ModifyInvoice.php',
                type: 'POST',
                data: {
                    'invoice_id': invoice_id,
                    'doctor_name': doctor_name,
                    'mobile_number': mobile_number,
                    'invoice_date': invoice_date,
                    'receipt_no': receipt_no,
                    'MR_No': MR_No,
                    'namePatient': namePatient,
                    'age': age,
                    'p_number': p_number,
                    'gender': gender,
                    'test_name': test_name,
                    'charge': charge,
                    'sub_total': sub_total,
                    'paid': paid,
                    'due': due,
                    'final_total': final_total
                },
                success: function(data) {
                    // alert(data);
                    if(data == 1) {
                        swal('', 'Invoice Added Successfully', 'success');
                        GetInvoice();
                    } else if(data == 2) {
                        swal('', 'Invoice Updated Successfully', 'success');
                        GetInvoice();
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

    function editInvoice(invoice_id, doctor_name, mobile_number, invoice_date, receipt_no, MR_No, namePatient, age, p_number, gender, test_name, charge, sub_total, paid, due, final_total) {
        $("#invoice_id").val(invoice_id);
        $("#doctor_name").val(doctor_name);
        $("#mobile_number").val(mobile_number);
        $("#invoice_date").val(invoice_date);
        $("#receipt_no").val(receipt_no);
        $("#MR_No").val(MR_No);
        $("#namePatient").val(namePatient);
        $("#age").val(age);
        $("#p_number").val(p_number);
        $("#gender").val(gender);
        $("#test_name").val(test_name);
        $("#charge").val(charge);
        $("#sub_total").val(sub_total);
        $("#paid").val(paid);
        $("#due").val(due);
        $("#final_total").val(final_total);
    }

    function deleteInvoice(invoice_id, doctor_name) {
        swal({
            title: "Are you sure?",
            text: "Do you wish to delete " + doctor_name + " Record!",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/invoice/DeleteInvoice.php',
                    type: 'POST',
                    data: {
                        'invoice_id': invoice_id
                    },
                    success: function(data) {
                        if(data == 1) {
                            swal('', doctor_name + ' Record Deleted Successfully', 'success');
                            GetInvoice();
                        } else {
                            swal('','Error occured. Please try again', 'error')
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                
                $('#deleteID').val(invoice_id);
                swal('', doctor_name + 'Record Deleted Successfully', 'success').then((result) => {
                    $('#deleteFormId').submit();
                });
            }
        });
    }
</script>