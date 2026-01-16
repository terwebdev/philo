<div id="eCol2"></div>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    // Load the Google Charts library
    google.charts.load('current', { packages: ['corechart'] });

    // Set a callback to run when the Google Visualization API is loaded
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {

        var data = google.visualization.arrayToDataTable([
            ['Name', 'Score',{ role: 'annotation'},{ role: 'style'}],
            ['ภาพรวม', 80.30, '80.30%','#0a5cbb'],
            ['20-29 ปี', 80.58, '80.58%','#4a76a0'],
            ['30-39 ปี', 79.52, '79.52%','#4a76a0'],
            ['40-49 ปี', 79.77, '79.77%','#4a76a0'],
            ['50 ปีขึ้นไป', 82.05, '82.05%','#4a76a0'],
        ]);

        // Define the chart options
        var options = {
            width:"100%",
            height:500,
            bar: {groupWidth: "35%"},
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
                minValue: 70,
                maxValue:90,
                ticks: [70, 75, 80, 85,90],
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
            document.getElementById('eCol2')
        );
    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>