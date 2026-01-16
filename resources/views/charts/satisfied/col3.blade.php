<div id="cCol3"></div>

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
            ['ผู้บริหารระดับสูง	', 68.57, '68.57%','#FF6D6D'],
            ['ผู้บริหารฝ่าย', 68.15, '68.15%','#FF6D6D'],
            ['ผู้ช่วยผู้บริหารฝ่าย', 70.48, '70.48%','#FF6D6D'],
            ['ผู้บริหารส่วน', 69.01, '69.01%','#FF6D6D'],
            ['ผู้ช่วยผู้บริหารส่วน', 74.88, '74.88%','#FF6D6D'],
            ['เจ้าหน้าที่และพนักงาน	', 76.28, '76.28%','#FF6D6D'],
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
            document.getElementById('cCol3')
        );
    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>