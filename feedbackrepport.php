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
    margin-top: 15px;
}
</style>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
        <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Feedback</h4>
            </li>
            <li class="breadcrumb-item">
                <a href="dashboard.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
                <li class="breadcrumb-item active">Reports</li>
            <li class="breadcrumb-item active">Feedback</li>
        </ul>
        
        <ul class="breadcrumb breadcrumb-style" >
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">
                    
                </div>
            </li>
        </ul>
            <div class="card">
                <div class="card-header">
                    <h4>Feedback List</h4>
                </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive" id="showfData">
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
    getfeedback();
    });


    var org_id = '<?=$SessionOrgId ?>';

    function getfeedback() {
    $.ajax({
        url: 'ajax/help/getfeedback.php',
        type: 'GET',
        success: function(data) {
            console.log(data);
            if(data) {
                $("#showfData").html(data);
                // document.getElementById("FormId").reset();
                var buttons_array =  [0, 1, 2]; 
                    if(org_id == "0"){
                        buttons_array = [0, 1, 2, 3];
                        }
                $("#tableExport1").dataTable({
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


      function deletefeedback(support_id, feedback) {

        swal({
            title: "Are you sure?",
            text: "Do you wish to delete Feedback !",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: 'ajax/help/deletefeedback.php',
                    type: 'POST',
                    data: {
                        'support_id': support_id,
                        'feedback': feedback
                    },
                    success: function(data) {
                        
                        if(data == 1) {
                            swal(''," Deleted Successfully", 'success');
                            getfeedback();
                        } else {
                            swal('','Error occured. Please try again', 'error')
                        }
                    },
                    error: function(err)  {
                        console.log(err);
                    }
                });
                
                $('#deleteID').val(support_id);
                swal(''," Deleted Successfully", 'success').then((result) => {
                    $('#deleteFormId').submit();
                });
            }
        });
    }
</script>