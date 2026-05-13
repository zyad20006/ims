<?php
session_start();
if(!isset($_SESSION['user'])) header('location: login.php');
$user = $_SESSION['user'];
include('database/po_status_pie_graph.php');
include('database/supplier_product_bar_graph.php');

?>

<html>
  <head>
    <title>dashboard - Inventory Management System</title>
    <link rel="stylesheet" href="css/dashboard.css" />
    <link rel="stylesheet" href="css/all.min.css" />
  </head>

  <body>
    <div id="dashboardMainContainer">
           <?php include("partials/app-sidebar.php")    ?>

      <div class="dashboard_content_container" id="dashboard_content_container">
                <?php include("partials/app-topnav.php")   ?>

        <div class="dashboard_content">
            <div class="dashboard_content_main">
              <div class='col50'>
                 <figure class="highcharts-figure">
            <div id="container"></div>
            <p class="highcharts-description">
           						        Here is the breakdown of the purchase orders by status. </p>
        </figure>
              </div>
              <div class='col50'>
                 <figure class="highcharts-figure">
            <div id="containerBarChart"></div>
            <p class="highcharts-description">
           						        Here is the breakdown of the purchase orders by Suppliers. </p>
        </figure>
              </div>
              

            </div>
        </div>

      </div>
    </div>

<script src="js/script.js"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script>
  var graphData= <?= json_encode($results)  ?>;
  console.log(graphData);
  Highcharts.chart('container', {
    chart: {
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: 'Purshase Orders By Status',
        align: 'left'
    },
    tooltip: {
         pointFormatter: function () {

        var point = this,
            series = point.series;

        return `<b>${point.name}</b>: ${point.y}`;
    }
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: {point.y} %'
            }
        }
    },
   series: [{
    name: 'status',
    colorByPoint: true,
    data: graphData
}]
  });
  var barGraphData=<?= json_encode($bar_chart_data) ?>;
  var barGraphCategories=<?= json_encode($categories) ?>;
  Highcharts.chart('containerBarChart', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'Product Count Assigned To Supplier'
    },
    xAxis: {
        categories: barGraphCategories,
        crosshair: true,
        
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Product Count'
        }
    },
    tooltip: {
   pointFormatter: function () {

        var point = this,
            series = point.series;

        return `<b>${point.category}</b>: ${point.y}`;
    }  },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
    series: [
        {
            name: 'Suppliers',
            data: barGraphData
        }
    ]
});






</script>




  </body>
</html>
