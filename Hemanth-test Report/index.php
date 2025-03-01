<?php 
$connect = mysqli_connect("localhost", "root", "", "stock_replenishment");
$query = "SELECT * FROM category ORDER BY category_name ASC";
$result = mysqli_query($connect, $query);
?>
<html>
 <head>
  <title>Test Report</title>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />
  <script src="https://cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.12/js/dataTables.bootstrap.min.js"></script>  
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.12/css/dataTables.bootstrap.min.css" />
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

<!-- 
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script> -->
  
 </head>
 <body>
  <div class="container">
   <h1 align="center">Test Report</h1>
   <br/>

   <div class="form-group">

   <select name="category" id="category" class="form-control">
         <option value="">Test Name</option>
         <?php 
         while($row = mysqli_fetch_array($result))
         {
          echo '<option value="'.$row["category_id"].'">'.$row["category_name"].'</option>';
         }
         ?>
        </select>
        </div>

         <div class="card-footer text-center">
         <button class="btn btn-primary" name="saveData" id="saveData" value="">Submit</button>
        </div>

    <div class="">
   CBC:<input id="code" type="text">

   
   <!-- <th id="Count"></th> -->
        
 </div>
   <br>                              
   

   
   <div class="table-responsive">
    <table id="product_data" class="table table-bordered table-striped ">
     <thead>
      <tr>
       <th>Sr. No.</th>
       <th>Patient Name</th>
       <th>
       Test Name
       </th>
       <th>Count Number</th>
      </tr>
     </thead>
    </table>
   </div>
  </div>
 </body>
</html>



<script type="text/javascript" language="javascript" >
$(document).ready(function(){
 
 load_data();

 function load_data(is_category)
 {
  var dataTable = $('#product_data').DataTable({
   "processing":true,
   "serverSide":true,
   "order":[],
   "ajax":{
    url:"getpatient.php",
    type:"POST",
    data:{is_category:is_category}
   },
   "columnDefs":[
    {
     "targets":[2],
     "orderable":false,
    },
   ],
  });
 }

 $(document).on('change', '#category', function(){
  var category = $(this).val();
  $('#product_data').DataTable().destroy();
  if(category != '')
  {
   load_data(category);
  }
  else
  {
   load_data();
  }
 });
});

</script>

<script>

// $(document).ready(function () {
//             $('#product_data').DataTable({
//                 initComplete: function () {
//                     this.api().columns().every(function () {
//                         var column = this;
//                         var select = $('<select class="Search"><option value=""></option></select>')
//                             .appendTo($(column.header()))
//                             .on('change', function () {
//                                 var val = $.fn.dataTable.util.escapeRegex(
//                                     $(this).val()
//                                 );
//                                 column
//                                     .search(val ? '^' + val + '$' : '', true, false)
//                                     .draw();
//                             });
//                         column.data().unique().sort().each(function (d, j) {
//                             select.append('<option value="' + d + '">' + d + '</option>')
//                         });
//                     });
//                 }
//             });

//             $('.Search').change(function () {               
//                 if ($("#product_data > tbody > tr > td").length == 1) {
//                     $('#Count').empty();

//                     $('#Count').append('Count: 0' );;
//                 } else {
//                     $('#Count').empty();
//                     $('#Count').append('Count: ' + $("#product_data > tbody > tr").length);
//                 }
//             });
//         });





      

    </script>