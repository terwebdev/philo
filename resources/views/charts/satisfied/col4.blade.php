<div id="cCol4"></div>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    // Load the Google Charts library
    google.charts.load('current', { packages: ['corechart'] });

    // Set a callback to run when the Google Visualization API is loaded
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {

        var data = google.visualization.arrayToDataTable([
            ['Name', 'Score',{ role: 'annotation'},{ role: 'style'}],
            ['ภาพรวม', 74.16, '74.16%','#E51E28'],
            ['20-29 ปี', 80.37, '80.37%','#FF6D6D'],
            ['30-39 ปี', 75.58, '75.58%','#FF6D6D'],
            ['40-49 ปี', 72.74, '72.74%','#FF6D6D'],
            ['50 ปีขึ้นไป', 71.37, '71.37%','#FF6D6D'],
        ]);

        // Define the chart options
        var options = {
            width:"100%",
            height:500,
            bar: {groupWidth: "40%"},
            legend: { 
                position: 'none'
            },
            annotations: {
                textStyle: {
                    fontSize: 18,
                },
                alwaysOutside: true
            },
            hAxis: { 
                textStyle: {
                    fontName: 'Noto Serif Thai',
                    fontSize: 14,
                    fontWeight: 'bold'
                }
            },
            vAxis: {
                minValue: 60,
                maxValue:85,
                ticks: [60, 70, 80, 85],
                textPosition: 'none',
                textStyle: {
                    fontName: 'Noto Serif Thai',
                    fontSize: 14,
                    fontWeight: 'bold'
                }
            },
            seriesType: 'bars',
        };

        // Create and draw the chart
        var chart = new google.visualization.ComboChart(
            document.getElementById('cCol4')
        );
    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>