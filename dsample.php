<?php
//session_start();
require_once("ajax/header.php");
require_once "../../config/config.php";

if(isset($_POST['save']))
{
    //insert item_name into items table
    $item_name = $_POST['item_name'];
    $sql="INSERT INTO items(item_name)VALUES('$item_name')";
    $stmt=$con->prepare($sql);
    $stmt->execute();
    //get the item id by lastinsertid function
    if($stmt->rowCount()>0)
    {
        $lastid = $con->lastInsertId();
        for($i=0;$i<sizeof($_POST['serial']);$i++)
        {
            $item_id = $lastid;
            $item_subcategory = $_POST['item_subcategory'][$i];
         
        $sql1="INSERT INTO item_details(item_id,item_subcategory)VALUES('$item_id','$item_subcategory')";
            $stmt1=$con->prepare($sql1);
            $stmt1->execute();
        }
 
    }
}
?>
<html>
<head>
<title>ajax example</title>

<style>
.container{
    width:50%;
    height:30%;
    padding:20px;
     
}
 
</style>
</head>
<body>
    <div class="container">
        <h3 align="center"><u>INSERT MULTIPLE ROW INTO DATABASE USING SINGLE ID</u></h3>
        <br/><br/><br/>
            <form class="form-horizontal" action="#" method="post">
                <div id="newuser"></div>
                      <div class="form-group">
                        <label class="control-label col-sm-2" for="item">Items*:</label>
 
                            <div class="col-sm-6">
                              <select class="form-control" name="item_name" id="it" required="">
                                <option value="0">--Please Select--</option> 
                                   <option value="FRUITS">FRUITS</option> 
                                   <option value="ANOTHER FOOD ITEMS">ANOTHER FOOD ITEMS</option> 
                              </select>
                            </div>
                             
                      </div>
                      <br/>
                      <br>
                    <h4><u>Insert Item Subcategory</u></h4>
                    <br>
                    <div class="form-group">
                        <label class="control-label col-sm-2" for="item">Item Subcategory*:</label>
     
                            <div class="col-sm-6">
                              <input type="text" class="form-control" name="item_subcategory[]" id="itsubcat">
                            </div>
                             
                      </div>
                      <input type="hidden" name="serial[]" class="sl" id="hd" value="1">
                    <div id="next"></div>
                    <br/>
                    <button type="button" name="addrow" id="addrow" class="btn btn-success pull-right">Add New Row</button>
                    <br><br>
                      <button type="submit" class="btn btn-primary pull-right" name="save">Submit</button>
                       
            </form>
             
    </div>
     

<script>
$('#addrow').click(function(){
         
        var length = $('.sl').length;
        var i   = parseInt(length)+parseInt(1);
        var newrow = $('#next').append('<div class="form-group"><input type="hidden" name="serial[]" class="sl" value="'+i+'"><label class="control-label col-sm-2" for="item">Item Subcategory*:</label><div class="col-sm-8"><input type="text" class="form-control" name="item_subcategory[]" id="itsubcat'+i+'"></div><input type="button" class="btnRemove btn-danger col-sm-2" value="Remove"/></div>');
         
        });
     
    // Removing event here
  $('body').on('click','.btnRemove',function() {
       $(this).closest('div').remove()
 
  });
</script>
 
</body>
</html>