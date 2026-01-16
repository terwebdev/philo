<div id="eCol1"></div>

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
            ['ผู้บริหารระดับสูง', 83.17, '83.17%','#4a76a0'],
            ['ผู้บริหารฝ่าย', 86.38, '86.38%','#4a76a0'],
            ['ผู้ช่วยผู้บริหารฝ่าย', 82.10, '82.10%','#4a76a0'],
            ['ผู้บริหารส่วน', 77.60, '77.60%','#4a76a0'],
            ['ผู้ช่วยผู้บริหารส่วน', 79.28, '79.28%','#4a76a0'],
            ['เจ้าหน้าที่และพนักงาน', 80.79, '80.79%','#4a76a0'],
            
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
            document.getElementById('eCol1')
        );
    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>