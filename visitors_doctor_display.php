<?php
require_once("ajax/header.php");

?>
<style>
.main-sidebar {
    box-shadow: 0 4px 25px 0 rgba(0,0,0,.1);
    position: fixed;
    top: 0;
    height: 100%;
    width: 250px;
    background-color: #fff;
    z-index: 880;
    left: 0;
    display: none;
}

.navbar {
    align-items: center;
    display: none;
}
</style>

<div class="container mt-5">
    <div class="row">
        <div class="col-12 col-md-12 col-lg-12" id="showMenusData1">
            <!-- Visitors Active Patients -->
    </div>
    <div class="row text-center" >
        <center>
            <div class="col-12 col-md-12 col-lg-4" id="showMenusData" style="align-items: center">
                <!-- Next Visitor -->
            </div>
        </center>
    </div>
</div>







<?php require_once("ajax/footer.php") ?>


<script>
    $("document").ready(function() {
        GetVisitorsDisplay();
        GetVisitorsActive();
    });

    function GetVisitorsActive() {
        $.ajax({
            url: 'ajax/AppointmentBooking/VisitorsActivePatient.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#showMenusData1").html(data);
                }
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }

    function GetVisitorsDisplay() {
        $.ajax({
            url: 'ajax/AppointmentBooking/GetVisitorNextPatient.php',
            type: 'GET',
            success: function(data) {
                if(data) {
                    $("#showMenusData").html(data);
                }
            },
            error: function(err)  {
                console.log(err);
            }
        });
    }
</script>