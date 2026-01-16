<div id="cCol10"></div>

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
            ['สำนักงานใหญ่', 74.18, '74.18%','#FF6D6D'],
            ['สาขาและสำนักงานผู้แทน', 73.18, '73.18%','#FF6D6D'],
        ]);

        // Define the chart options
        var options = {
            width:"100%",
            height:500,
            bar: {groupWidth: "30%"},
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
                maxValue:80,
                ticks: [60, 70, 80],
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
            document.getElementById('cCol10')
        );

    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>