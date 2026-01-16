<script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">

    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
    // Define the data

        var data = google.visualization.arrayToDataTable([
            ['Name', 'Score',{ role: 'annotation'},{ role: 'style'}, 'AVG'],
            ['Engagement', 80.30, '80.30%','#0a5cbb', 80.30],
            ['Say', 78.77, '78.77%','#4a76a0', 80.30],
            ['Stay', 79.76, '79.76%','#4a76a0', 80.30],
            ['Strive', 82.23, '82.23%','#4a76a0', 80.30]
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
                maxValue:83,
                ticks: [70, 75, 80, 85],
                textPosition: 'none',
                textStyle: {
                    fontName: 'Noto Serif Thai',
                    fontSize: 14,
                    fontWeight: 'bold'
                }
            },
            seriesType: 'bars', // Default series type
            series: {
                1: { type: 'line' , lineDashStyle: [4, 4] },
            }
        };

        // Create and draw the chart
        var chart = new google.visualization.ComboChart(
            document.getElementById('combine1')
        );
    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };

</script>

<div id="combine1"></div>