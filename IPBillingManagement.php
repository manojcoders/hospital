<?php
require_once("ajax/header.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Billing</h4>
            </li>
            <!-- <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
            </li> -->
            <li class="breadcrumb-item">Billing  management</li>
            <!-- <li class="breadcrumb-item">Add & Modify Appointment</li> -->
        </ul>

         <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Billing Mode</h4>
                </div>
                
                <form method="POST" id="regisformid" action="" enctype="multipart/form-data">
                    <input type="hidden" name="billing_id" id="billing_id" value="">
                    <div class="card-body">                       
                        <div class="row" id="packageFields">
                             <?php 

                            if($SessionUserId == "1" && $SessionRoleId=="1"){
                            ?>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                                <select class="form-control form-select" name="organizations" id="organizations">
                                    <option value="">Select Organization</option>
                                    <?php
                                    $GetOrganization=mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                    while($ResOrganization=mysqli_fetch_object($GetOrganization)){
                                    ?>
                                        <option value="<?= $ResOrganization->org_id?>"><?= $ResOrganization->organization_name?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <?php
                            } else {
                            ?>
                            <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?> "/>
                            <?php 
                            }
                            ?>
                            <div class="text-right mb-3" id="newPaymentBtnContainer" style="display: none;">
                                <button type="button" class="btn btn-success" onclick="NewPaymentModal()">
                                    <i class="fas fa-plus"></i> New Payment
                                </button>
                                </div>


                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="patientId"> Patient ID <span class="text-danger">*</span> </label>
                                <select type="text" class="form-control form-select patientId"  name="patientId" id="patientId"  placeholder="Select Patient Id" onchange="fetchPatientDetails()" >
                                    <option value="" >Select Patient Id</option>
                                </select>
                                <!-- <input type="text" class="form-control" name="patientId" id="patientId" value=""> -->
                            </div>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="applicationId"> Application ID <span class="text-danger">*</span> </label>
                                <!-- <select type="text" class="form-control form-select applicationId"  name="applicationId" id="applicationId"  placeholder="Select Application Id" >
                                    <option value="" >Select Application Id</option>
                                </select> -->
                                <input type="text" class="form-control" name="applicationId" id="applicationId" value="" readonly>
                            </div>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="bill_number"> Bill Number <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="bill_number" id="bill_number" value="" readonly>
                            </div>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="package_name" class="package_name">Package Name</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="bi bi-cash"></i></div>
                                    </div>
                                    <!-- <select class="form-control form-select package_name" name="package_name" id="package_name">
                                        <option value="">Select Package</option>
                                    </select> -->
                                <input type="text" class="form-control" name="package_name" id="package_name" value="" readonly>

                                </div>
                            </div>
                            <!-- <div class="form-group col-lg-3 col-sm-12">
                                <label for="bill_category" class="bill_category">Bill category</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="bi bi-cash"></i></div>
                                    </div>
                                   <select class="form-control form-select" name="bill_category" id="bill_category" required>
                                        <option value="" disabled selected>Select Category</option>
                                        <option value="new">new</option>
                                    </select>

                                </div>
                            </div> -->
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="total_amount"> Total Amount <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="total_amount" id="total_amount" value="" readonly/>
                            </div>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="additional_charges"> Additional Charges <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="additional_charges" id="additional_charges" value="" readonly/>
                            </div>
                             <div class="form-group col-lg-3 col-sm-12">
                                <label for="tax_amount"> Tax Amount <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="tax_amount" id="tax_amount" value="" />
                            </div>
                             <div class="form-group col-lg-3 col-sm-12">
                                <label for="discount_amount"> Discount Amount <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="discount_amount" id="discount_amount" value="" />
                            </div>
                              <div class="form-group col-lg-3 col-sm-12">
                                <label for="net_amount"> Net Amount <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="net_amount" id="net_amount" value="" readonly/>
                            </div>  
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="paid_amount"> Paid Amount <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="paid_amount" id="paid_amount" value="" readonly/>
                            </div>                          
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="pending_amount"> Pending Amount <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" name="pending_amount" id="pending_amount" value="" readonly />
                            </div>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for="amount_method" class="amount_method">Payment Method</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="bi bi-cash"></i></div>
                                    </div>
                                    <select class="form-control form-select" name="amount_method" id="amount_method">
                                        <option value="">Select Payment Method</option>
                                        <option value="cash">Cash</option>
                                        <option value="upi">UPI</option>
                                        <!-- <?php
                                        $getPayment_method = mysqli_query($conn, "SELECT payment_method_id, payment_method FROM payment_method WHERE status='1' ORDER BY payment_method_id ASC") or die(mysqli_error($conn));
                                        while ($resPayment = mysqli_fetch_object($getPayment_method)) {
                                            echo "<option value=\"$resPayment->payment_method\">$resPayment->payment_method</option>";
                                        }
                                        ?> -->
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-lg-9 col-sm-12">
                                <label for="Billing_note">Billing Note</label>
                                <textarea class="form-control" name="billing_note" id="billing_note" rows="6"></textarea>
                            </div>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label class="form-label">Billing Summary</label>
                                <div class="table-responsive">
                                    <table class="mb-0">
                                        <tbody>
                                            <tr><th>Total Bill</th><td>$0.00</td></tr>
                                            <tr><th>Tax Amount</th><td>$0.00</td></tr>
                                            <tr><th>Discount Amount</th><td>$0.00</td></tr>
                                            <tr><th>Net Amount</th><td>$0.00</td></tr>
                                            <tr><th>Paid Amount</th><td>$0.00</td></tr>
                                            <tr><th>Balance</th><td>$0.00</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                         <hr class="mt-lg-5"> 
                            <div class="form-group col-lg-12 col-sm-12" id="packageTableWrapper"></div>

                        <div class="card-footer text-center">
                            <button class="btn btn-primary" name="regisdata" id="regisdata" value="">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    
    <!-- New Payment Modal -->
    <div class="modal fade" id="newPaymentModal" tabindex="-1" role="dialog" aria-labelledby="newPaymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <form id="newPaymentForm">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title">Add New Payment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>

                <div class="modal-body row">
                    <div class="form-group col-md-6">
                        <label for="modal_bill_id">Bill ID</label>
                        <input type="text" class="form-control" id="modal_bill_id" name="bill_id" readonly>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="payment_date">Payment Date</label>
                        <input type="date" class="form-control" id="payment_date" name="payment_date" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="modal_paid_amount">Paid Amount</label>
                        <input type="number" class="form-control" id="modal_paid_amount" name="paid_amount" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="modal_payment_mode">Payment Mode</label>
                        <select class="form-control" id="modal_payment_mode" name="payment_mode" required>
                            <option value="">Select Payment Mode</option>
                            <option value="cash">Cash</option>
                            <option value="upi">UPI</option>
                            <option value="card">Card</option>
                            <option value="bank_transfer">Bank Transfer</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="paid_by">Paid By</label>
                        <input type="text" class="form-control" id="paid_by" name="paid_by">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="reference_number">Reference Number</label>
                        <input type="text" class="form-control" id="reference_number" name="reference_number">
                    </div>
                    <div class="form-group col-md-12">
                        <label for="remarks">Remarks</label>
                        <textarea class="form-control" id="remarks" name="remarks" rows="3"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit Payment</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
            </form>
        </div>
    </div>

     <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Patient List</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive" id="showBillingData">
                        <div id="tableExport_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4 no-footer"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<!-- Bootstrap JS for modal functionality -->
<!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> -->



<?php require_once("ajax/footer.php") ?>
<script>
$(document).ready(function() {
    const orgId = $('#organizations').val();
    if (orgId && orgId !== "0") {
        fetchPatientRegistrationDetails();
    }
    getPatientUniqueID();
    GetBillingData();
    updateBillingSummary();

    $('#total_amount, #additional_charges, #paid_amount, #tax_amount, #discount_amount').on('input', updateBillingSummary);
});

function getPatientUniqueID(){
    var organizations = $('#organizations').val();

    $.ajax({
        url: "ajax/inpatient/BillingManagement/GetBillUnicodeID.php",
        type: 'get',
        data: {org_id : organizations},
        dataType: 'json',
        success: function(data) {
              console.log("Raw bill number:", data);
           $("#bill_number").val(data.trim());
        },
        error: function(err) {
            console.log(err);
        }
    });
}

$('#newPaymentForm').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
        url: 'ajax/inpatient/BillingManagement/insertPayment.php',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function (response) {
            if (response.status === 'success') {
                Swal.fire('Success', response.message, 'success');
                $('#newPaymentModal').modal('hide');
                $('#newPaymentForm')[0].reset();
                GetBillingData();
                 getPatientUniqueID();
                 $('#tax_amount, #discount_amount').val('').prop('readonly', false);

            } else {
                Swal.fire('Error', response.message, 'error');
                $('#newPaymentModal').modal('hide');
            }
        },
        error: function (xhr, status, error) {
            Swal.fire('Error', 'Something went wrong!', 'error');
            console.error(xhr.responseText);
        }
    });
});

function NewPaymentModal() {
    const Bill_id = $('#bill_number').val();
    $('#newPaymentModal').modal('show');
    $('#modal_bill_id').val(Bill_id);
}

function fetchPatientDetails() {
    var orgId = $("#organizations").val();
    var patientID = $("#patientId").val();
     getPatientUniqueID();
    $('#newPaymentBtnContainer').hide();
    $('#tax_amount, #discount_amount').val('').prop('readonly', false);
    $('#net_amount,#paid_amount, #pending_amount, #total_amount, #additional_charges').val('');
    // $('#regisformid')[0].reset();

    $.ajax({
        url: "ajax/inpatient/BillingManagement/fetch_patient_details.php",
        method: "GET",
        dataType: "json",
        data: { org_id: orgId, patient_id: patientID },
        success: function (data) {
            console.log(data);
            if (data.length > 0) {
                const item = data[0];

                $('#applicationId').val(item.appointment_id || '');
                
              if(item.bill_number != null) {
                    $('#bill_number').val(item.bill_number);
                    $('#newPaymentBtnContainer').show();
                }else{
                     getPatientUniqueID();
                }
                $('#package_name').val(item.package_name || '');
                $('#total_amount').val(item.final_price || '');
                $('#additional_charges').val(item.additional_charges || 0);
                $('#paid_amount').val(item.paid_amount || 0);
                if (item.tax_amount != null) {
                    $('#tax_amount').val(item.tax_amount).prop('readonly', true);
                }
                if (item.discount_amount != null) {
                    $('#discount_amount').val(item.discount_amount).prop('readonly', true);
                }
                updateBillingSummary();

               

            } else {
                console.warn("No matching patient data found.");
                $('#applicationId, #package_name, #final_price').val('');
            }
        },
        error: function (error) {
            console.error("Error fetching patient details:", error);
        }
    });
}

$('#regisformid').on('submit', function(e) {
    e.preventDefault();
    let datalist = $(this).serialize();
    $.ajax({
        url: "ajax/inpatient/BillingManagement/InsertBilling.php",
        type: "POST",
        data: datalist,
        dataType: "json",
        success: function(response) {
            if (response.status == 'success') {
                Swal.fire('Success!', response.message, 'success');
                $('#regisformid')[0].reset();
                GetBillingData();
            } else {
                Swal.fire('Error!', response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            Swal.fire('Error!', 'Something went wrong!', 'error');
            console.error(xhr.responseText);
        }
    });
});

function GetBillingData() {
    $.ajax({
        url: 'ajax/inpatient/BillingManagement/getBillingData.php',
        type: 'GET',
        success: function(data) {
            var org_id = '<?=$SessionOrgId ?>';
            if (data) {
                $("#showBillingData").html(data);

                var buttons_array = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16];
                if (org_id == "0") {
                    buttons_array.push(17);
                }

                $("#tableExport1").dataTable({
                    retrieve: true,
                    dom: 'lBrftip',
                    buttons: [
                        { extend: 'copy', exportOptions: { columns: buttons_array } },
                        { extend: 'excel', exportOptions: { columns: buttons_array } },
                        { extend: 'csv', exportOptions: { columns: buttons_array } },
                        { extend: 'pdf', exportOptions: { columns: buttons_array } },
                        { extend: 'print', exportOptions: { columns: buttons_array } },
                    ],
                });
            }
        },
        error: function(err) {
            console.error(err);
        }
    });
}

function updateBillingSummary() {
    let totalAmount = parseFloat($('#total_amount').val()) || 0;
    let additionalCharges = parseFloat($('#additional_charges').val()) || 0;
    let paidAmount = parseFloat($('#paid_amount').val()) || 0;
    let taxPercent = parseFloat($('#tax_amount').val()) || 0;       // Percentage value
    let discountPercent = parseFloat($('#discount_amount').val()) || 0; // Percentage value

    let baseAmount = totalAmount + additionalCharges;

    // Calculate tax and discount amounts based on percentages of baseAmount
    let taxAmount = (baseAmount * taxPercent) / 100;
    let discountAmount = (baseAmount * discountPercent) / 100;

    // Calculate net amount
    let netAmount = baseAmount + taxAmount - discountAmount;

    // Calculate balance (pending amount)
    let balance = netAmount - paidAmount;

    // Update fields and summary table
    $('#net_amount').val(netAmount.toFixed(2));
    $('#pending_amount').val(balance.toFixed(2)); // Optional, if you want to update pending amount too

    // Update Billing Summary table
    let rows = $('label:contains("Billing Summary")').closest('.form-group').find('table tbody tr');
    rows.eq(0).find('td').text(`$${baseAmount.toFixed(2)}`); //  Amount (calculated)
    rows.eq(1).find('td').text(`$${taxAmount.toFixed(2)}`);            // Tax Amount (calculated)
    rows.eq(2).find('td').text(`$${discountAmount.toFixed(2)}`);       // Discount Amount (calculated)
    rows.eq(3).find('td').text(`$${netAmount.toFixed(2)}`); // Net Amount 
    rows.eq(4).find('td').text(`$${paidAmount.toFixed(2)}`);           // Paid Amount
    rows.eq(5).find('td').text(`$${balance.toFixed(2)}`);         // Balance Amount (calculated)   
}

function editBilling(billing_id, patient_id, application_id, bill_category, total_amount, discount_amount, paid_amount, additional_charges, pending_amount, tax_amount, net_amount, payment_mode, billing_note, bill_number) {
    $("#billing_id").val(billing_id);
    $("#patientId").val(patient_id);
    $("#applicationId").val(application_id);
    $("#bill_category").val(bill_category);
    $("#total_amount").val(total_amount);
    $("#discount_amount").val(discount_amount);
    $("#paid_amount").val(paid_amount);
    $("#additional_charges").val(additional_charges);
    $("#pending_amount").val(pending_amount);
    $("#tax_amount").val(tax_amount);
    $("#net_amount").val(net_amount);
    $("#amount_method").val(payment_mode);
    $("#billing_note").val(billing_note);
    $("#bill_number").val(bill_number);

    $("#billing_submit").text("Update");
}

function fetchPatientRegistrationDetails() {
    var orgId = $("#organizations").val();

    if (orgId) {
        $.ajax({
            url: "ajax/inpatient/BillingManagement/fetch_registration_details.php",
            method: "GET",
            dataType: "json",
            data: { org_id: orgId },
            success: function (data) {
                $('#patientId').empty().append('<option value="">Select Patient ID</option>');
                $('#applicationId').empty().append('<option value="">Select Application ID</option>');
                $('#package_name').empty().append('<option value="">Select Package Name</option>');

                data.forEach(item => {
                    const patientId = item.patient_id || '';
                    const applicationId = item.application_id || '';
                    const packageName = item.package_name || '';

                    if (patientId) {
                        $('#patientId').append(`<option value="${patientId}">${patientId}</option>`);
                    }

                    if (applicationId) {
                        $('#applicationId').append(`<option value="${applicationId}">${applicationId}</option>`);
                    }

                    if (packageName) {
                        $('#package_name').append(`<option value="${packageName}">${packageName}</option>`);
                    }
                });
            },
            error: function (error) {
                console.error("Error fetching registration details:", error);
            }
        });
    }
}
</script>
