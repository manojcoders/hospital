<style>
    /* .openinghours {
    font-family:Lucida Console;
    border-radius:4px;
    margin:10px;
    box-shadow: 0 0 10px black;
    padding:0 10px 0 10px;
    overflow: hidden;
    display: inline-block;
} */
.openinghourscontent {
    float:center;
}
.openinghourscontent h2 {
    display:block;
    text-align:center;
    margin-top:.33em;
}
.openinghourscontent button {
    color:white;
    font-family:Courier New;
    font-size:large;
    font-weight:bolder;
    background-color:#4679BD;
    border-radius:4px;
    width:100%;
    margin-bottom:10px;
}
.today {
    color: #8AC007;
}
.opening-hours-table tr td:first-child {
    font-weight:bold;
}
#open-status {
    display:block;
    margin-top:-1em;
    text-align:center;
    border:dotted lightgrey 3px;
}
.openorclosed:after {
    content:" open during these hours:";
}
.open {
    color:green;
}
.open:after {
    content:" Open";
    color: #6C0;
}
.closed:after {
    content:" Closed";
    color: red;
}
.opening-hours-table tr td {
    padding:5px;
}



.TimeSlots {
    margin-top: 20px;
    height: 250px;
    margin-left: 500px;
    text-align: center;
}
.appointmentBtn{
    width: 300px;
    margin-left: 465px;
}
</style>





<?php
require_once("ajax/header.php");

?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Menus</h4>
            </li>
            <li class="breadcrumb-item active">Add/Modify Menus</li>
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
                    <!-- <h4>Opening hours</h4> -->
                </div>
                <!-- <section class="openinghours"> -->
                        <div class="openinghourscontent section">
                            <div class="header">
                                <h2>Opening hours</h2>
                                <span id="open-status"><small class="openorclosed">We are</small></span>
                            </div>

                            <div class="TimeSlots">
                            <table class="opening-hours-table">
                                <tr id="Monday" itemprop="openingHours" title="Open Monday at 9am to 6pm">
                                    <td>Monday</td>
                                    <td class="opens">09:00</td>
                                    <td>-</td>
                                    <td class="closes">18:00</td>
                                </tr>
                                <tr id="Tuesday" itemprop="openingHours" title="Open Tuesday at 9am to 6pm">
                                    <td>Tuesday</td>
                                    <td class="opens">09:00</td>
                                    <td>-</td>
                                    <td class="closes">18:00</td>
                                </tr>
                                <tr id="Wednesday" itemprop="openingHours" title="Open Wednesday at 9am to 6pm">
                                    <td>Wednesday</td>
                                    <td class="opens">09:00</td>
                                    <td>-</td>
                                    <td class="closes">18:00</td>
                                </tr>
                                <tr id="Thursday" itemprop="openingHours" title="Open Thursday at 9am to 8pm">
                                    <td>Thursday</td>
                                    <td class="opens">09:00</td>
                                    <td>-</td>
                                    <td class="closes">20:00</td>
                                </tr>
                                <tr id="Friday" itemprop="openingHours" title="Open Friday at 9am to 6pm">
                                    <td>Friday</td>
                                    <td class="opens">09:00</td>
                                    <td>-</td>
                                    <td class="closes">18:00</td>
                                </tr>
                                <tr id="Saturday" itemprop="openingHours" title="Open Saturday at 10am to 6pm">
                                    <td>Saturday</td>
                                    <td class="opens">10:00</td>
                                    <td>-</td>
                                    <td class="closes">18:00</td>
                                </tr>
                                <tr id="Sunday" itemprop="openingHours" title="Open Sunday at 11am to 4pm">
                                    <td>Sunday</td>
                                    <td class="opens">11:00</td>
                                    <td>-</td>
                                    <td class="closes">16:00</td>
                                </tr>
                            </table>
                            </div>

                            <div class="appointmentBtn">
                            <button class="btn btn-primary" style="cursor: pointer;" title="Make an Apointment Online" data-appointlet="u387">Make an Apointment Online</button>
                            </div>
                            <script>
                                (function(e, t, n, r) {
                                    if (e) return;
                                    t._appt = true;
                                    var i = n.createElement(r),
                                        s = n.getElementsByTagName(r)[0];
                                    i.async = true;
                                    // i.src = '//dje0x8zlxc38k.cloudfront.net/loaders/s-min.js';
                                    s.parentNode.insertBefore(i, s)
                                })(window._appt, window, document, "script")
                            </script>
                        </div>
                <!-- </section> -->
            </div>
<!-- 
            <div class="card">
                <div class="card-header">
                    <h4>Menus List</h4>
                </div>

                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                        <table class="table" id="tableExport1" style="width:100%;">
                            <thead class="text-center">
                                <tr>
                                    <th> S.No </th>
                                    <th> MENU NAME </th>
                                    <th> MENU Type </th>
                                    <th> Order </th>
                                    <th> URL </th>
                                    <th> Parent Menu </th>
                                    <th> Class Name </th>
                                    <th> Icon </th>
                                    <th> Created By </th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody id="showMenusData">
                            </tbody>                            
                        </table>
                        
                    </div>
                </div>
            </div> -->

        </div>
        

        <form action="" method="POST" id="deleteFormId">
            <input type="hidden" name="deleteID" id="deleteID" value="" />
        </form>

    </section>

</div>

<?php require_once("ajax/footer.php") ?>

<script>
    var currentDate = new Date();
var weekday = [];
weekday[0] = "Sunday";
weekday[1] = "Monday";
weekday[2] = "Tuesday";
weekday[3] = "Wednesday";
weekday[4] = "Thursday";
weekday[5] = "Friday";
weekday[6] = "Saturday";

var currentDay = weekday[currentDate.getDay()];

var currentTimeHours = currentDate.getHours();
currentTimeHours = currentTimeHours < 10 ? "0" + currentTimeHours : currentTimeHours;
var currentTimeMinutes = currentDate.getMinutes();
var timeNow = currentTimeHours + "" + currentTimeMinutes;

var currentDayID = "#" + currentDay; //gets todays weekday and turns it into id
$(currentDayID).toggleClass("today"); //this works at hightlighting today

var openTimeSplit = $(currentDayID).children('.opens').text().split(":");

var openTimeHours = openTimeSplit[0];
openTimeHours = openTimeHours < 10 ? "0" + openTimeHours : openTimeHours;

var openTimeMinutes = openTimeSplit[1];
var openTimex = openTimeSplit[0] + openTimeSplit[1];

var closeTimeSplit = $(currentDayID).children('.closes').text().split(":");

var closeTimeHours = closeTimeSplit[0];
closeTimeHours = closeTimeHours < 10 ? "0" + closeTimeHours : closeTimeHours;

var closeTimeMinutes = closeTimeSplit[1];
var closeTimex = closeTimeSplit[0] + closeTimeSplit[1];

if (timeNow >= openTimex && timeNow <= closeTimex) {
    $(".openorclosed").toggleClass("open");
} else {
    $(".openorclosed").toggleClass("closed");
}
    // $("document").ready(function() {
    //     GetMenus();
    // });

    // function GetMenus() {
    //     $.ajax({
    //         url: 'ajax/Menus/GetMenus.php',
    //         type: 'GET',
    //         success: function(data) {
    //             if(data) {
    //                 $("#showMenusData").html(data);
    //                 document.getElementById("FormId").reset();
                    
    //                 $("#tableExport1").dataTable().destroy();
    //                 $("#tableExport1").dataTable({
    //                     dom: 'Bfrtip',
    //                     buttons: [
    //                         'copy', 'csv', 'excel', 'pdf', 'print'
    //                     ]
    //                 });
    //             }
    //         },
    //         error: function(err)  {
    //             console.log(err);
    //         }
    //     });
    // }

    // $("#FormId").submit(function() {
    //     var menu_id = $("#menu_id").val();
    //     var menu_name = $("#menu_name").val();
    //     var menu_type = $("#menu_type").val();
    //     var menu_order = $("#menu_order").val();
    //     var menu_web_url = $("#menu_web_url").val();
    //     var parent_id = $("#parent_id").val();
    //     var web_class_name = $("#web_class_name").val();
    //     var web_icon = $("#web_icon").val();

    //     if(menu_name != "" && menu_type != "" && menu_order != "") {
    //         event.preventDefault();
    //         $.ajax({
    //             url: 'ajax/Menus/AddModifyMenus.php',
    //             type: 'POST',
    //             data: {
    //                 'menu_id': menu_id,
    //                 'menu_name': menu_name,
    //                 'menu_type': menu_type,
    //                 'menu_order': menu_order,
    //                 'menu_web_url': menu_web_url,
    //                 'parent_id': parent_id,
    //                 'web_class_name': web_class_name,
    //                 'web_icon': web_icon
    //             },
    //             success: function(data) {
    //                 if(data == 1) {
    //                     swal('', 'Menu Added Successfully', 'success');
    //                     GetMenus();
    //                 } else if(data == 2) {
    //                     swal('', 'Menu Updated Successfully', 'success');
    //                     GetMenus();
    //                 } else {
    //                     swal('','Error occured. Please try again', 'error')
    //                 }
    //             },
    //             error: function(err)  {
    //                 console.log(err);
    //             }
    //         });
    //     }

    // })

    // function editMenus(menu_id, menu_name, menu_type, menu_order, menu_web_url, parent_id, web_class_name, web_icon) {
    //     $("#menu_id").val(menu_id);
    //     $("#menu_name").val(menu_name);
    //     $("#menu_type").val(menu_type);
    //     $("#menu_order").val(menu_order);
    //     $("#menu_web_url").val(menu_web_url);
    //     $("#parent_id").val(parent_id);
    //     $("#web_class_name").val(web_class_name);
    //     $("#web_icon").val(web_icon);
    // }

    // function deleteMenus(menu_id, menu_name) {
    //     swal({
    //         title: "Are you sure?",
    //         text: "Do you wish to delete " + menu_name + " Menu!",
    //         icon: "warning",
    //         buttons: true,
    //         dangerMode: true,
    //     }).then((willDelete) => {
    //         if (willDelete) {
    //             $.ajax({
    //                 url: 'ajax/Menus/DeleteMenus.php',
    //                 type: 'POST',
    //                 data: {
    //                     'menu_id': menu_id
    //                 },
    //                 success: function(data) {
    //                     if(data == 1) {
    //                         swal('', menu_name + ' Deleted Successfully', 'success');
    //                         GetMenus();
    //                     } else {
    //                         swal('','Error occured. Please try again', 'error')
    //                     }
    //                 },
    //                 error: function(err)  {
    //                     console.log(err);
    //                 }
    //             });
                
    //             $('#deleteID').val(menu_id);
    //             swal('', menu_name + ' Deleted Successfully', 'success').then((result) => {
    //                 $('#deleteFormId').submit();
    //             });
    //         }
    //     });
    // }
</script>