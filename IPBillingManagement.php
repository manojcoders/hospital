<?php
require_once("ajax/header.php");

$SessionUserId = $_SESSION['security_id'];
$SessionRoleId = $_SESSION['role_id'];
$SessionOrgId = $_SESSION['org_id'];

?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


<style>
.toggle-switch {
  position: relative;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
}

.toggle-switch input {
  display: none;
}

.toggle-slider {
  width: 40px;
  height: 20px;
  background-color: #ccc;
  border-radius: 20px;
  position: relative;
  transition: 0.4s;
}

.toggle-slider:before {
  content: "";
  position: absolute;
  height: 16px;
  width: 16px;
  left: 2px;
  bottom: 2px;
  background-color: white;
  transition: 0.4s;
  border-radius: 50%;
}

input:checked + .toggle-slider {
  background-color:rgb(45, 212, 87) ;
}

input:checked + .toggle-slider:before {
  transform: translateX(20px);
}

.toggle-text {
  font-weight: bold;
  color: white;
  min-width: 30px;
}

.cursor-pointer {
    cursor: pointer;
}

/* Enhanced tooltip styles */
.net-amount-tooltip {
    position: relative;
    display: inline-block;
    cursor: pointer;
}

.net-amount-tooltip .tooltip-content {
    visibility: hidden;
    opacity: 0;
    width: 320px;
    background-color: #333;
    color: white;
    text-align: left;
    border-radius: 8px;
    padding: 15px;
    position: absolute;
    z-index: 1000;
    bottom: 125%;
    left: 50%;
    margin-left: -260px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    transition: opacity 0.3s ease, visibility 0.3s ease;
    font-size: 13px;
    line-height: 1.4;
}

.net-amount-tooltip .tooltip-content::after {
    content: "";
    position: absolute;
    top: 100%;
    left: 50%;
    margin-left: -8px;
    border-width: 8px;
    border-style: solid;
    border-color: #333 transparent transparent transparent;
}

.net-amount-tooltip:hover .tooltip-content {
    visibility: visible;
    opacity: 1;
}

.tooltip-table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
}

.tooltip-table th,
.tooltip-table td {
    padding: 6px 8px;
    text-align: left;
    border-bottom: 1px solid #555;
    font-size: 12px;
}

.tooltip-table th {
    font-weight: 600;
    color: #fff;
    background-color: rgba(255,255,255,0.1);
}

.tooltip-table td {
    color: #e0e0e0;
}

.tooltip-table tr:last-child th,
.tooltip-table tr:last-child td {
    border-bottom: none;
}

.info-icon-hover:hover {
    color: #2563eb !important;
    background-color: #f0f7ff;
    border-radius: 4px;
    transition: all 0.2s ease;
}

/* Responsive tooltip */
@media (max-width: 768px) {
    .net-amount-tooltip .tooltip-content {
        width: 280px;
        margin-left: -140px;
        font-size: 12px;
    }
}

</style>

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
            <input type="hidden" name="total_additional_charges" id="hidden_total_additional_charges">
                
               <form method="POST" id="regisformid" action="" enctype="multipart/form-data">
                <input type="hidden" name="billing_id" id="billing_id" value="">
                <div class="card-body">
                    <div class="row" id="packageFields">
                        <?php 
                        if ($SessionUserId == "1" && $SessionRoleId == "1") {
                        ?>
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="Organization" class="Organization"> Organization <span class="text-danger">*</span></label>
                            <select class="form-control form-select" name="organizations" id="organizations" onchange="fetchPatientRegistrationDetails()">
                                <option value="">Select Organization</option>
                                <?php
                                $GetOrganization = mysqli_query($conn, "SELECT org_id, organization_name FROM organization WHERE status='1' ORDER BY org_id ASC") or die(mysqli_error($conn));
                                while ($ResOrganization = mysqli_fetch_object($GetOrganization)) {
                                ?>
                                <option value="<?= $ResOrganization->org_id ?>"><?= $ResOrganization->organization_name ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <?php } else { ?>
                        <input type="hidden" name="organizations" id="organizations" value="<?= $SessionOrgId ?>"/>
                        <?php } ?>

                        <div class="text-right mb-3" id="newPaymentBtnContainer" style="display: none;">
                            <button type="button" class="btn btn-success" onclick="NewPaymentModal()">
                                <i class="fas fa-plus"></i> New Payment
                            </button>
                        </div>

                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="patientId"> Patient ID <span class="text-danger">*</span> </label>
                            <select class="form-control form-select select2 patientId" name="patientId" id="patientId" placeholder="Select Patient Id" onchange="fetchPatientDetails()">
                                <option value="">Select Patient Id</option>
                            </select>
                        </div>
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="applicationId"> Application ID <span class="text-danger">*</span> </label>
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
                                <input type="text" class="form-control" name="package_name" id="package_name" value="" readonly>
                            </div>
                        </div>
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="total_amount"> Total Amount <span class="text-danger">*</span> </label>
                            <input type="text" class="form-control" name="total_amount" id="total_amount" value="" readonly/>
                        </div>
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="tax_amount"> Tax Amount <span class="text-danger">*</span> </label>
                            <input type="text" class="form-control" name="tax_amount" id="tax_amount" value=""/>
                        </div>
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="discount_amount"> Discount Amount <span class="text-danger">*</span> </label>
                            <input type="text" class="form-control" name="discount_amount" id="discount_amount" value=""/>
                        </div>
                     <div class="form-group col-lg-3 col-sm-12">
                        <label for="net_amount"> Net Amount <span class="text-danger">*</span> </label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="net_amount" id="net_amount" value="" readonly/>
                            <div class="input-group-append">
                                <span class="input-group-text net-amount-tooltip info-icon-hover" title="View detailed charges breakdown">
                                    <i class="fas fa-info-circle"></i>
                                    <div class="tooltip-content" id="netAmountTooltipContent">
                                        <table class="tooltip-table">
                                            <thead>
                                                <tr>
                                                    <th>Charge Type</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th>Room Allocation:</th>
                                                    <td id="tooltip-room">₹0.00</td>
                                                </tr>
                                                <tr>
                                                    <th>Medicine Charges:</th>
                                                    <td id="tooltip-medicine">₹0.00</td>
                                                </tr>
                                                <tr>
                                                    <th>Procedures Charge:</th>
                                                    <td id="tooltip-procedures">₹0.00</td>
                                                </tr>
                                                <tr>
                                                    <th>Investigations Charges:</th>
                                                    <td id="tooltip-investigation">₹0.00</td>
                                                </tr>
                                                <tr>
                                                    <th>Doctor Charges:</th>
                                                    <td id="tooltip-doctor">₹0.00</td>
                                                </tr>
                                                <!-- <tr style="border-top: 2px solid #666; background-color: rgba(255,255,255,0.1);">
                                                    <th>Total Net Amount:</th>
                                                    <td id="tooltip-total"><strong>₹0.00</strong></td>
                                                </tr> -->
                                            </tbody>
                                        </table>
                                    </div>
                                </span>
                            </div>
                        </div>
                    </div>
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="paid_amount"> Paid Amount <span class="text-danger">*</span> </label>
                            <input type="text" class="form-control" name="paid_amount" id="paid_amount" value="" readonly/>
                        </div>
                        <div class="form-group col-lg-3 col-sm-12">
                            <label for="pending_amount"> Pending Amount <span class="text-danger">*</span> </label>
                            <input type="text" class="form-control" name="pending_amount" id="pending_amount" value="" readonly/>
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
                                </select>
                            </div>
                        </div>
                    </div>
                   <!-- Consolidated Charges Card -->
                    <div class="card mb-4">
                        <div class="card-header text-white d-flex justify-content-between align-items-center" 
                            style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);">
                            <h5 class="mb-0 fw-semibold">Additional Charges</h5>
                            <label class="toggle-switch mb-0" id="toggleContainer">
                                <input type="checkbox" id="reportsBtn" checked value="1">
                                <span class="toggle-slider" onclick="toggleReportStatus()"></span>
                                <span class="toggle-text" id="toggleText">Yes</span>
                            </label>
                        </div>
                  
          
                        <div class="card-body">
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between py-2 border-bottom">
                                        <span class="font-weight-bold">Room Allocation Charge:</span>
                                        <span>₹<span id="room_allocation">0</span></span>
                                    </div>
                                    <div class="d-flex justify-content-between py-2 border-bottom">
                                        <span class="font-weight-bold">Medicine Charges:</span>
                                        <span>₹<span id="medicines">0</span></span>
                                    </div>
                                    <div class="d-flex justify-content-between py-2 border-bottom">
                                        <span class="font-weight-bold">Procedure Charges:</span>
                                        <span>₹<span id="consultation">0</span></span>
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between py-2 border-bottom">
                                        <span class="font-weight-bold">Investigation Charges:</span>
                                        <span>₹<span id="lab">0</span></span>
                                    </div>
                                     <div class="d-flex justify-content-between py-2 border-bottom">
                                        <span class="font-weight-bold">Doctor Charges:</span>
                                        <span>₹<span id="doctor">0</span></span>
                                    </div>
                                    <div class="d-flex justify-content-between py-2 border-bottom">
                                        <span class="font-weight-bold">Total Additional Charges:</span>
                                        <span>₹<span id="total_additional_charges">0</span></span>

                                    </div>
                                </div>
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
                            <div class="table-responsive" id="billingSummaryTable">
                                <table class="mb-0">
                                    <tbody>
                                        <tr><th>Total Bill</th><td>₹0.00</td></tr>
                                        <tr><th>Tax Amount</th><td>₹0.00</td></tr>
                                        <tr><th>Discount Amount</th><td>₹0.00</td></tr>
                                        <tr><th>Net Amount</th><td>₹0.00</td></tr>
                                        <tr><th>Paid Amount</th><td>₹0.00</td></tr>
                                        <tr><th>Balance</th><td>₹0.00</td></tr>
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
// Fixed JavaScript - Remove duplicate functions and fix tooltip
// Complete JavaScript for Billing Management - Replace all billing-related JS with this

$(document).ready(function() {
    const orgId = $('#organizations').val();
    if (orgId && orgId !== "0") {
        fetchPatientRegistrationDetails();
    }
    getPatientUniqueID();
    GetBillingData();
    updateBillingSummary();

    // Update billing summary when these fields change
    $('#total_amount, #additional_charges, #paid_amount, #tax_amount, #discount_amount').on('input', updateBillingSummary);

    // Real-time validation
    $('#payment_date, #modal_paid_amount, #modal_payment_mode').on('input change', function() {
        $(this).removeClass('is-invalid');
    });

    $('#patientId, #applicationId, #bill_number, #total_amount, #net_amount, #tax_amount, #discount_amount, #organizations').on('input change', function() {
        $(this).removeClass('is-invalid');
    });

    // Set default payment date to today
    $('#payment_date').val(new Date().toISOString().split('T')[0]);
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

// EDIT BILLING FUNCTION
// EDIT BILLING FUNCTION - Fixed to populate existing bill number
function editBilling(billing_id, patient_id, application_id, bill_category, total_amount, discount_amount, paid_amount, additional_charges, balance_amount, tax_amount, net_amount, payment_mode, billing_note, bill_number) {
    window.scrollTo(0, 0);
    
    $("#billing_id").val(billing_id);
    $("#patientId").val(patient_id).trigger('change');
    $("#applicationId").val(application_id);
    $("#total_amount").val(total_amount);
    $("#discount_amount").val(discount_amount);
    $("#paid_amount").val(paid_amount);
    $("#pending_amount").val(balance_amount);
    $("#tax_amount").val(tax_amount);
    $("#net_amount").val(net_amount);
    $("#amount_method").val(payment_mode);
    $("#billing_note").val(billing_note);
    
    // Fix: Use the existing bill number from the data table instead of generating new one
    $("#bill_number").val(bill_number);
    
    if (additional_charges) {
        $("#hidden_total_additional_charges").val(additional_charges);
        $("#additional_charges").val(additional_charges);
    }
    
    $("#regisdata").text("Update Billing").removeClass("btn-primary").addClass("btn-warning");
    
    // Show the new payment button since we have an existing bill
    $('#newPaymentBtnContainer').show();
    
    updateBillingSummary();
    console.log('Edit billing loaded for ID:', billing_id, 'with bill number:', bill_number);
}
// DELETE BILLING FUNCTION
function deleteBilling(billing_id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to delete this billing record? This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'ajax/inpatient/BillingManagement/deleteBilling.php',
                type: 'POST',
                data: {
                    billing_id: billing_id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire('Deleted!', response.message, 'success');
                        GetBillingData();
                        
                        // Reset form if this record was being edited
                        if ($('#billing_id').val() == billing_id) {
                            resetForm();
                        }
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error!', 'Something went wrong while deleting!', 'error');
                    console.error('Delete error:', xhr.responseText);
                }
            });
        }
    });
}

// GET BILLING DATA FUNCTION
function GetBillingData(preventFormReset = false) {
    $.ajax({
        url: 'ajax/inpatient/BillingManagement/getBillingData.php',
        type: 'GET',
        success: function(data) {
            var org_id = '<?=$SessionOrgId ?>';
            if (data) {
                $("#showBillingData").html(data);
                
                // Only reset form if not prevented
                if (!preventFormReset) {
                    document.getElementById("regisformid").reset();
                }
                
                var buttons_array = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9];
                if(org_id == "0") {
                    buttons_array = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
                }

                $("#tableExport1").dataTable({
                    retrieve: true,
                    dom: 'lBrftip',
                    buttons: [
                        {
                            extend: 'copy',
                            exportOptions: {
                                columns: buttons_array
                            }
                        },
                        {
                            extend: 'excel',
                            exportOptions: {
                                columns: buttons_array
                            }
                        },
                        {
                            extend: 'csv',
                            exportOptions: {
                                columns: buttons_array
                            }
                        },
                        {
                            extend: 'pdf',
                            exportOptions: {
                                columns: buttons_array
                            }
                        },
                        {
                            extend: 'print',
                            exportOptions: {
                                columns: buttons_array
                            }
                        }
                    ]
                });
            }
        },
        error: function(err) {
            console.error('Error loading billing data:', err);
        }
    });
}

// NEW PAYMENT MODAL
$('#newPaymentForm').on('submit', function (e) {
    e.preventDefault();

    const requiredFields = [
        { id: 'payment_date', name: 'Payment Date' },
        { id: 'modal_paid_amount', name: 'Paid Amount' },
        { id: 'modal_payment_mode', name: 'Payment Mode' }
    ];

    let isValid = true;
    let errorMessage = '';

    requiredFields.forEach(field => {
        const value = $('#' + field.id).val().trim();
        if (!value) {
            isValid = false;
            errorMessage += `${field.name} is required.\n`;
            $('#' + field.id).addClass('is-invalid');
        } else {
            $('#' + field.id).removeClass('is-invalid');
        }
    });

    const paidAmount = parseFloat($('#modal_paid_amount').val());
    if (isNaN(paidAmount) || paidAmount <= 0) {
        isValid = false;
        errorMessage += 'Paid Amount must be a positive number.\n';
        $('#modal_paid_amount').addClass('is-invalid');
    }

    if (!isValid) {
        Swal.fire({
            title: 'Validation Error',
            text: errorMessage,
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return false;
    }

    const submitBtn = $('#newPaymentForm button[type="submit"]');
    const originalText = submitBtn.text();
    submitBtn.prop('disabled', true).text('Processing...');

    $.ajax({
        url: 'ajax/inpatient/BillingManagement/insertPayment.php',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function (response) {
            if (response.status === 'success') {
                // Use the actual database values from the response
                const updatedPaidAmount = parseFloat(response.new_paid_amount) || 0;
                const paymentAdded = parseFloat(response.payment_added) || 0;
                const existingPaid = parseFloat(response.existing_paid) || 0;
                
                // Update the paid amount in the form with database value
                $('#paid_amount').val(updatedPaidAmount.toFixed(2));
                
                // Recalculate and update pending amount
                const netAmount = parseFloat($('#net_amount').val()) || 0;
                const newPendingAmount = Math.max(0, netAmount - updatedPaidAmount);
                $('#pending_amount').val(newPendingAmount.toFixed(2));
                
                // Update billing summary table immediately
                updateBillingSummaryWithNewPayment(updatedPaidAmount, newPendingAmount);
                
                // Show success message with detailed payment info
                Swal.fire({
                    title: 'Payment Success!',
                    html: `
                        <div style="text-align: left;">
                            <p><strong>Payment Added:</strong> ₹${paymentAdded.toFixed(2)}</p>
                            <p><strong>Previous Total:</strong> ₹${existingPaid.toFixed(2)}</p>
                            <p><strong>New Total Paid:</strong> ₹${updatedPaidAmount.toFixed(2)}</p>
                            <p><strong>Remaining Balance:</strong> ₹${newPendingAmount.toFixed(2)}</p>
                        </div>
                    `,
                    icon: 'success',
                    timer: 4000,
                    timerProgressBar: true
                });
                
                // Close modal and reset form
                $('#newPaymentModal').modal('hide');
                $('#newPaymentForm')[0].reset();
                $('.is-invalid').removeClass('is-invalid');
                
                // Reset payment date to today for next payment
                $('#payment_date').val(new Date().toISOString().split('T')[0]);
                
                console.log('Payment Details:', {
                    paymentAdded: paymentAdded,
                    existingPaid: existingPaid,
                    newTotal: updatedPaidAmount,
                    pending: newPendingAmount
                });
                
                // Refresh the data table WITHOUT resetting the main form
                GetBillingData(true); // Pass true to prevent form reset
                
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function (xhr, status, error) {
            Swal.fire('Error', 'Something went wrong!', 'error');
            console.error(xhr.responseText);
        },
        complete: function() {
            submitBtn.prop('disabled', false).text(originalText);
        }
    });
});

// Function to update billing summary table with new payment
function updateBillingSummaryWithNewPayment(updatedPaidAmount, newPendingAmount) {
    let rows = $('label:contains("Billing Summary")').closest('.form-group').find('table tbody tr');
    
    // Update only paid amount and balance rows
    rows.eq(4).find('td').text(`₹${updatedPaidAmount.toFixed(2)}`); // Paid Amount row
    rows.eq(5).find('td').text(`₹${newPendingAmount.toFixed(2)}`);   // Balance row
}

// Function to update the specific row in data table without full reload
function updateDataTableRow(updatedPaidAmount, newPendingAmount) {
    const billingId = $('#billing_id').val();
    const billNumber = $('#bill_number').val();
    
    // Find the row in the data table that matches current billing record
    $('#tableExport1 tbody tr').each(function() {
        const row = $(this);
        const rowBillNumber = row.find('td').eq(2).text().trim(); // Assuming bill number is in 3rd column
        
        if (rowBillNumber === billNumber) {
            // Update paid amount column (adjust column index as needed)
            const paidAmountColIndex = 8; // Adjust this based on your table structure
            const pendingAmountColIndex = 9; // Adjust this based on your table structure
            
            row.find('td').eq(paidAmountColIndex).text(`₹${updatedPaidAmount.toFixed(2)}`);
            row.find('td').eq(pendingAmountColIndex).text(`₹${newPendingAmount.toFixed(2)}`);
            
            // Add a brief highlight effect to show the update
            row.addClass('table-warning');
            setTimeout(() => {
                row.removeClass('table-warning');
            }, 2000);
            
            console.log('Data table row updated for bill:', billNumber);
            return false; // Break the loop
        }
    });
}


function NewPaymentModal() {
    const Bill_id = $('#bill_number').val();
    $('#newPaymentModal').modal('show');
    $('#modal_bill_id').val(Bill_id);
}

function toggleReportStatus() {
    var button = document.getElementById("reportsBtn");
    var text = document.getElementById("toggleText");
    
    if (button.value === "1") {
        button.innerText = "No";
        button.value = "2";
        button.checked = true;
        text.innerText = "No";
    } else {
        button.innerText = "Yes";
        button.value = "1";
        button.checked = false;
        text.innerText = "Yes";
    }
    
    recalculateNetAmountWithToggle();
}

function calculateDoctorCharges(data) {
    const originalDoctorCharge = parseFloat(data.original_doctor_charge || 0);
    const originalVisitDoctorCharge = parseFloat(data.original_visit_doctor_charge || 0);
    const totalOriginalDoctor = originalDoctorCharge + originalVisitDoctorCharge;
    
    const actualDoctor = parseFloat(data.actual_doctor || 0);
    const actualInitialDoctor = parseFloat(data.actual_initail_doctor_charge || 0);
    const actualVisitDoctor = parseFloat(data.actual_doctor_visit_charge || 0);
    const totalActualDoctor = actualDoctor + actualInitialDoctor + actualVisitDoctor;
    
    const doctorAdditionalCharges = Math.max(0, totalActualDoctor - totalOriginalDoctor);
    
    return {
        originalTotal: totalOriginalDoctor,
        actualTotal: totalActualDoctor,
        additionalCharges: doctorAdditionalCharges
    };
}

function updateNetAmountTooltip(data) {
    let isNoPackage = !data.package_id || data.final_price == 0;
    
    if (isNoPackage) {
        // For patients without packages, show actual amounts instead of differences
        const roomCharges = parseFloat(data.room_diff || 0);
        const medicineCharges = parseFloat(data.actual_medicine || data.original_medicine || 0); // Use actual instead of diff
        const consultationCharges = parseFloat(data.actual_prescription || data.original_prescription || 0); // Use actual instead of diff
        const labCharges = parseFloat(data.actual_lab || data.original_lab || 0); // Use actual instead of diff
        const doctorCharges = parseFloat(data.actual_doctor || data.original_doctor_charge || 0) + 
                             parseFloat(data.actual_initail_doctor_charge || 0) + 
                             parseFloat(data.actual_doctor_visit_charge || data.original_visit_doctor_charge || 0); // Use actual doctor totals
        
        // Show room breakdown: Room Amount + Extra Charge
        const roomAmount = parseFloat(data.total_room_amount || 0);
        const extraCharge = parseFloat(data.total_extra_charge || 0);
        let roomDisplay = '';
        
        if (roomAmount > 0 && extraCharge > 0) {
            roomDisplay = `₹${roomAmount.toFixed(2)} + ₹${extraCharge.toFixed(2)}`;
        } else if (extraCharge > 0) {
            roomDisplay = `₹${extraCharge.toFixed(2)} (Extra)`;
        } else {
            roomDisplay = `₹${roomAmount.toFixed(2)}`;
        }
        
        $('#tooltip-room').text(roomDisplay);
        $('#tooltip-medicine').text(`₹${medicineCharges.toFixed(2)}`);
        $('#tooltip-procedures').text(`₹${consultationCharges.toFixed(2)}`);
        $('#tooltip-investigation').text(`₹${labCharges.toFixed(2)}`);
        $('#tooltip-doctor').text(`₹${doctorCharges.toFixed(2)}`);
    } else {
        // For patients with packages, show package amount + additional charges for each category
        const medicinePackage = parseFloat(data.original_medicine || 0);
        const medicineAdditional = parseFloat(data.medicine_diff || 0);
        const medicineTotal = medicinePackage + medicineAdditional;
        
        const consultationPackage = parseFloat(data.original_prescription || 0);
        const consultationAdditional = parseFloat(data.prescription_diff || 0);
        const consultationTotal = consultationPackage + consultationAdditional;
        
        const labPackage = parseFloat(data.original_lab || 0);
        const labAdditional = parseFloat(data.lab_diff || 0);
        const labTotal = labPackage + labAdditional;
        
        const roomPackage = parseFloat(data.original_room || 0);
        const roomAdditional = parseFloat(data.room_diff || 0);
        const roomTotal = roomPackage + roomAdditional;
        
        const doctorPackage = parseFloat(data.original_doctor || 0);
        const doctorAdditional = parseFloat(data.doctor_diff || 0);
        const doctorTotal = doctorPackage + doctorAdditional;
        
        // Show room breakdown with package + additional if any
        let roomDisplay = '';
        if (roomPackage > 0 && roomAdditional > 0) {
            roomDisplay = `₹${roomPackage.toFixed(2)} + ₹${roomAdditional.toFixed(2)}`;
        } else if (roomAdditional > 0) {
            roomDisplay = `₹${roomAdditional.toFixed(2)} (Extra)`;
        } else {
            roomDisplay = `₹${roomPackage.toFixed(2)}`;
        }
        
        $('#tooltip-room').text(roomDisplay);
        $('#tooltip-medicine').text(`₹${medicineTotal.toFixed(2)}`);
        $('#tooltip-procedures').text(`₹${consultationTotal.toFixed(2)}`);
        $('#tooltip-investigation').text(`₹${labTotal.toFixed(2)}`);
        $('#tooltip-doctor').text(`₹${doctorTotal.toFixed(2)}`);
    }
}
function fetchPatientDetails() {
    var orgId = $("#organizations").val();
    var patientID = $("#patientId").val();
    
    // Don't call getPatientUniqueID() here - we'll handle bill number logic after getting patient data

    $('#newPaymentBtnContainer').hide();
    $('#tax_amount, #discount_amount').val('').prop('readonly', false);
    $('#net_amount, #paid_amount, #pending_amount, #total_amount, #additional_charges').val('');

    const fieldsToReset = ['room_allocation', 'medicines', 'consultation', 'lab', 'doctor', 'total_additional_charges'];
    fieldsToReset.forEach(id => $('#' + id).text('0'));

    $('input[name="total_additional_charges"]').val('');
    $('#billingSummaryTable td').text('₹0.00');

    $.ajax({
        url: "ajax/inpatient/BillingManagement/fetch_patient_details.php",
        method: "GET",
        dataType: "json",
        data: { org_id: orgId, patient_id: patientID },
        success: function (data) {
            console.log('Raw AJAX Response:', data);
            if (data.length > 0) {
                const item = data[0];

                // Check if patient has a package
                const hasPackage = item.package_id && item.final_price > 0;
                
                // Update the charges header text dynamically
                updateChargesHeaderText(hasPackage);

                $('#applicationId').val(item.appointment_id || '');
                $('#package_name').val(item.package_name || 'No Package Assigned');
                $('#total_amount').val(item.final_price || 0);
                $('#paid_amount').val(item.paid_amount || 0);
                
                // Handle bill number logic properly
                if (item.bill_number && item.bill_number.trim() !== '') {
                    // Patient has existing bill number - use it
                    $('#bill_number').val(item.bill_number);
                    $('#newPaymentBtnContainer').show();
                } else {
                    // Patient doesn't have bill number - generate new one
                    getPatientUniqueID();
                    $('#newPaymentBtnContainer').hide();
                }

                if (item.tax_amount != null && item.tax_amount > 0)
                    $('#tax_amount').val(item.tax_amount).prop('readonly', true);
                if (item.discount_amount != null && item.discount_amount > 0)
                    $('#discount_amount').val(item.discount_amount).prop('readonly', true);

                // Continue with the rest of your existing code...
                const doctorCalc = calculateDoctorCharges(item);
                
                let isNoPackage = !item.package_id || item.final_price == 0;
                
                if (isNoPackage) {
                    $('#room_allocation').text((parseFloat(item.room_diff || 0)).toFixed(2));
                    $('#medicines').text((parseFloat(item.medicine_diff || 0)).toFixed(2));
                    $('#consultation').text((parseFloat(item.prescription_diff || 0)).toFixed(2));
                    $('#lab').text((parseFloat(item.lab_diff || 0)).toFixed(2));
                    $('#doctor').text((parseFloat(item.doctor_diff || 0)).toFixed(2));
                    
                    const totalAdditionalCharges = parseFloat(item.total_diff || 0);
                    $('#total_additional_charges').text(totalAdditionalCharges.toFixed(2));
                    $('#hidden_total_additional_charges').val(totalAdditionalCharges.toFixed(2));
                    $('#additional_charges').val(totalAdditionalCharges.toFixed(2));
                    
                    item.doctor_diff = parseFloat(item.doctor_diff || 0);
                    item.total_diff = totalAdditionalCharges;
                } else {
                    $('#room_allocation').text((parseFloat(item.room_diff || 0)).toFixed(2));
                    $('#medicines').text((parseFloat(item.medicine_diff || 0)).toFixed(2));
                    $('#consultation').text((parseFloat(item.prescription_diff || 0)).toFixed(2));
                    $('#lab').text((parseFloat(item.lab_diff || 0)).toFixed(2));
                    $('#doctor').text(doctorCalc.additionalCharges.toFixed(2));
                    
                    const totalAdditionalCharges = (parseFloat(item.room_diff || 0) + 
                                                  parseFloat(item.medicine_diff || 0) + 
                                                  parseFloat(item.prescription_diff || 0) + 
                                                  parseFloat(item.lab_diff || 0) + 
                                                  doctorCalc.additionalCharges);
                    
                    $('#total_additional_charges').text(totalAdditionalCharges.toFixed(2));
                    $('#hidden_total_additional_charges').val(totalAdditionalCharges.toFixed(2));
                    $('#additional_charges').val(totalAdditionalCharges.toFixed(2));

                    item.doctor_diff = doctorCalc.additionalCharges;
                    item.total_diff = totalAdditionalCharges;
                }

                calculateNetAmount(item);
                updateBillingSummary();
                updateNetAmountTooltip(item);
            } else {
                console.warn("No matching patient data found.");
                $('#applicationId, #package_name, #total_amount').val('');
                
                // Generate new bill number when no patient data found
                getPatientUniqueID();
                
                // Reset to default "Additional Charges" when no patient is selected
                updateChargesHeaderText(true);
            }
        },
        error: function (error) {
            console.error("Error fetching patient details:", error);
            
            // Generate new bill number on error
            getPatientUniqueID();
            
            // Reset to default "Additional Charges" on error
            updateChargesHeaderText(true);
        }
    });
}

function recalculateNetAmountWithToggle() {
    let totalAmount = parseFloat($('#total_amount').val()) || 0;
    let paidAmount = parseFloat($('#paid_amount').val()) || 0;
    let taxPercent = parseFloat($('#tax_amount').val()) || 0;
    let discountPercent = parseFloat($('#discount_amount').val()) || 0;
    
    let includeAdditionalCharges = $('#reportsBtn').val() === "1";
    let additionalCharges = includeAdditionalCharges ? (parseFloat($('#hidden_total_additional_charges').val()) || 0) : 0;
    
    let baseAmount = totalAmount + additionalCharges;
    let taxAmount = (baseAmount * taxPercent) / 100;
    let discountAmount = (baseAmount * discountPercent) / 100;
    let netAmount = baseAmount + taxAmount - discountAmount;
    let pendingAmount = netAmount - paidAmount;
    
    $('#net_amount').val(netAmount.toFixed(2));
    $('#pending_amount').val(pendingAmount.toFixed(2));
    
    updateBillingSummaryTable(baseAmount, taxAmount, discountAmount, netAmount, paidAmount, pendingAmount);
}

function updateBillingSummaryTable(baseAmount, taxAmount, discountAmount, netAmount, paidAmount, balance) {
    let rows = $('label:contains("Billing Summary")').closest('.form-group').find('table tbody tr');
    rows.eq(0).find('td').text(`₹${baseAmount.toFixed(2)}`);
    rows.eq(1).find('td').text(`₹${taxAmount.toFixed(2)}`);
    rows.eq(2).find('td').text(`₹${discountAmount.toFixed(2)}`);
    rows.eq(3).find('td').text(`₹${netAmount.toFixed(2)}`);
    rows.eq(4).find('td').text(`₹${paidAmount.toFixed(2)}`);
    rows.eq(5).find('td').text(`₹${balance.toFixed(2)}`);
}

function calculateNetAmount(item) {
    var totalAmount = parseFloat(item.final_price || 0);
    var taxAmount = parseFloat(item.tax_amount || 0);
    var discountAmount = parseFloat(item.discount_amount || 0);
    
    let includeAdditionalCharges = $('#reportsBtn').val() === "1";
    var additionalCharges = includeAdditionalCharges ? parseFloat(item.total_diff || 0) : 0;
    
    var netAmount = totalAmount + additionalCharges + taxAmount - discountAmount;
    
    $('#net_amount').val(netAmount.toFixed(2));
    
    var paidAmount = parseFloat(item.paid_amount || 0);
    var pendingAmount = netAmount - paidAmount;
    $('#pending_amount').val(pendingAmount.toFixed(2));
}


function updateBillingSummary() {
    let totalAmount = parseFloat($('#total_amount').val()) || 0;
    let paidAmount = parseFloat($('#paid_amount').val()) || 0;
    let taxPercent = parseFloat($('#tax_amount').val()) || 0;
    let discountPercent = parseFloat($('#discount_amount').val()) || 0;
    
    let includeAdditionalCharges = $('#reportsBtn').val() === "1";
    let additionalChargesInput = includeAdditionalCharges ? (parseFloat($('#hidden_total_additional_charges').val()) || 0) : 0;

    let baseAmount = totalAmount + additionalChargesInput;
    let taxAmount = (baseAmount * taxPercent) / 100;
    let discountAmount = (baseAmount * discountPercent) / 100;

    let netAmount = baseAmount + taxAmount - discountAmount;
    let balance = netAmount - paidAmount;

    $('#net_amount').val(netAmount.toFixed(2));
    $('#pending_amount').val(balance.toFixed(2));

    updateBillingSummaryTable(baseAmount, taxAmount, discountAmount, netAmount, paidAmount, balance);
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
                // $('#applicationId').empty().append('<option value="">Select Application ID</option>');
                // $('#package_name').empty().append('<option value="">Select Package Name</option>');

                data.forEach(item => {
                    const patientId = item.patient_id || '';
                    const applicationId = item.application_id || '';
                    const packageName = item.package_name || '';

                    if (patientId) {
                        $('#patientId').append(`<option value="${patientId}">${patientId}</option>`);
                    }

                    // if (applicationId) {
                    //     $('#applicationId').append(`<option value="${applicationId}">${applicationId}</option>`);
                    // }

                    // if (packageName) {
                    //     $('#package_name').append(`<option value="${packageName}">${packageName}</option>`);
                    // }
                });
            },
            error: function (error) {
                console.error("Error fetching registration details:", error);
            }
        });
    }
}

function resetForm() {
    $('#regisformid')[0].reset();
    $('#billing_id').val('');
    $('#regisdata').text('Submit').removeClass('btn-warning').addClass('btn-primary');
    $('#newPaymentBtnContainer').hide();
    
    const fieldsToReset = ['room_allocation', 'medicines', 'consultation', 'lab', 'doctor', 'total_additional_charges'];
    fieldsToReset.forEach(id => $('#' + id).text('0'));
    
    $('#billingSummaryTable td').text('₹0.00');
    getPatientUniqueID();
}

// FORM SUBMISSION
$('#regisformid').on('submit', function(e) {
    e.preventDefault();
    
    const billingId = $('#billing_id').val();
    const isUpdate = billingId && billingId.trim() !== '';
    const bill_category = $('#package_name').val();
    
    const requiredFields = [
        { id: 'patientId', name: 'Patient ID' },
        { id: 'applicationId', name: 'Application ID' },
        { id: 'bill_number', name: 'Bill Number' },
        { id: 'total_amount', name: 'Total Amount' },
        { id: 'net_amount', name: 'Net Amount' }
    ];

    const sessionUserId = '<?= $SessionUserId ?>';
    const sessionRoleId = '<?= $SessionRoleId ?>';
    if (sessionUserId === "1" && sessionRoleId === "1") {
        requiredFields.unshift({ id: 'organizations', name: 'Organization' });
    }

    let isValid = true;
    let errorMessage = '';

    requiredFields.forEach(field => {
        const value = $('#' + field.id).val();
        if (!value || value.trim() === '') {
            isValid = false;
            errorMessage += `${field.name} is required.\n`;
            $('#' + field.id).addClass('is-invalid');
        } else {
            $('#' + field.id).removeClass('is-invalid');
        }
    });

    const numericFields = [
        { id: 'total_amount', name: 'Total Amount' },
        { id: 'net_amount', name: 'Net Amount' }
    ];
    const netAmount = parseFloat($('#net_amount').val());
if (netAmount <= 0) {
    isValid = false;
    errorMessage += 'Net Amount must be greater than zero to generate a bill.\n';
    $('#net_amount').addClass('is-invalid');
}

    numericFields.forEach(field => {
        const value = parseFloat($('#' + field.id).val());
        if (isNaN(value) || value < 0) {
            isValid = false;
            errorMessage += `${field.name} must be a positive number.\n`;
            $('#' + field.id).addClass('is-invalid');
        }
    });

    const taxAmount = $('#tax_amount').val();
    const discountAmount = $('#discount_amount').val();
    
    if (taxAmount && (isNaN(parseFloat(taxAmount)) || parseFloat(taxAmount) < 0)) {
        isValid = false;
        errorMessage += 'Tax Amount must be a valid positive number.\n';
        $('#tax_amount').addClass('is-invalid');
    }

    if (discountAmount && (isNaN(parseFloat(discountAmount)) || parseFloat(discountAmount) < 0)) {
        isValid = false;
        errorMessage += 'Discount Amount must be a valid positive number.\n';
        $('#discount_amount').addClass('is-invalid');
    }

    if (!isValid) {
        Swal.fire({
            title: 'Validation Error',
            text: errorMessage,
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        
        const firstInvalidField = $('.is-invalid').first();
        if (firstInvalidField.length) {
            $('html, body').animate({
                scrollTop: firstInvalidField.offset().top - 100
            }, 500);
            firstInvalidField.focus();
        }
        return false;
    }

    const submitBtn = $('#regisdata');
    const originalText = submitBtn.text();
    submitBtn.prop('disabled', true).text(isUpdate ? 'Updating...' : 'Processing...');

    let reportBtnVal = $('#reportsBtn').val();
    let datalist = $(this).serialize();

    if (reportBtnVal === "1") {
        let totalAdditionalCharges = $('#hidden_total_additional_charges').val() || 0;
        datalist += '&total_additional_charges=' + encodeURIComponent(totalAdditionalCharges);
    }
    datalist += '&bill_category=' + encodeURIComponent(bill_category);
        console.log(datalist);
    
    $.ajax({
        url: "ajax/inpatient/BillingManagement/InsertBilling.php",
        type: "POST",
        data: datalist,
        dataType: "json",
        success: function(response) {
            if (response.status == 'success') {
                // Use the exact message from PHP response
                Swal.fire({
                    title: 'Success!',
                    text: response.message, // This will show the specific message from PHP
                    icon: 'success',
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true
                }).then(() => {
                    resetForm();
                    location.reload();
                    GetBillingData();
                });
            } else {
                Swal.fire('Error!', response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            Swal.fire('Error!', 'Something went wrong!', 'error');
            console.error(xhr.responseText);
        },
        complete: function() {
            submitBtn.prop('disabled', false).text(originalText);
        }
    });
});
function updateChargesHeaderText(hasPackage) {
    const headerText = hasPackage ? 'Additional Charges' : 'Charges';
    
    // Update the card header text
    const cardHeaderH5 = document.querySelector('.card-header h5');
    if (cardHeaderH5) {
        cardHeaderH5.textContent = headerText;
    }
    
    // Optional: Also update the tooltip text in the net amount field
    const tooltipSpan = document.querySelector('.net-amount-tooltip .input-group-text');
    if (tooltipSpan) {
        const tooltipTitle = hasPackage ? 
            'View detailed additional charges breakdown' : 
            'View detailed charges breakdown';
        tooltipSpan.setAttribute('title', tooltipTitle);
    }
}

</script>
