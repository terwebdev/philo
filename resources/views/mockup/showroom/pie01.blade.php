<input id="sumComplete" type="hidden" value="{{ $sumComplete }}">
<input id="sumOnGoing" type="hidden" value="{{ $sumOnGoing }}">

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">

    var sumComplete = $("#sumComplete").val()
    var sumOnGoing = $("#sumOnGoing").val()
    //alert(sumOnGoing);

  // Load the Visualization API and the corechart package.
  google.charts.load('current', {'packages':['corechart']});

  // Set a callback to run when the Google Visualization API is loaded.
  google.charts.setOnLoadCallback(drawChart);

  // Callback that creates and populates a data table,
  // instantiates the pie chart, passes in the data and
  // draws it.
  function drawChart() {

    // Create the data table.

    var data = google.visualization.arrayToDataTable([
        ['Work', 'Percent'],
        ['Complete', parseFloat(sumComplete.replace(',', ''))  ],
        ['On-going', parseFloat(sumOnGoing.replace(',', ''))],
    ]);

   

    // Set chart options
    var options = {
        backgroundColor: 'transparent',
        legend: { position: 'bottom', alignment: 'center' },
        slices: {
            0: {color: '#007bff',offset: 0.00}, 
            1:{color: '#FEC8C8',offset: 0.05}, 
            // 2:{color: '#839192',offset: 0.05}
        },
        pieSliceTextStyle: {
            color: '#000000',
        },
        // pieSliceText: 'value',
        sliceVisibilityThreshold :0,
        fontSize: 16,
        chartArea:{left:0,top:0,bottom:30,width:"100%",height:"100%"},
    };
    // Instantiate and draw our chart, passing in some options.
    var chart = new google.visualization.PieChart(document.getElementById('chart_div2'));
    chart.draw(data, options);
  }

$(window).resize(function(){
    drawChart();
});
</script>

<div id="chart_div2" style="left: 0 !important; right: auto !important;"></div>

