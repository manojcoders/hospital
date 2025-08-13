<?php
require_once("ajax/header.php");

?>

<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
                <h4 class="page-title m-b-0">Patient Demographic</h4>
            </li>
            <li class="breadcrumb-item active"></li>
        </ul>
        
        <ul class="breadcrumb breadcrumb-style" >
            <li class="breadcrumb-item" style="z-index: 1; position: absolute; left: 91%; top: 0;">
                <div class="form-group">
                    
                </div>
            </li>
        </ul>



            <!-- <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Patient Demographic</h4>
                </div>
                
                <form method="POST" id="FormId" action="" enctype="multipart/form-data" class="">
                    <input type="hidden" name="menu_id" id="menu_id" value="" >
                    <div class="card-body">
                        <div class="row">
                        <div class="form-group col-lg-3 col-sm-12">
                                <label for="">Date Range<span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" name="date_time" id="date_time" value="">                               
                            </div>
                            <div class="form-group col-lg-3 col-sm-12">
                                <label for=""><span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" name="date_time" id="date_time" value="">                               
                            </div>
                            <div class="form-group col-lg-3 col-sm-12">
                        <button class="btn btn-primary" class="form-control" name="saveData" id="saveData" value="">GENERATE</button>
                    </div>
                        </div>
                    </div>   
                </form>
            </div> -->

            <div class="card">
                <div class="card-header">
                    <h4>patient Demo graphic List</h4>
                </div>


                <div class="card-body">
                    <div class="col-12 col-md-12 table-responsive">
                    <div id="chartone"></div>      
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts@2.1.8"></script>




<script>
     
     var options = {
          series: [{
          name: 'Patient count',
          type: 'column',
          data: [20, 30, 40, 50, 65, 70, 70]
        }, {
          name: 'age',
          type: 'line',
          data: [20, 30, 40, 50, 65, 70, 70]
        }],
          chart: {
          height: 350,
          type: 'line',
        },
        stroke: {
          width: [0, 4]
        },
        title: {
          text: 'Patient count'
        },
        dataLabels: {
          enabled: true,
          formatter: function (val) {
            return val + "";
          }
        },
        
        labels: ['20&below', '20-30', '30-40','40-50','50-60','60-70','70+', 
        ],
        colors:['#020f6b','#7098a7'],
        xaxis: {
          type: 'text'
        },
        yaxis: [{
          title: {
            text: 'Patient count',
            type:'text',
          },
        
        }]
        };

        var chart = new ApexCharts(document.querySelector("#chartone"), options);
        chart.render();

    </script>



 
